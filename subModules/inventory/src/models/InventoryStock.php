<?php
namespace Inventory\models;

use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

class InventoryStock extends ActiveRecord
{
    public static function tableName()
    {
        return 'inventory_stock';
    }

    public function behaviors()
    {
        return [
            'timestamp' => [
                'class' => TimestampBehavior::class,
                'updatedAtAttribute' => 'updated_at',
                'value' => new \yii\db\Expression('NOW()'),
            ],
        ];
    }

    public function rules()
    {
        return [
            [['warehouse_id', 'variant_id'], 'required'],
            [['warehouse_id', 'variant_id', 'quantity_on_hand', 'quantity_reserved', 'reorder_level', 'max_stock'], 'integer'],
            [['last_cost_price'], 'decimal'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'شناسه',
            'warehouse_id' => 'شناسه انبار',
            'variant_id' => 'شناسه variant',
            'quantity_on_hand' => 'مقدار موجود',
            'quantity_reserved' => 'مقدار رزرو شده',
            'reorder_level' => 'حد سفارش دوباره',
            'max_stock' => 'گنجایش',
            'last_cost_price' => 'قیمت تمام شده',
            'updated_at' => 'تاریخ بروزرسانی',
        ];
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios['create'] = ['warehouse_id', 'variant_id', 'quantity_on_hand', 'quantity_reserved', 'reorder_level', 'max_stock', 'last_cost_price'];
        $scenarios['update'] = $scenarios['create'];
        return $scenarios;
    }

    public function getWarehouse()
    {
        return $this->hasOne(Warehouse::class, ['id' => 'warehouse_id']);
    }

    public function getVariant()
    {
        return $this->hasOne(Variant::class, ['id' => 'variant_id']);
    }
}