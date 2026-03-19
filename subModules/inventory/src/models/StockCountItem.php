<?php
namespace Inventory\models;

use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

class StockCountItem extends ActiveRecord
{
    public static function tableName()
    {
        return 'stock_count_item';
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
            [['stock_count_id', 'variant_id', 'location_id'], 'required'],
            [['stock_count_id', 'variant_id', 'location_id', 'expected_qty', 'counted_qty', 'variance_qty'], 'integer'],
            [['reason'], 'string', 'max' => 255],
            [['cost_price'], 'number'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'شناسه',
            'stock_count_id' => 'برگه شمارش',
            'variant_id' => 'محصول',
            'location_id' => 'موقعیت',
            'expected_qty' => 'مقدار تخمین زده شده',
            'counted_qty' => 'مقدار شمارش شده',
            'variance_qty' => 'اختلاف شمارش',
            'cost_price' => 'قیمت واحد',
            'reason' => 'دلیل اختلاف شمارش',
            'created_at' => 'تاریخ ایجاد',
        ];
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();

        $activeAttributes = [
            'stock_count_id',
            'variant_id',
            'location_id',
            'expected_qty',
            'counted_qty',
            'variance_qty',
            'cost_price',
            'reason',
        ];

        $scenarios['create'] = $activeAttributes;
        $scenarios['update'] = $activeAttributes;

        return $scenarios;
    }

    public function getVariant()
    {
        return $this->hasOne(\ProductManagement\models\ProductVariant::class, ['id' => 'variant_id']);
    }

    public function getWarehouseLocation()
    {
        return $this->hasOne(WarehouseLocation::class, ['id' => 'location_id']);
    }

    public function getWarehouse()
    {
//        $warehouse_id = $this->hasOne(StockCount::class, ['id' => 'stock_count_id']) -> warehouse_id;
//        return $this->hasOne(Warehouse::class, ['id' => $warehouse_id]);

        return $this->hasOne(Warehouse::class, ['id' => 'warehouse_id'])
            ->via('stockCount');
    }

    public function getStockCount()
    {
        return $this->hasOne(StockCount::class, ['id' => 'stock_count_id']);
    }
}