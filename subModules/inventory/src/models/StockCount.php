<?php
namespace Inventory\models;

use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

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

    public function getItems()
    {
        return $this->hasMany(StockCountItem::class, ['stock_count_id' => 'id']);
    }
}