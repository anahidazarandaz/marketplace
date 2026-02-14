<?php

namespace common\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\behaviors\BlameableBehavior;
use yii\helpers\ArrayHelper;
use yii2tech\ar\softdelete\SoftDeleteBehavior;

class Category extends ActiveRecord
{
    public static function tableName()
    {
        return 'category';
    }

    public static function listOptions(): array
    {
        $categories = self::find()->all();
        return ArrayHelper::map($categories, 'id', 'name');
    }

    public static function find()
    {
        return parent::find()->where(['is_deleted' => false]);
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
            [['description', 'meta_title', 'meta_description'], 'string'],
            [['parent_id', 'level', 'sort_order', 'deleted_by'], 'integer'],
            [['is_active', 'is_deleted'], 'boolean'],
            [['name', 'meta_title'], 'string', 'max' => 255],
            [['slug'], 'string', 'max' => 191],
            [['slug'], 'unique'],
            [['parent_id'], 'exist', 'skipOnError' => true, 'target_class' => self::class, 'targetAttribute' => ['parent_id' => 'id']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'parent_id' => 'Parent Category',
            'name' => 'Name',
            'slug' => 'Slug',
            'description' => 'Description',
            'meta_title' => 'Meta Title',
            'meta_description' => 'Meta Description',
            'level' => 'Level',
            'sort_order' => 'Sort Order',
            'is_active' => 'Active',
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
        $scenarios['create'] = ['name', 'slug', 'description', 'meta_title', 'meta_description', 'parent_id', 'level', 'sort_order', 'is_active'];
        $scenarios['update'] = ['name', 'slug', 'description', 'meta_title', 'meta_description', 'parent_id', 'level', 'sort_order', 'is_active'];
        return $scenarios;
    }

    public function getParent()
    {
        return $this->hasOne(Category::class, ['id' => 'parent_id']);
    }

    public function getChildren()
    {
        return $this->hasMany(Category::class, ['parent_id' => 'id']);
    }

    public function isActive(): bool
    {
        return (bool)$this->is_active;
    }

    public function canUpdate(): bool
    {
        return Yii::$app->user->can('updateCategory');
    }

    public function canDelete(): bool
    {
        return Yii::$app->user->can('deleteCategory');
    }
}
