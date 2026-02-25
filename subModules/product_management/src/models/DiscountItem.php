<?php

namespace ProductManagement\models;

use yii\db\ActiveRecord;

class DiscountItem extends ActiveRecord
{
    public static function tableName()
    {
        return 'discount_item';
    }

    public function rules()
    {
        return [
            [['discount_id'], 'required'],
            [['discount_id', 'variant_id', 'product_id', 'category_id', 'brand_id'], 'integer'],
            [['created_at'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'discount_id' => 'Discount',
            'variant_id' => 'Variant',
            'product_id' => 'Product',
            'category_id' => 'Category',
            'brand_id' => 'Brand',
            'created_at' => 'Created At',
        ];
    }

    public function getDiscount()
    {
        return $this->hasOne(Discount::class, ['id' => 'discount_id']);
    }

    public function getVariant()
    {
        return $this->hasOne(ProductVariant::class, ['id' => 'variant_id']);
    }

    public static function findDiscountsForVariant($variant)
    {
        return Discount::find()
            ->joinWith('items')
            ->where([
                'OR',
                ['discount_item.variant_id' => $variant->id],
                ['discount_item.product_id' => $variant->product_id],
                ['discount_item.brand_id' => $variant->brand_id],
            ])
            ->all();
    }
}
