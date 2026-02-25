<?php
namespace ProductManagement\models;

use yii\db\ActiveRecord;

class ProductVariantAttribute extends ActiveRecord
{
    public static function tableName()
    {
        return 'product_variant_attribute';
    }

    public function rules()
    {
        return [
            [['variant_id', 'attribute_value_id'], 'required'],
            [['variant_id', 'attribute_value_id'], 'integer'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'variant_id' => 'Variant',
            'attribute_value_id' => 'Attribute Value',
        ];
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