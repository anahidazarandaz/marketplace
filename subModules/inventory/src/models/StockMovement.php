<?php
namespace Inventory\models;

use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

class StockMovement extends ActiveRecord
{
    public static function tableName()
    {
        return 'stock_movement';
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
            [['from_warehouse_id', 'to_warehouse_id', 'variant_id', 'quantity'], 'required'],
            [['from_warehouse_id', 'to_warehouse_id', 'variant_id', 'quantity', 'requested_by', 'completed_by', 'created_by'], 'integer'],
            ['notes', 'string', 'max' => 1000],
            [['status'], 'in', 'range' =>['pending','in_transit','completed','cancelled']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'شناسه',
            'from_warehouse_id' => 'شناسه انبار مبدا',
            'to_warehouse_id' => 'شناسه انبار مقصد',
            'variant_id' => 'شناسه variant',
            'quantity' => 'مقدار',
            'status' => 'وضعیت',
            'requested_by' => 'درخواست شده توسط',
            'completed_by' => 'کامل شده توسط',
            'notes' => 'یادداشت ها',
            'created_at' => 'تاریخ ایجاد',
            'updated_at' => 'تاریخ بروزرسانی',
            'created_by' => 'ایجاد شده توسط',
        ];
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios['create'] = ['from_warehouse_id', 'to_warehouse_id', 'variant_id', 'quantity', 'status', 'requested_by', 'completed_by', 'notes'];
        $scenarios['update'] = $scenarios['create'];
        return $scenarios;
    }

    public function getFromWarehouse()
    {
        return $this->hasOne(Warehouse::class, ['id' => 'from_warehouse_id']);
    }

    public function getToWarehouse()
    {
        return $this->hasOne(Warehouse::class, ['id' => 'to_warehouse_id']);
    }

    public function getVariant()
    {
        return $this->hasOne(\ProductManagement\models\ProductVariant::class, ['id' => 'variant_id']);
    }
}