<?php

namespace hesabro\task\models;

use hesabro\task\models\WorkdesksMembers;
use hesabro\task\models\Company;
use hesabro\task\models\Project;

/**
 * This is the model class for table "work_desk".
 *
 * @property int $id
 * @property string|null $title
 * @property string|null $description
 * @property int $company_id
 * @property int $create_at
 * @property int $updated_at
 * @property int|null $soft_deleted
 *
 * @property Company $company
 * @property Project $projects
 * @property WorkdesksMembers[] $workdesksMembers
 */
class Workdesk extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */



    public static function tableName()
    {
        return 'work_desk';
    }


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title', 'description'], 'default', 'value' => null],
            [['soft_deleted'], 'default', 'value' => 0],
            [['description'], 'string'],
            [['company_id', 'create_at', 'updated_at'], 'required'],
            [['company_id', 'create_at', 'updated_at', 'soft_deleted'], 'integer'],
            [['title'], 'string', 'max' => 255],
            [['company_id'], 'exist', 'skipOnError' => true, 'targetClass' => Companies::class, 'targetAttribute' => ['company_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Title',
            'description' => 'Description',
            'company_id' => 'Company ID',
            'create_at' => 'Create At',
            'updated_at' => 'Updated At',
            'soft_deleted' => 'Soft Deleted',
        ];
    }

    /**
     * Gets query for [[Company]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCompany()
    {
        return $this->hasOne(Company::class, ['id' => 'company_id']);
    }

    /**
     * Gets query for [[Projects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProjects()
    {
        return $this->hasOne(Project::class, ['id' => 'id']);
    }

    /**
     * Gets query for [[WorkdesksMembers]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getWorkdesksMembers()
    {
        return $this->hasMany(WorkdesksMembers::class, ['work_desk_id' => 'id']);
    }

    public static function getUserWorkdesk($user_id){
        return $work_desks=self::find()->joinWith('workdesks_members')->where(['workdesks_members.user_id'=>$user_id])->all();

    }
}
