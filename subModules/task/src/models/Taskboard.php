<?php

namespace hesabro\task\models;

use Yii;
use hesabro\task\models\Project;

/**
 * This is the model class for table "task_board".
 *
 * @property int $id
 * @property string $name
 * @property int|null $is_deleted
 * @property int $project_id
 *
 *
 * @property Tasks[] $tasks
 */
class Taskboard extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */





    public static function tableName()
    {
        return 'task_board';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['is_deleted'], 'default', 'value' => null],
            [['name','project_id'], 'required','message'=>'نمس تواند خالی باشد'],
            [['is_deleted'], 'integer','message'=>"باید از نوع عددی باشد"],
            [['name'], 'string', 'max' => 255,'message'=>'نمی تواند بیشتر از 255 کارکتر باشد'],
            ['project_id','exist','skipOnError'=>true,'targetClass'=>Project::class,'targetAttribute'=>['project_id'=>'id'],'message'=>'پروژه مورد نظر وجود نداد']

        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'is_deleted' => 'Is Deleted',
            "project_id"=>"Project Id"
        ];
    }

    /**
     * Gets query for [[Tasks]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTasks()
    {
        return $this->hasMany(Tasks::class, ['board_id' => 'id']);
    }
 
   public function getAssignableTasks(){
        return $this->hasMany(Tasks::class, ['board_id' => 'id'])
        ->where(['status' => Tasks::STATUS_ASSIGABLE]);
    }


}
