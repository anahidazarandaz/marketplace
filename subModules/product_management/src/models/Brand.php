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
            [['name', 'logo'], 'string', 'max' => 255],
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
            'logo' => 'Logo',
            'description' => 'Description',
            'is_active' => 'Active',
            'is_deleted' => 'Deleted',
            'created_at' => 'Created At',
            'created_by' => 'Created By',
            'updated_at' => 'Updated At',
            'updated_by' => 'Updated By',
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
