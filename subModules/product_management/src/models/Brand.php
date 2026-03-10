<?php

namespace ProductManagement\models;

use Yii;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;
use ProductManagement\traits\BaseBehaviorsTrait;
class Brand extends ActiveRecord
{
    use BaseBehaviorsTrait;
    public static function tableName()
    {
        return 'brand';
    }

    public static function listOptions(): array
    {
        $brands = self::find()->where(['is_deleted' => false, 'is_active' => true])->all();
//        $brands = self::find()->all();

        return ArrayHelper::map($brands, 'id', 'name');
    }

    public function rules()
    {
        return [
            [['name', 'slug'], 'required'],
            [['description'], 'string'],
            [['is_active', 'is_deleted'], 'boolean'],
            [['created_by', 'updated_by', 'deleted_by'], 'integer'],
            [['name', 'logo'], 'string', 'max' => 255],
            [['slug'], 'string', 'max' => 191],
            [['slug'], 'unique'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'شناسه',
            'name' => 'نام برند',
            'slug' => 'نامک (Slug)',
            'logo' => 'لوگو',
            'description' => 'توضیحات',
            'is_active' => 'وضعیت فعال',
            'created_at' => 'تاریخ ایجاد',
            'created_by' => 'ایجاد شده توسط',
            'updated_at' => 'تاریخ بروزرسانی',
            'updated_by' => 'بروزرسانی توسط',
            'is_deleted' => 'حذف شده',
            'deleted_by' => 'حذف توسط',
            'deleted_at' => 'تاریخ حذف',
        ];
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios['create'] = ['name', 'slug', 'logo', 'description', 'is_active'];
        $scenarios['update'] = $scenarios['create'];
        return $scenarios;
    }

    public function getVariants()
    {
        return $this->hasMany(ProductVariant::class, ['brand_id' => 'id']);
    }
}
