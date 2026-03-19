<?php
namespace Inventory\models;

use yii\db\ActiveRecord;

class InventoryLocationMapping extends ActiveRecord
{
    public static function tableName()
    {
        return 'inventory_location_mapping';
    }

    public function rules()
    {
        return [
            [['warehouse_id', 'variant_id', 'location_id'], 'required'],
            [['warehouse_id', 'variant_id', 'location_id', 'quantity'], 'integer'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'شناسه',
            'warehouse_id' => 'شناسه انبار',
            'variant_id' => 'شناسه variant',
            'location_id' => 'شناسه آدرس',
            'quantity' => 'مقدار',
        ];
    }

    public function getVariant()
    {
        return $this->hasOne(Variant::class, ['id' => 'location_id']);
    }

    public function getWarehouse()
    {
        return $this->hasOne(Warehouse::class, ['id' => 'warehouse_id']);
    }

    public function getWarehouseLocation()
    {
        return $this->hasOne(WarehouseLocation::class, ['id' => 'variant_id']);
    }
}