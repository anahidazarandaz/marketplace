<?php
namespace Inventory\models;

use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\helpers\ArrayHelper;

class Warehouse extends ActiveRecord
{
    public static function tableName()
    {
        return 'warehouse';
    }

    public static function listOptions(): array
    {
        $warehouses = self::find()->where(['is_deleted' => false])->all();
        return ArrayHelper::map($warehouses, 'id', 'title');
    }

    public function behaviors()
    {
        return [
            'timestamp' => [
                'class' => TimestampBehavior::class,
                'deletedAtAttribute' => 'deleted_at',
                'value' => new \yii\db\Expression('NOW()'),
            ],
        ];
    }

    public function rules()
    {
        return [
            [['title', 'code', 'manager_id'], 'required'],
            [['manager_id', 'deleted_by'], 'integer'],
            [['is_active', 'is_deleted'], 'boolean'],
            [['latitude', 'longitude'], 'decimal'],
            [['address'], 'string'],
            [['title'], 'string', 'max' => 255],
            [['code'], 'string', 'max' => 50],
            [['postal_code'], 'string', 'max' => 10],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'شناسه',
            'title' => 'عنوان',
            'code' => 'کد',
            'address' => 'آدرس',
            'postal_code' => 'کد پستی',
            'latitude' => 'عرض جغرافیایی',
            'longitude' => 'طول جغرافیایی',
            'manager_id' => 'مدیریت',
            'is_active' => 'وضعیت فعال',
            'is_deleted' => 'حذف شده',
            'deleted_by' => 'حذف توسط',
            'deleted_at' => 'تاریخ حذف',
        ];
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios['create'] = ['title', 'code', 'address', 'postal_code', 'latitude', 'longitude', 'manager_id', 'is_active'];
        $scenarios['update'] = $scenarios['create'];
        return $scenarios;
    }

    public function getWarehouseLocation()
    {
        return $this->hasOne(WarehouseLocation::class, ['warehouse_id' => 'id']);
    }
}