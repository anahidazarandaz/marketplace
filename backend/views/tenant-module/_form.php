<?php

use common\models\TenantModule;
use common\models\Tenant;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\TenantModule $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="tenant-module-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'tenant_id')->dropDownList(
        \yii\helpers\ArrayHelper::map(Tenant::find()->all(), 'id', 'name'),
        ['prompt' => 'Select Tenant']
    ) ?>

    <?= $form->field($model, 'module_id')->dropDownList(
        array_combine(
            TenantModule::getAvailableModules(),
            array_map(function($moduleId) {
                return TenantModule::getModuleDisplayName($moduleId);
            }, TenantModule::getAvailableModules())
        ),
        ['prompt' => 'Select Module']
    ) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
