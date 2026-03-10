<?php
namespace ProductManagement\models;

use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\helpers\ArrayHelper;

class Attribute extends ActiveRecord
{
    public static function tableName()
    {
        return 'attribute';
    }

    public static function listOptions(): array
    {
        $attributes = self::find()->all();
        return ArrayHelper::map($attributes, 'id', 'name');
    }

    public function behaviors()
    {
        return [
            'timestamp' => [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
                'value' => new \yii\db\Expression('NOW()'),
            ],
        ];
    }

    public function rules()
    {
        return [
            [['name', 'type'], 'required'],
            [['display_label'], 'string'],
            [['is_filterable', 'is_required'], 'boolean'],
            [['name'], 'string', 'max' => 255],
            [['type'], 'in', 'range' => ['text', 'number', 'boolean', 'select']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'شناسه',
            'name' => 'نام ویژگی',
            'type' => 'نوع ورودی',
            'display_label' => 'لیبل نمایشی',
            'is_filterable' => 'قابل فیلتر',
            'is_required' => 'ضروری',
            'created_at' => 'تاریخ ایجاد',
            'updated_at' => 'تاریخ بروزرسانی',
        ];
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
