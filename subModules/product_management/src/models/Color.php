<?php

namespace ProductManagement\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;

class Color extends ActiveRecord
{
    public static function tableName()
    {
        return 'color';
    }

    public static function listOptions(): array
    {
        $colors = self::find()->where(['is_active' => true])->all();
        return ArrayHelper::map($colors, 'id', 'name');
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
            [['name'], 'required'],
            [['is_active'], 'boolean'],
            [['name'], 'string', 'max' => 100],
            [['hex_code'], 'string', 'max' => 7],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'شناسه',
            'name' => 'نام رنگ',
            'hex_code' => 'کد رنگ (Hex)',
            'is_active' => 'وضعیت فعال',
            'created_at' => 'تاریخ ایجاد',
            'updated_at' => 'تاریخ بروزرسانی',
        ];
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios['create'] = ['name', 'hex_code', 'is_active'];
        $scenarios['update'] = ['name', 'hex_code', 'is_active'];
        return $scenarios;
    }

    public function getVariants()
    {
        return $this->hasMany(ProductVariant::class, ['color_id' => 'id']);
    }
}