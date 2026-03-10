<?php

namespace ProductManagement\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

class Storage extends ActiveRecord
{
    public static function tableName()
    {
        return 'storage';
    }

    public function behaviors()
    {
        return [
            'timestamp' => [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
                'value' => new \yii\db\Expression('NOW()'),
            ],
        ];
    }

    public function rules()
    {
        return [
            [['value'], 'required'],
            [['is_active'], 'boolean'],
            [['value'], 'string', 'max' => 50],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'شناسه',
            'value' => 'مقدار حافظه',
            'is_active' => 'وضعیت فعال',
            'created_at' => 'تاریخ ایجاد',
            'updated_at' => 'تاریخ بروزرسانی',
        ];
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios['create'] = ['value', 'is_active'];
        $scenarios['update'] = ['value', 'is_active'];
        return $scenarios;
    }

    public function getVariants()
    {
        return $this->hasMany(ProductVariant::class, ['storage_id' => 'id']);
    }

}