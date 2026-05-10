<?php

namespace hesabro\task\models;
use hesabro\task\models\Workdesk;
use hesabro\task\models\Task;
use hesabro\task\models\UserProject;
use common\models\User;

use Yii;

/**
 * This is the model class for table "projects".
 *
 * @property int $id
 * @property string $title
 * @property string|null $description
 * @property int|null $owner_id
 * @property int|null $work_desk_id
 * @property int|null $create_at
 * @property int|null $updated_at
 * @property int|null $deleted_at

 *
 * @property  User $owner
 * @property  Task[] $tasks
 * @property UserProject[] $userProjects
 * @property Workdesk $workDesk
 */
class Project extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */





    public static function tableName()
    {
        return 'projects';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['description', 'owner_id', 'work_desk_id', 'create_at', 'updated_at','deleted_at'], 'default', 'value' => null,],
            [['title'], 'required','message'=>'نمی تواند خالی باشد'],
            [['description'], 'string'],
            [['owner_id', 'work_desk_id', 'create_at', 'updated_at'], 'integer','message'=>'معتبر نیست'],
            [['title'], 'string', 'max' => 255,'message'=>'نمی تواند بیشتر از 255 کارکتر باشد'],
            [['owner_id'], 'exist', 'skipOnError' => true, 'targetClass' =>  User::class, 'targetAttribute' => ['owner_id' => 'id'],'message'=>'معتبر نیست'],
            [['work_desk_id'], 'exist', 'skipOnError' => true, 'targetClass' => Workdesk::class, 'targetAttribute' => ['work_desk_id' => 'id'],'message'=>'معتبر نیست'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'عنوان',
            'description' => 'توضیحات',
            'owner_id' => 'مسعول پروژه',
            'work_desk_id' => 'میز کار',
            'create_at' => 'Create At',
            'updated_at' => 'Updated At',
            'deleted_at'=>' Deleted at'
        ];
    }

    /**
     * Gets query for [[Owner]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOwner()
    {
        return $this->hasOne(User::class, ['id' => 'owner_id']);
    }

     public function getOwnerName()
    {
        return $this->owner ? $this->owner->full_name : null;
    }
    /**
     * Gets query for [[Tasks]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTasks()
    {
        return $this->hasMany(Task::class, ['project_id' => 'id']);
    }

    /**
     * Gets query for [[UserProjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUserProjects()
    {
        return $this->hasMany(UserProject::class, ['project_id' => 'id']);
    }

    /**
     * Gets query for [[WorkDesk]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getWorkDesk()
    {
        return $this->hasOne(Workdesk::class, ['id' => 'work_desk_id']);
    }


}
