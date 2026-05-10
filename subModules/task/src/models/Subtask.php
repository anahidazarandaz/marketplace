<?php

namespace hesabro\task\models;

use Yii;
use hesabro\task\models\Tasks;
/**
 * This is the model class for table "subtask".
 *
 * @property int $id
 * @property string $detail
 * @property int $task_id
 * @property int $sort_order
 * @property int $done
 * @property int $deleted_at
 *


 *
 *
 * @property Tasks $task
 */
class Subtask extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */






    public static function tableName()
    {
        return '{{%subtask}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['detail', 'task_id'], 'required'],
            [['detail'], 'string'],
            [['task_id','sort_order','done','deleted_at'], 'integer'],
            [['task_id'], 'exist', 'skipOnError' => true, 'targetClass' => Tasks::class, 'targetAttribute' => ['task_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'detail' => 'Detail',
            'task_id' => 'Task ID',
            'sort_order'=>'Sort Order',
            'done'=>'Done',
            'deleted_at'=>'deleted_at'
        ];
    }

    /**
     * Gets query for [[Task]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTask()
    {
        return $this->hasOne(Tasks::class, ['id' => 'task_id']);
    }

}
