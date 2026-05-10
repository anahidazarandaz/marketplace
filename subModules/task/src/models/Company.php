<?php

namespace hesabro\task\models;


use hesabro\task\models\User;
use hesabro\task\models\Workdesk;
/**
 * This is the model class for table "companies".
 *
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property string|null $lego_url
 * @property int|null $owner_id
 *
 * @property User $owner
 * @property Workdesk[] $workDesks
 */
class Company extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%companies}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['description', 'lego_url', 'owner_id'], 'default', 'value' => null],
            [['name'], 'required'],
            [['description'], 'string'],
            [['owner_id'], 'integer'],
            [['name', 'lego_url'], 'string', 'max' => 255],
            [['owner_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['owner_id' => 'id']],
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
            'description' => 'Description',
            'lego_url' => 'Lego Url',
            'owner_id' => 'Owner ID',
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

    /**
     * Gets query for [[WorkDesks]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getWorkDesks()
    {
        return $this->hasMany(Workdesk::class, ['company_id' => 'id']);
    }

}
