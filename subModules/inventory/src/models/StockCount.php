<?php
namespace Inventory\models;

use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii;
use yii\db\Exception;

class StockCount extends ActiveRecord
{
    public static function tableName()
    {
        return 'stock_count';
    }

    public function behaviors()
    {
        return [
            'timestamp' => [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => false,
                'value' => new \yii\db\Expression('NOW()'),
            ],
        ];
    }

    public function rules()
    {
        return [
            [['warehouse_id', 'title'], 'required'],
            [['warehouse_id', 'counted_by', 'approved_by'], 'integer'],
            [['title'], 'string', 'max' => 255],
            [['approved_at', 'counted_at'], 'date', 'format' => 'php:Y-m-d'],
            [['status'], 'in', 'range' =>['draft','ongoing','completed','approved','cancelled']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'شناسه',
            'warehouse_id' => 'شناسه انبار',
            'title' => 'عنوان',
            'status' => 'وضعیت',
            'counted_by' => 'شمارش توسط',
            'approved_by' => 'تایید توسط',
            'counted_at' => 'تاریخ شمارش',
            'approved_at' => 'تاریخ تایید',
            'created_at' => 'تاریخ ایجاد',
        ];
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios['create'] = ['warehouse_id', 'title', 'status', 'counted_by', 'approved_by', 'counted_at', 'approved_at'];
        $scenarios['update'] = $scenarios['create'];
        return $scenarios;
    }

    public function getVariant()
    {
        return $this->hasOne(\ProductManagement\models\ProductVariant::class, ['id' => 'variant_id']);
    }

    public function getWarehouse()
    {
        return $this->hasOne(Warehouse::class, ['id' => 'warehouse_id']);
    }

    public function getWarehouseLocation()
    {
        return $this->hasOne(WarehouseLocation::class, ['id' => 'location_id']);
    }

    public function getItems()
    {
        return $this->hasMany(StockCountItem::class, ['stock_count_id' => 'id']);
    }

    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        if (isset($changedAttributes['status']) && $this->status == 'approved') {
            $this->processApproval();
        }
    }

    private function processApproval()
    {
        // rollback
        $transaction = Yii::$app->db->beginTransaction();

        try {
            // find all StockCountItems belong to this StockCount
            $items = StockCountItem::findAll(['stock_count_id' => $this->id]);

            if (empty($items)) {
                throw new Exception('هیچ آیتمی برای این شمارش یافت نشد.');
            }

            foreach ($items as $item) {
                $variance = $item->counted_qty - $item->expected_qty;

                $stock = InventoryStock::findOne([
                    'warehouse_id' => $this->warehouse_id,
                    'variant_id' => $item->variant_id
                ]);

                if ($stock) {
                    $stock->quantity_on_hand = $item->counted_qty;
                    $stock->save(false);
                } else {
                    $stock = new InventoryStock();
                    $stock->warehouse_id = $this->warehouse_id;
                    $stock->variant_id = $item->variant_id;
                    $stock->quantity_on_hand = $item->counted_qty;
                    $stock->save(false);
                }

                if ($variance != 0) {
                    $trans = new StockTransaction();
                    $trans->warehouse_id = $this->warehouse_id;
                    $trans->variant_id = $item->variant_id;
                    $trans->quantity = abs($variance); // abs = positive value

                    // future change in StockTransaction table definition: you can use 'adjustment_in' and 'adjustment_out' instead of 'adjustment' in 'type' column
                    if ($variance > 0) {
                        $trans->type = 'adjustment';
                        $trans->description = "افزایش موجودی بر اساس شمارش (شماره برگه: {$this->title})";
                    } else {
                        $trans->type = 'adjustment';
                        $trans->description = "کاهش موجودی بر اساس شمارش (شماره برگه: {$this->title})";
                    }
//                    $trans->type = 'adjustment';
//                    $trans->description = "تنظیم موجودی - شمارش شماره {$this->title}";

                    $trans->reference_type = 'StockCount';
                    $trans->reference_id = $this->id;
                    $trans->created_by = $this->approved_by;

                    $trans->save(false);
                }
            }

            $transaction->commit();
            Yii::$app->session->setFlash('success', 'موجودی بروزرسانی شد.');

        } catch (Exception $e) {
            $transaction->rollBack();
            Yii::$app->session->setFlash('error', 'خطا: ' . $e->getMessage());
        }
    }
}