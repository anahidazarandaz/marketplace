<?php

namespace inventory\models;

use inventory\models\Inventory;
use yii\db\ActiveRecord;

class Warehouse extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%warehouse}}';
    }

    public function rules()
    {
        return [
            [['title', 'address'], 'required'],
            [['title', 'address'], 'string', 'max' => 255],
        ];
    }

    public function getInventories()
    {
        return $this->hasMany(Inventory::class, ['warehouse_id' => 'id']);
    }
}