<?php

namespace hesabro\task\models;


namespace hesabro\task\models;

use Yii;
use hesabro\task\models\Project;
use common\models\User;
/**
 * This is the model class for table "tasks".
 *
 * @property int $id
 * @property string $title
 * @property string $description
 * @property int $status
 * @property int $priority
 * @property int|null $assignee_id
 * @property int|null $due_date
 * @property int|null $created_at
 * @property int|null $updated_at
 * @property int $sort_order
 * @property int|null $project_id
 * @property int|null $board_id
 *  @property int $tags_json
 * @property int $created_by
 *  @property int $done

 *

 *
 * @property User $assignee
 * @property Projects $project
 * @property Subtask[] $subtasks
 * @property Taskboard $board
 * @property User $create_by


 */
class Tasks extends \yii\db\ActiveRecord
{
    const STATUS_NOT_ASSIGABLE=0;
    const STATUS_ASSIGABLE=1;



    const Statuse=[self::STATUS_NOT_ASSIGABLE, self::STATUS_ASSIGABLE];
    const PRIORITIES=[0,1,2];


    /**
     * {@inheritdoc}
     */




    public static function tableName()
    {
        return 'tasks';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['assignee_id', 'due_date', 'created_at', 'updated_at', 'project_id','created_by','tags_json'], 'default', 'value' => null],
            [['priority'], 'default', 'value' => 0],
            [['title', 'description', 'sort_order'], 'required','message'=>'نمی تواند خالی باشد'],
            [['description'], 'string'],
            [['status', 'priority', 'assignee_id', 'due_date', 'created_at', 'updated_at', 'sort_order', 'project_id'], 'integer','message'=>'باید عددی باشد'],
            [['title'], 'string', 'max' => 200,'message'=>'نمی تواند بیشتر از 200 کارکتر باشد'],
            [['assignee_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['assignee_id' => 'id'],'message'=>'کاربر مرود نظر وجود ندارد'],
            [['project_id'], 'exist', 'skipOnError' => true, 'targetClass' => Project::class, 'targetAttribute' => ['project_id' => 'id'],'message'=>'پروژه مورد نظر وجود ندارد'],
            ['priority','in','range'=>self::PRIORITIES,'message'=>'اولویت معتبر نیست'],
            ['status','in','range'=>self::Statuse,'message'=>'وضعیت معتبر نیست'],
            ['board_id','exist','skipOnError'=>true,'targetClass'=>Taskboard::class,'targetAttribute'=>['board_id'=>'id'],'message'=>'بورد مورد نظر وجود نداد']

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
            'status' => 'Status',
            'priority' => 'Priority',
            'assignee_id' => 'کاربر',
            'due_date' => 'زمان یادآوری',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'sort_order' => 'Sort Order',
            'project_id' => 'Project ID',
            'board_id'=>'Board Id',
            'tags_json'=>'Tags json',
            'created_by'=>'created_by'
        ];
    }

    /**
     * Gets query for [[Assignee]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAssignee()
    {
        return $this->hasOne(User::class, ['id' => 'assignee_id']);
    }

    /**
     * Gets query for [[Project]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProject()
    {
        return $this->hasOne(Project::class, ['id' => 'project_id']);
    }

    /**
     * Gets query for [[Subtasks]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubtasks()
    {
        return $this->hasMany(Subtask::class, ['task_id' => 'id'])->andWhere(['deleted_at'=>null]);
    }

    public function getCreater(){
        return $this->hasOne(User::class, ['id' => 'created_by']);

    }

    public static function getAssignableTasks()
    {
        return self::find()
            ->where(['status' => self::STATUS_ASSIGABLE])
            ->all();
    }
    public static function getAssignableTasksWithSubs()
    {
        return self::find()
            ->where(['status' => self::STATUS_ASSIGABLE])->with('subtasks')
            ->all();
    }

    public function getTagJson(){
        return json_decode($this->tags_json);
    }

    public function setTagJson(){
        $this->tags_json=json_encode($this->tags_json);

    }

}
use Yii;
use hesabro\task\models\Project;
use hesabro\task\models\Subtask;
/**
 * This is the model class for table "tasks".
 *
 * @property int $id
 * @property string $title
 * @property string $description
 * @property int $status
 * @property int $priority
 * @property int|null $assignee_id
 * @property int|null $due_date
 * @property int|null $created_at
 * @property int|null $updated_at
 * @property int $sort_order
 * @property int $project_id
 * @property int $tags_json
 * @property int $created_by
 *  @property int $done
 *
 * @property User $assignee
 * @property Projects $project
 * @property Subtask[] $subtasks
 * @property Taskboard $board

 */
class Task extends \yii\db\ActiveRecord
{

    const STATUS_NOT_ASSIGABLE="0";
    const STATUS_ASSIGABLE="1";



    const Statuse=[self::STATUS_NOT_ASSIGABLE, self::STATUS_ASSIGABLE];
    const PRIORITIES=["0","1","2"];

    /**
     * {@inheritdoc}
     */



    public static function tableName()
    {
        return 'tasks';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['assignee_id', 'due_date', 'created_at', 'updated_at','project_id','created_by','tags_json'], 'default', 'value' => null],
            [['priority'], 'default', 'value' => 0],
            [['title', 'description', 'sort_order'], 'required','message'=>'این فیلد نمی توناد خالی باشد'],
            [['description'], 'string'],
            [['status', 'priority', 'assignee_id', 'due_date', 'created_at', 'updated_at', 'sort_order', 'project_id'], 'integer','message'=>'باید عددی باشد'],
            [['title'], 'string', 'max' => 200],
            [['sort_order'], 'unique'],
            [['assignee_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['assignee_id' => 'id']],
            [['project_id'], 'exist', 'skipOnError' => true, 'targetClass' => Project::class, 'targetAttribute' => ['project_id' => 'id']],
            [['created_by'],'exit','skipOnError'=>true,'targetClass'=>User::class,'targetAttribute'=>['created_by','id'],'message'=>'بورد مورد نظر وجود نداد' ]

        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'عنوان فعالیت',
            'description' => 'توضیحات',
            'description' => 'توضیحات',
            'status' => 'وظعیت',
            'priority' => 'الویت',
            'assignee_id' => 'کاربر',
            'due_date' => 'مهلت',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'sort_order' => 'ترتیب',
            'project_id' => 'پروژه',
            'created_by'=>'created_by',
            'tags_json'=>'تگ ها'
        ];
    }

    /**
     * Gets query for [[Assignee]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAssignee()
    {
        return $this->hasOne(User::class, ['id' => 'assignee_id']);
    }

    /**
     * Gets query for [[Project]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProject()
    {
        return $this->hasOne(Project::class, ['id' => 'project_id']);
    }



    /**
     * Gets query for [[Subtasks]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubtasks()
    {
        return $this->hasMany(Subtask::class, ['task_id' => 'id']);
    }

}
