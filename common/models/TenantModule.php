<?php

namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use common\models\Tenant;

/**
 * This is the model class for table "{{%tenant_module}}".
 *
 * @property int $id
 * @property int $tenant_id
 * @property string $module_id
 * @property int|null $created_at
 * @property int|null $updated_at
 *
 * @property Tenant $tenant
 */
class TenantModule extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%tenant_module}}';
    }

    /**
     * {@inheritdoc}
     */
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
            [['tenant_id', 'module_id'], 'required'],
            [['tenant_id', 'created_at', 'updated_at'], 'integer'],
            [['module_id'], 'string', 'max' => 255],
            [['tenant_id', 'module_id'], 'unique', 'targetAttribute' => ['tenant_id', 'module_id']],
            [['tenant_id'], 'exist', 'skipOnError' => true, 'targetClass' => Tenant::class, 'targetAttribute' => ['tenant_id' => 'id']],
            [['module_id'], 'validateModuleExists'],
        ];
    }

    /**
     * Validates that the module exists in the application configuration
     */
    public function validateModuleExists($attribute, $params)
    {
        $modules = array_keys(Yii::$app->modules);
        if (!in_array($this->$attribute, $modules)) {
            $this->addError($attribute, 'The specified module does not exist in the application configuration.');
        }
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'tenant_id' => 'Tenant ID',
            'module_id' => 'Module ID',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Tenant]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTenant()
    {
        return $this->hasOne(Tenant::class, ['id' => 'tenant_id']);
    }

    /**
     * Get available modules from application configuration
     *
     * @return array
     */
    public static function getAvailableModules()
    {
        return array_keys(Yii::$app->modules);
    }

    /**
     * Get module display name
     *
     * @param string $moduleId
     * @return string
     */
    public static function getModuleDisplayName($moduleId)
    {
        $modules = Yii::$app->modules;
        if (isset($modules[$moduleId])) {
            $module = $modules[$moduleId];
            if (is_array($module) && isset($module['class'])) {
                $className = $module['class'];
                $shortName = substr(strrchr($className, '\\'), 1);
                return $shortName ?: $moduleId;
            }
        }
        return $moduleId;
    }
}
