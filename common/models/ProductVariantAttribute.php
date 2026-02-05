<?php

namespace common\models;

use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

class ProductVariantAttribute extends ActiveRecord
{
    public static function tableName()
    {
        return 'ProductVariantAttribute';
    }

    public function behaviors()
    {
        return [TimestampBehavior::class, BlameableBehavior::class,];
    }

    public function rules()
    {
        return [[['variant_id', 'attribute_value_id'], 'required'], [['variant_id', 'attribute_value_id'], 'integer'],];
    }

    public function attributeLabels()
    {
        return ['id' => 'ID', 'variant_id' => 'Variant', 'attribute_value_id' => 'Attribute Value', 'created_at' => 'Created At', 'created_by' => 'Created By', 'updated_at' => 'Updated At', 'updated_by' => 'Updated By',];
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios['create'] = ['variant_id', 'attribute_value_id'];
        $scenarios['update'] = ['variant_id', 'attribute_value_id'];
        return $scenarios;
    }

    public function getVariant()
    {
        return $this->hasOne(ProductVariant::class, ['id' => 'variant_id']);
    }

    public function getAttributeValue()
    {
        return $this->hasOne(AttributeValue::class, ['id' => 'attribute_value_id']);
    }
}