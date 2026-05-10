<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var \hesabro\task\models\User $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="user-form" dir="rtl">

    <?php $form = ActiveForm::begin(); ?>
    <?= $form->field($model, 'full_name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>
    </div>

    <?= $form->field($model, 'role')->dropDownList([$model::ROLE_USER=>'کاربر',$model::ROLE_ADMIN=>"ادمین",$model::ROLE_TEAMLEADER=>"مدیر پروژه"]) ?>

    <?= $form->field($model, 'status')->dropDownList([$model::STATUS_ACTIVE=>"فعال",$model::STATUS_DEACTIVE=>"غیر فعال"]) ?>

    <?= $form->field($model, 'avatar_url')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'phone')->textInput(['maxlength' => true]) ?>



    <?= $form->field($model, 'password_hash')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>

</div>
<style>
    body {
        font-family: 'Arial', sans-serif;
        background-color: #f4f7f6;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        margin: 0;
    }
    .form-container {
        background-color: #ffffff;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        width: 450px;
        max-width: 90%;
    }
    .form-header {
        text-align: center;
        margin-bottom: 25px;
        font-size: 24px;
        color: #333;
        font-weight: bold;
    }
    .form-group {
        margin-bottom: 20px;
    }
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: #555;
    }
    .form-group input[type="text"],
    .form-group textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #ccc;
        border-radius: 5px;
        box-sizing: border-box;
        font-size: 15px;
    }
    .form-group textarea {
        min-height: 100px;
        resize: vertical;
    }
    .form-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }
    .form-row .icon-group {
        display: flex;
        align-items: center;
        color: #666;
        font-size: 14px;
    }
    .form-row .icon-group i {
        margin-left: 8px;
        font-size: 18px;
    }
    .subtasks-section {
        margin-top: 20px;
        border-top: 1px solid #eee;
        padding-top: 20px;
    }
    .subtask-item {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
        background-color: #f9f9f9;
        padding: 10px;
        border-radius: 4px;
    }
    .subtask-item input[type="checkbox"] {
        margin-left: 10px;
        transform: scale(1.2);
    }
    .subtask-item span {
        flex-grow: 1;
        color: #444;
    }
    .subtask-item .add-subtask {
        background-color: #e0e0e0;
        border: none;
        padding: 5px 10px;
        border-radius: 4px;
        cursor: pointer;
        font-size: 13px;
        margin-left: 10px;
    }
    .form-actions {
        text-align: right;
        margin-top: 30px;
    }
    .btn {
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 16px;
        font-weight: bold;
        margin-left: 10px;
    }
    .btn-create {
        background-color: #28a745;
        color: white;
    }
    .btn-cancel {
        background-color: #dc3545;
        color: white;
    }
    .btn-create:hover {
        background-color: #218838;
    }
    .btn-cancel:hover {
        background-color: #c82333;
    }
    /* Placeholder for icon fonts if needed */
    .icon-group i::before {
        font-family: "Font Awesome 5 Free"; /* Example font */
        font-weight: 900; /* Example weight */
    }
    .icon-calendar::before { content: "\f073"; }
    .icon-user::before { content: "\f007"; }
    .icon-list::before { content: "\f03a"; }
    .icon-clock::before { content: "\f017"; }
    .icon-paperclip::before { content: "\f15c"; }
    .icon-more::before { content: "\f141"; }

</style>