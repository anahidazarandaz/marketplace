<?php

namespace common\models;

use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\behaviors\BlameableBehavior;
use yii\helpers\ArrayHelper;
use yii2tech\ar\softdelete\SoftDeleteBehavior;

class Product extends ActiveRecord
{
    public static function tableName()
    {
        return 'product';
    }

    public static function listOptions()
    {
        $products = self::find()->where(['is_deleted' => false])->all();
        return ArrayHelper::map($products, 'id', 'name');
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
            'id' => 'ID',
            'name' => 'Name',
            'slug' => 'Slug',
            'description' => 'Description',
            'short_description' => 'Short Description',
            'status' => 'Status',
            'has_variant' => 'Has Variant',
            'category_id' => 'Category',
            'meta_title' => 'Meta Title',
            'meta_description' => 'Meta Description',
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
