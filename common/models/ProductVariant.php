<?php

namespace common\models;

use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\behaviors\BlameableBehavior;
use yii2tech\ar\softdelete\SoftDeleteBehavior;

class ProductVariant extends ActiveRecord
{
    public static function tableName()
    {
        return 'product_variant';
    }

    public function behaviors()
    {
        return [
            TimestampBehavior::class,
            BlameableBehavior::class,
            'softDeleteBehavior' => [
                'class' => SoftDeleteBehavior::class,
                'softDeleteAttributeValues' => ['is_deleted' => true],
                'restoreAttributeValues' => ['is_deleted' => false],
            ],
        ];
    }

    public function rules()
    {
        return [
            [['product_id', 'sku', 'variant_label', 'status', 'price_reference'], 'required'],
            [['product_id', 'brand_id', 'color_id', 'storage_id', 'ram_id', 'deleted_by'], 'integer'],
            [['price_reference'], 'number'],
            [['is_deleted'], 'boolean'],
            [['variant_label'], 'string', 'max' => 255],
            [['sku'], 'string', 'max' => 191],
            [['sku'], 'unique'],
            [['status'], 'in', 'range' => ['Active', 'Inactive']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'product_id' => 'Product',
            'sku' => 'SKU',
            'variant_label' => 'Variant Label',
            'status' => 'Status',
            'price_reference' => 'Price',
            'brand_id' => 'Brand',
            'color_id' => 'Color',
            'storage_id' => 'Storage',
            'ram_id' => 'RAM',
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
        $scenarios['create'] = ['product_id', 'sku', 'variant_label', 'status', 'price_reference', 'brand_id', 'color_id', 'storage_id', 'ram_id'];
        $scenarios['update'] = ['product_id', 'sku', 'variant_label', 'status', 'price_reference', 'brand_id', 'color_id', 'storage_id', 'ram_id'];
        return $scenarios;
    }

    public function getProduct()
    {
        return $this->hasOne(Product::class, ['id' => 'product_id']);
    }

    public function getBrand()
    {
        return $this->hasOne(Brand::class, ['id' => 'brand_id']);
    }

    public function getColor()
    {
        return $this->hasOne(Color::class, ['id' => 'color_id']);
    }

    public function getStorage()
    {
        return $this->hasOne(Storage::class, ['id' => 'storage_id']);
    }

    public function getRam()
    {
        return $this->hasOne(Ram::class, ['id' => 'ram_id']);
    }

    public function getImages()
    {
        return $this->hasMany(ProductImage::class, ['variant_id' => 'id']);
    }

    public function getAttributeValues()
    {
        return $this->hasMany(ProductVariantAttribute::class, ['variant_id' => 'id']);
    }
}
