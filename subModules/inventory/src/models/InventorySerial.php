<?php
namespace Inventory\models;

use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\helpers\ArrayHelper;

class InventorySerial extends ActiveRecord
{
    public static function tableName()
    {
        return 'inventory_serial';
    }

    public static function listOptions(): array
    {
        $warehouses = self::find()->where(['is_deleted' => false])->all();
        return ArrayHelper::map($warehouses, 'id', 'serial_number');
    }

    public function behaviors()
    {
        return [
            'timestamp' => [
                'class' => TimestampBehavior::class,
                'updatedAtAttribute' => 'updated_at',
                'createdAtAttribute' => 'created_at',
                'value' => new \yii\db\Expression('NOW()'),
            ],
        ];
    }

    public function rules()
    {
        return [
            [['warehouse_id', 'variant_id', 'serial_number'], 'required'],
            [['warehouse_id', 'variant_id', 'sale_reference_id', 'location_id'], 'integer'],
            [['is_deleted'], 'boolean'],
            [['purchase_cost'], 'number'],
            [['serial_number'], 'string', 'max' => 100],
            [['status'], 'in', 'range' =>['in_stock','sold','reserved','returned','damaged']],
            [['purchase_date', 'warranty_expiry'], 'date', 'format' => 'php:Y-m-d'],
            [
                ['serial_number'],
                'unique',
                'targetAttribute' => 'serial_number',
                'message' => 'شماره سریال تکراری است.',
                'filter' => function ($query) {
                    if (!$this->isNewRecord) {
                        $query->andWhere(['<>', 'id', $this->id]);
                    }
                },
            ],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'شناسه',
            'warehouse_id' => 'انبار',
            'variant_id' => 'محصول',
            'serial_number' => 'شماره سریال',
            'purchase_cost' => 'قیمت خرید',
            'purchase_date' => 'تاریخ خرید',
            'warranty_expiry' => 'انقضاء گارانتی',
            'status' => 'وضعیت',
            'sale_reference_id' => 'شناسه مرجع فروش',
            'location_id' => 'موقعیت',
            'created_at' => 'تاریخ ایجاد',
            'updated_at' => 'تاریخ بروزرسان',
            'is_deleted' => 'حذف شده',
        ];
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios['create'] = ['title', 'code', 'address', 'postal_code', 'latitude', 'longitude', 'manager_id', 'is_active'];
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
}