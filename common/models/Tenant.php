<?php

namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use common\models\TenantModule;

/**
 * This is the model class for table "{{%tenant}}".
 *
 * @property int $id
 * @property string $name
 * @property string $db_name
 * @property string $db_username
 * @property string $db_password
 * @property string|null $description
 * @property int $created_at
 * @property int $updated_at
 * @property User[] $users
 * @property TenantModule[] $tenantModules
 */
class Tenant extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%tenant}}';
    }

    public function behaviors()
    {
        return [
            TimestampBehavior::class,
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['description'], 'default', 'value' => null],
            [['name', 'db_name', 'db_username', 'db_password'], 'required'],
            [['description'], 'string'],
            [['name', 'db_name', 'db_username', 'db_password'], 'string', 'max' => 255],
            [['name'], 'unique'],
            [['db_name'], 'unique'],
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
            'db_name' => 'Db Name',
            'db_username' => 'Db Username',
            'db_password' => 'Db Password',
            'description' => 'Description',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Users]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUsers()
    {
        return $this->hasMany(User::class, ['tenant_id' => 'id']);
    }

    /**
     * Gets query for [[TenantModules]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTenantModules()
    {
        return $this->hasMany(TenantModule::class, ['tenant_id' => 'id']);
    }

    /**
     * Gets module IDs assigned to this tenant.
     *
     * @return array
     */
    public function getModules()
    {
        return TenantModule::find()
            ->select('module_id')
            ->where(['tenant_id' => $this->id])
            ->column();
    }
}
