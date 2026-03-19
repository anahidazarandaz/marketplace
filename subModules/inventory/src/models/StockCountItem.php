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
            [['status'], 'in', 'range' =>['draft','ongoing','completed','approved','cancelled']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'شناسه',
            'stock_count_id' => 'شناسه شمارش موجودی',
            'variant_id' => 'شناسه variant',
            'location_id' => 'شناسه موقعیت',
            'expected_qty' => 'مقدار تخمین زده شده',
            'counted_qty' => 'مقدار شمارش شده',
            'variance_qty' => 'تاریخ شمارش',
            'cost_price' => 'تاریخ تایید',
            'reason' => 'دلیل',
            'created_at' => 'تاریخ ایجاد',
        ];
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios['create'] = ['stock_count_id', 'variant_id', 'location_id', 'expected_qty', 'counted_qty', 'variance_qty', 'cost_price', 'reason'];
        $scenarios['update'] = $scenarios['create'];
        return $scenarios;
    }

    public function getVariant()
    {
        return $this->hasOne(Variant::class, ['id' => 'variant_id']);
    }

    public function getWarehouseLocation()
    {
        return $this->hasOne(WarehouseLocation::class, ['id' => 'location_id']);
    }

    public function getWarehouse()
    {
        return $this->hasOne(Warehouse::class, ['id' => 'warehouse_id']);
    }
}