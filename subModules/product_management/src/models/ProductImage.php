<?php

namespace ProductManagement\models;

use yii\db\ActiveRecord;
use ProductManagement\traits\BaseBehaviorsTrait;
class ProductImage extends ActiveRecord
{
    use BaseBehaviorsTrait;

    public static function tableName()
    {
        return 'product_image';
    }

    public function rules()
    {
        return [
            [['product_id', 'variant_id', 'image_url'], 'required'],
            [['product_id', 'variant_id', 'sort_order', 'deleted_by'], 'integer'],
            [['is_primary', 'is_thumbnail', 'is_deleted'], 'boolean'],
            [['image_url', 'alt_text'], 'string', 'max' => 255],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'product_id' => 'Product',
            'variant_id' => 'Variant',
            'image_url' => 'Image URL',
            'alt_text' => 'Alt Text',
            'sort_order' => 'Sort Order',
            'is_primary' => 'Primary',
            'is_thumbnail' => 'Thumbnail',
            'is_deleted' => 'Deleted',
            'deleted_by' => 'Deleted By',
            'created_at' => 'Created At',
            'created_by' => 'Created By',
            'updated_at' => 'Updated At',
            'updated_by' => 'Updated By',
        ];
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios['create'] = ['product_id', 'variant_id', 'image_url', 'alt_text', 'sort_order', 'is_primary', 'is_thumbnail'];
        $scenarios['update'] = ['product_id', 'variant_id', 'image_url', 'alt_text', 'sort_order', 'is_primary', 'is_thumbnail'];
        return $scenarios;
    }

    public function getProduct()
    {
        return $this->hasOne(Product::class, ['id' => 'product_id']);
    }

    public function getVariant()
    {
        return $this->hasOne(ProductVariant::class, ['id' => 'variant_id']);
    }
}
