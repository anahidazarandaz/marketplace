<?php

namespace hesabro\task\models;


use hesabro\task\models\Project;
use common\models\User;
/**
 * This is the model class for table "user_project".
 *
 * @property int $id
 * @property int $user_id
 * @property int $project_id
 * @property int|null $assigned_at
 *
 * @property Project $id0
 * @property User $id1
 */

class UserProject extends \yii\db\ActiveRecord
{




    public static function tableName()
    {
        return 'user_project';
    }

    public function rules()
    {
        return [
            [['user_id', 'project_id'], 'required'],
            [['user_id', 'project_id', 'assigned_at'], 'integer'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'project_id' => 'Project ID',
            'assigned_at' => 'Assigned At',
        ];
    }

    public function getProject()
    {
        return $this->hasOne(Project::class, ['id' => 'project_id']);
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }
}
