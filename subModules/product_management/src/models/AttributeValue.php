<?php

namespace ProductManagement\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

class AttributeValue extends ActiveRecord
{
    public static function tableName()
    {
        return 'attribute_value';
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
        return [[['attribute_id'], 'required'], [['value_text'], 'string'], [['value_numeric'], 'number'], [['attribute_id'], 'integer'],];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'شناسه',
            'attribute_id' => 'ویژگی مرتبط',
            'value_text' => 'مقدار متنی',
            'value_numeric' => 'مقدار عددی',
            'created_at' => 'تاریخ ایجاد',
            'updated_at' => 'تاریخ بروزرسانی',
        ];
    }


    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios['create'] = ['attribute_id', 'value_text', 'value_numeric'];
        $scenarios['update'] = ['attribute_id', 'value_text', 'value_numeric'];
        return $scenarios;
    }

    public function getAttribute($name)
    {
        return $this->hasOne(Attribute::class, ['id' => 'attribute_id']);
    }

    public function getAttributeRel()
    {
        return $this->hasOne(Attribute::class, ['id' => 'attribute_id']);
    }

    public function getVariants()
    {
        return $this->hasMany(ProductVariantAttribute::class, ['attribute_value_id' => 'id']);
    }
}
