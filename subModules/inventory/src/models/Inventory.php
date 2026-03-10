<?php

namespace inventory\models;

use inventory\models\Product;
use yii\db\ActiveRecord;

class Inventory extends ActiveRecord {
    public static function tableName()
    {
        return 'inventory';
    }

    public function rules()
    {
        return [
            [['product_id', 'warehouse_id', 'total_quantity', 'updated_at', 'reserved_quantity'], 'required'],
            [['product_id', 'warehouse_id', 'total_quantity', 'reserved_quantity'], 'integer'],
            [['updated_at'], 'safe'],
            [['product_id', 'warehouse_id'], 'unique', 'targetAttribute' => ['product_id', 'warehouse_id']],
        ];
    }

    // fields to return to api
    public function fields()
    {
        return [
            'sku' => function () {
                return $this->product ? $this->product->sku : null;
            },
            'product_name' => function () {
                return $this->product ? $this->product->name : null;
            },
            'warehouse' => function () {
                return $this->warehouse ? $this->warehouse->title : null;
            },
            'total_quantity',
            'reserved_quantity',
            'updated_at',
        ];
    }

    public function getProduct()
    {
        return $this->hasOne(\inventory\models\Product::class, ['id' => 'product_id']);
    }

    public function getWarehouse()
    {
        return $this->hasOne(\inventory\models\Warehouse::class, ['id' => 'warehouse_id']);
    }
}