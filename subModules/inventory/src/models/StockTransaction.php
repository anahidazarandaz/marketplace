<?php
namespace Inventory\models;

use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\helpers\ArrayHelper;

class StockTransaction extends ActiveRecord
{
    public static function tableName()
    {
        return 'stock_transaction';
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
            [['warehouse_id', 'variant_id', 'quantity', 'type'], 'required'],
            [['warehouse_id', 'variant_id', 'quantity', 'reference_id', 'source_location_id', 'dest_location_id', 'created_by'], 'integer'],
            [['unit_cost'], 'number'],
            ['description', 'string', 'max' => 1000],
            [['batch_number', 'reference_type'], 'string', 'max' => 50],
            [['type'], 'in', 'range' =>['purchase_in','sale_out','transfer_in','transfer_out','adjustment','return','reserve','release']],
        ];

    }

    public function attributeLabels()
    {
        return [
            'id' => 'شناسه',
            'warehouse_id' => 'انبار',
            'variant_id' => 'کالا',
            'quantity' => 'مقدار',
            'type' => 'نوع تراکنش',
            'reference_type' => 'نوع ارجاع',
            'reference_id' => 'شناسه ارجاع',
            'source_location_id' => 'موقعیت مبدا',
            'dest_location_id' => 'موفعیت مقصد',
            'unit_cost' => 'قیمت واحد',
            'description' => 'توضیحات',
            'batch_number' => 'شماره دسته',
            'created_at' => 'تاریخ ایجاد',
            'created_by' => 'ایجاد شده توسط',
        ];
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios['create'] = ['warehouse_id', 'variant_id', 'quantity', 'type', 'reference_type', 'reference_id', 'source_location_id', 'dest_location_id', 'unit_cost', 'description', 'batch_number'];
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
}