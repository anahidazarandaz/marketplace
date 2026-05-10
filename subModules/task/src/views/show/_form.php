<?php

use common\models\User;
use yii\helpers\Html;
use hesabro\task\models\Taskboard;
use yii\widgets\ActiveForm;

if($board_id!==null){
    $board_name=Taskboard::findOne($board_id)->name;
}

$users=User::find()->all();
$userDic=[];
if(!empty($users)){
    foreach ($users as $user){
        $userDic[$user->id]=$user->username;
    }
}

$boardDic=[];
$boards=Taskboard::find()->all();
if(!empty($boards)){
    foreach ($boards as $board){
        $boardDic[$board->id]=$board->name;
    }
}
/** @var yii\web\View $this */
/** @var \hesabro\task\models\Task $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="task-form" dir="rtl">
    <div class="form-container">

    <?php $form = ActiveForm::begin(); ?>
        <div class="form-header"><?=$model->created_at?'به روز رسانی وظیفه':'ایجاد وظیفه'?></div>
        <div class="form-group">

            <?= $form->field($model, 'title')->textInput(['maxlength' => true,'placeholder'=>'تسک جدید' ,'id'=>"activity-title"]) ?>

        </div>

        <div class="form-group">

            <?= $form->field($model, 'description')->textarea(['rows' => 6,'placeholder'=>'تسک جدید','id'=>"description"]) ?>

        </div>
        <div class="form-row">
            <div class="icon-group">
                <i class="icon-user"></i>

                <span>ایجاد کننده: <?=$model->created_by?$model->created_by===Yii::$app->user->id?'خودم':$model->creater->username:'خودم' ?></span>

            </div>
            <div class="icon-group">
                <i class="icon-clock"></i>
                <input type="date" name="due-date">

            </div>
            <div class="icon-group">
                <i class="icon-list"></i>
                <span> بورد | دسته‌بندی</span>
                <?=$board_id!==null?$form->field($model, 'board_id')->dropDownList($boardDic,[ 'value' => $board_id,'prompt'=>$board_name]):
                    $form->field($model, 'board_id')->dropDownList($boardDic);?>
            </div>
            <div class="icon-group">
                <i class="icon-more"></i>
            </div>
        </div>

        <div class="subtasks-section">

            <button type="button" class="add-subtask" style="width: 100%; margin-top: 10px;" id="add-task-button">+ افزودن وظیفه</button>
            <?php if(!empty($_items)):?>
                <?php foreach ($_items as $item):?>
                    <?php $time=time();?>
                    <div class="subtask-item">
                        <input type="text"  class="input-task-add" id="subtask_<?=$item->id?>"   name="subtask_<?=$item->id?>" value="<?=$item->detail?>"/>
                         <button type="button" class="add-subtask" onclick="this.parentElement.remove()">-</button>

                    </div>
                <?php endforeach;?>

            <?php endif;?>
        </div>



        <?= $form->field($model, 'assignee_id')->dropDownList($userDic,['prompt'=>'']) ?>


        <div class="form-actions">
            <?php if ($model->created_at):?>
                <?= Html::submitButton('به روز رسانی', ['class' =>"btn btn-create"]) ?>

            <?php else:?>
                <?= Html::submitButton('ایجاد', ['class' =>"btn btn-create"]) ?>

            <?php endif;?>
            <?= Html::submitButton('انصراف', ['class' => "btn btn-cancel"]) ?>

         </div>

    <?php ActiveForm::end(); ?>
    </div>
    </div>
</div>
<style>

    body {
         background-color: #f4f7f6;
    }

    }
    .form-container {
        background-color: #ffffff;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        width: 450px;
        max-width: 90%;
        margin-top: 20px;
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
        padding: 5px 50px;
        border-radius: 4px;
        cursor: pointer;
        font-size: 13px;
        margin-left: 10px;
    }
    .form-actions {
        text-align: right;
        margin-top: 30px;
    }
    .input-task-add{
        border: none;
        padding: 5px 50px;
        width: 100%;
        border-radius: 10px;
        border: 1px #c7c7c7 solid;
        color: gray;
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
        background-color: #529dff;
        color: white;
    }
    .btn-cancel {
        background-color: #dc3545;
        color: white;
    }
    .btn-create:hover {
        background-color: #7eb1f8;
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
<script>
    document.querySelector('.subtasks-section > .add-subtask:last-of-type').addEventListener('click', function() {
        const subtasksContainer = document.querySelector('.subtasks-section');
        const newSubtaskDiv = document.createElement('div');
        newSubtaskDiv.className = 'subtask-item';

        const newId = `subtask_${Date.now()}`; // Unique ID

        newSubtaskDiv.innerHTML = `
                <input type="text" id="${newId}" class="input-task-add" name="${newId}">
                 <button type="button" class="add-subtask" onclick="this.parentElement.remove()">-</button>

            `;
        subtasksContainer.appendChild(newSubtaskDiv);
    });

    document.querySelector('search-content').addEventListener('input',function (){
        console.log('clicked');
    });

</script>