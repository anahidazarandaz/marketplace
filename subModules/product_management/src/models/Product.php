<?php

namespace ProductManagement\models;

use Yii;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;
use ProductManagement\traits\BaseBehaviorsTrait;
class Product extends ActiveRecord
{
    use BaseBehaviorsTrait;

    public static function tableName()
    {
        return 'product';
    }

    public static function listOptions()
    {
        $products = self::find()->all();
        return ArrayHelper::map($products, 'id', 'name');
    }

    public function rules()
    {
        return [
            [['name', 'slug'], 'required'],
            [['description', 'short_description', 'meta_description'], 'string'],
            [['has_variant'], 'boolean'],
            [['category_id', 'deleted_by'], 'integer'],
            [['status'], 'in', 'range' => ['Draft', 'Published', 'Archived']],
            [['name', 'meta_title'], 'string', 'max' => 255],
            [['slug'], 'string', 'max' => 191],
            [['slug'], 'unique'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'شناسه',
            'name' => 'نام محصول',
            'slug' => 'نامک (Slug)',
            'description' => 'توضیحات کامل',
            'short_description' => 'توضیحات کوتاه',
            'status' => 'وضعیت',
            'has_variant' => 'تنوع دارد؟',
            'category_id' => 'دسته‌بندی',
            'meta_title' => 'عنوان سئو',
            'meta_description' => 'توضیحات سئو',
            'is_deleted' => 'حذف شده',
            'deleted_by' => 'حذف توسط',
            'created_at' => 'تاریخ ایجاد',
            'created_by' => 'ایجاد شده توسط',
            'updated_at' => 'تاریخ بروزرسانی',
            'updated_by' => 'بروزرسانی توسط',
            'deleted_at' => 'تاریخ حذف',
        ];
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios['create'] = [
            'name', 'slug', 'description', 'short_description',
            'status', 'has_variant', 'category_id', 'meta_title', 'meta_description'
        ];
        $scenarios['update'] = $scenarios['create'];
        return $scenarios;
    }

    public function getCategory()
    {
        return $this->hasOne(Category::class, ['id' => 'category_id']);
    }

    public function getVariants()
    {
        return $this->hasMany(ProductVariant::class, ['product_id' => 'id']);
    }

    public function getImages()
    {
        return $this->hasMany(ProductImage::class, ['product_id' => 'id']);
    }
}
