<?php

namespace hesabro\task\models;

use hesabro\task\models\Workdesk;
use PHPUnit\Framework\SelfDescribing;
use hesabro\task\models\User;
use hesabro\task\models\Workdesk;

/**
 * This is the model class for table "workdesks_members".
 *
 * @property int $id
 * @property int $work_desk_id
 * @property int $user_id
 * @property int $added_at
 * @property int $status
 *
 * @property User $id0
 * @property WorkDesk $workDesk
 */
class WorkdesksMembers extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'workdesks_members';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['work_desk_id', 'user_id', 'added_at', 'status'], 'required'],
            [['work_desk_id', 'user_id', 'added_at', 'status'], 'integer'],
            [['work_desk_id'], 'exist', 'skipOnError' => true, 'targetClass' => WorkDesk::class, 'targetAttribute' => ['work_desk_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],

            [['id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'work_desk_id' => 'Work Desk ID',
            'user_id' => 'User ID',
            'added_at' => 'Added At',
            'status' => 'Status',
        ];
    }

    /**
     * Gets query for [[Id0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getId0()
    {
        return $this->hasOne(User::class, ['id' => 'id']);
    }

    /**
     * Gets query for [[WorkDesk]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function  getWorkDesk()
    {
        return $this->hasOne(Workdesk::class, ['id' => 'work_desk_id']);
    }


}
