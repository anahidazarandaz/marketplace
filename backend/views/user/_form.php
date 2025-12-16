<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use common\models\Tenant;

/** @var yii\web\View $this */
/** @var common\models\User $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="user-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'username')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'password')->passwordInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'status')->dropDownList(
        [
            $model::STATUS_ACTIVE => 'Active',
            $model::STATUS_INACTIVE => 'Inactive',
            $model::STATUS_DELETED => 'Deleted',
        ],
        ['prompt' => 'Select Status']
    ) ?>

    <?= $form->field($model, 'role')->dropDownList(
        [
            'user' => 'User',
            'admin' => 'Admin',
        ],
        ['prompt' => 'Select Role']
    ) ?>

    <?= $form->field($model, 'tenant_id')->dropDownList(
        \yii\helpers\ArrayHelper::map(Tenant::find()->all(), 'id', 'name'),
        ['prompt' => 'Select Tenant']
    ) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
