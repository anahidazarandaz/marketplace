<?php

namespace inventory\models;

use inventory\models\Inventory;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

class Product extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%product}}';
    }

    public function rules(): array
    {
        return [
            [['name', 'sku'], 'required'],
            [['name'], 'string', 'max' => 255],
            [['sku'], 'string', 'max' => 50],
            [['sku'], 'unique'],
        ];
    }
    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
                'value' => function() {
                    return date('Y-m-d H:i:s'); // human-readable datetime
                },
            ],
        ];
    }

    public function getInventory()
    {
        return $this->hasOne(Inventory::class, ['product_id' => 'id']);
    }

    public function getTransactions()
    {
        return $this->hasMany(\inventory\models\Transaction::class, ['product_id' => 'id']);
    }

}