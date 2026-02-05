<?php

namespace common\models;

use yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\behaviors\BlameableBehavior;
use yii2tech\ar\softdelete\SoftDeleteBehavior;
use yii\helpers\ArrayHelper;

class Attribute extends ActiveRecord
{
    public static function tableName()
    {
        return 'Attribute';
    }

    public static function listOptions(): array
    {
        $attributes = self::find()->where(['is_deleted' => false])->all();
        return ArrayHelper::map($attributes, 'id', 'name');
    }

    public function behaviors()
    {
        return [TimestampBehavior::class, BlameableBehavior::class, 'softDeleteBehavior' => ['class' => SoftDeleteBehavior::class, 'softDeleteAttributeValues' => ['is_deleted' => true], 'restoreAttributeValues' => ['is_deleted' => false],]];
    }

    public function rules()
    {
        return [[['name', 'type'], 'required'], [['display_label'], 'string'], [['is_filterable', 'is_required'], 'boolean'], [['name'], 'string', 'max' => 255], [['type'], 'in', 'range' => ['text', 'number', 'boolean', 'select']],];
    }

    public function attributeLabels()
    {
        return ['id' => 'ID', 'name' => 'Name', 'type' => 'Type', 'display_label' => 'Display Label', 'is_filterable' => 'Filterable', 'is_required' => 'Required', 'is_deleted' => 'Deleted', 'created_at' => 'Created At', 'created_by' => 'Created By', 'updated_at' => 'Updated At', 'updated_by' => 'Updated By',];
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios['create'] = ['name', 'type', 'display_label', 'is_filterable', 'is_required'];
        $scenarios['update'] = ['name', 'type', 'display_label', 'is_filterable', 'is_required'];
        return $scenarios;
    }

    public function getValues()
    {
        return $this->hasMany(AttributeValue::class, ['attribute_id' => 'id']);
    }
}