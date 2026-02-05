<?php

namespace common\models;

use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;
use yii2tech\ar\softdelete\SoftDeleteBehavior;

class Color extends ActiveRecord
{
    public static function tableName()
    {
        return 'Color';
    }

    public static function listOptions(): array
    {
        $colors = self::find()->where(['is_active' => true, 'is_deleted' => false])->all();
        return ArrayHelper::map($colors, 'id', 'name');
    }

    public function behaviors()
    {
        return [TimestampBehavior::class, BlameableBehavior::class, 'softDeleteBehavior' => ['class' => SoftDeleteBehavior::class, 'softDeleteAttributeValues' => ['is_deleted' => true], 'restoreAttributeValues' => ['is_deleted' => false],]];
    }

    public function rules()
    {
        return [[['name'], 'required'], [['is_active'], 'boolean'], [['name'], 'string', 'max' => 100], [['hex_code'], 'string', 'max' => 7], [['image_url'], 'string', 'max' => 255],];
    }

    public function attributeLabels()
    {
        return ['id' => 'ID', 'name' => 'Name', 'hex_code' => 'Hex Code', 'image_url' => 'Image URL', 'is_active' => 'Active', 'is_deleted' => 'Deleted', 'created_at' => 'Created At', 'created_by' => 'Created By', 'updated_at' => 'Updated At', 'updated_by' => 'Updated By',];
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios['create'] = ['name', 'hex_code', 'image_url', 'is_active'];
        $scenarios['update'] = ['name', 'hex_code', 'image_url', 'is_active'];
        return $scenarios;
    }

    public function getVariants()
    {
        return $this->hasMany(ProductVariant::class, ['color_id' => 'id']);
    }
}