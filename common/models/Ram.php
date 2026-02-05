<?php

namespace common\models;

use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

class Ram extends ActiveRecord
{
    public static function tableName()
    {
        return 'Ram';
    }

    public function behaviors()
    {
        return [TimestampBehavior::class, BlameableBehavior::class,];
    }

    public function rules()
    {
        return [[['value'], 'required'], [['as_active'], 'boolean'], [['value'], 'string', 'max' => 50]];
    }

    public function attributeLabels()
    {
        return ['id' => 'ID', 'value' => 'RAM Value', 'is_active' => 'Active', 'created_at' => 'Created At', 'created_by' => 'Created By', 'updated_at' => 'Updated At', 'updated_by' => 'Updated By',];
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios['create'] = ['value', 'is_active'];
        $scenarios['update'] = ['value', 'is_active'];
        return $scenarios;
    }

    public function getVariants()
    {
        return $this->hasMany(ProductVariant::class, ['ram_id' => 'id']);
    }
}