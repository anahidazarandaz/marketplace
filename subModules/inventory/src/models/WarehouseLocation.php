<?php
namespace Inventory\models;

use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

class WarehouseLocation extends ActiveRecord
{
    public static function tableName()
    {
        return 'warehouse_location';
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
            [['warehouse_id', 'code', 'name'], 'required'],
            [['warehouse_id', 'parent_id'], 'integer'],
            [['is_active'], 'boolean'],
            [['name'], 'string', 'max' => 255],
            [['code'], 'string', 'max' => 50],
            [['type'], 'in', 'range' => ['zone', 'aisle', 'shelf', 'bin']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'شناسه',
            'warehouse_id' => 'شناسه انبار',
            'parent_id' => 'دسته مادر',
            'code' => 'کد',
            'name' => 'نام',
            'type' => 'نوع',
            'is_active' => 'وضعیت فعال',
            'created_at' => 'تاریخ ایجاد',
        ];
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios['create'] = ['warehouse_id', 'parent_id', 'code', 'type', 'is_active'];
        $scenarios['update'] = $scenarios['create'];
        return $scenarios;
    }

    public function getWarehouse()
    {
        return $this->hasOne(Warehouse::class, ['id' => 'warehouse_id']);
    }

    public function getParent()
    {
        return $this->hasOne(WarehouseLocation::class, ['id' => 'parent_id']);
    }
}