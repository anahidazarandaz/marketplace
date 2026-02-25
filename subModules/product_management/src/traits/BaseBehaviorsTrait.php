<?php
namespace ProductManagement\traits;

use yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii2tech\ar\softdelete\SoftDeleteBehavior;

trait BaseBehaviorsTrait
{
    public function behaviors()
    {
        return [
            'timestamp' => [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
                'value' => new \yii\db\Expression('NOW()'),
            ],

            'blameable' => [
                'class' => BlameableBehavior::class,
                'createdByAttribute' => 'created_by',
                'updatedByAttribute' => 'updated_by',
            ],

            'softDeleteBehavior' => [
                'class' => SoftDeleteBehavior::class,
                'softDeleteAttributeValues' => [
                    'is_deleted' => 1,
                    'deleted_by' => Yii::$app->user->id ?? null,
                    // type: DATETIME/ TIMESTAMP -> new \yii\db\Expression('NOW()')
                    'deleted_at' => new \yii\db\Expression('NOW()'),
                    // type:int -> time()
//                    'deleted_at' => time(),
                ],
                'restoreAttributeValues' => [
                    'is_deleted' => 0,
                    'deleted_by' => null,
                    'deleted_at' => null,
                ],
            ],
        ];
    }

    public function softDelete()
    {
        $behavior = $this->getBehavior('softDeleteBehavior');
        return $behavior ? $behavior->softDelete() : false;
    }

    public function restore()
    {
        $behavior = $this->getBehavior('softDeleteBehavior');
        return $behavior ? $behavior->restore() : false;
    }
}
