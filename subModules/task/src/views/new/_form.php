<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use common\models\User;
use hesabro\task\models\Workdesk;

/** @var yii\web\View $this */
/** @var app\models\Tasks $model */
/** @var yii\widgets\ActiveForm $form */


$users=User::find()->all();
$userDic=[];
if(!empty($users)){
    foreach ($users as $user){
        $user->id===Yii::$app->user->id?$userDic["خودم"]=$user->username:$userDic[$user->id]=$user->username;
    }
}

$desks=Workdesk::find()->all();
$workdeskDict=[];

if(!empty($desks)){
    foreach ($desks as $desk){
        $workdeskDict[$desk->id]=$desk->title;
    }
}


?>

<div class="tasks-form" dir="rtl">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>
    <?= $form->field($model, 'owner_id')->dropDownList(
        $userDic,

    ) ?>

    <?= $form->field($model, 'work_desk_id')->dropDownList(
        $workdeskDict,
        ['prompt'=>'میز کار خود را انتخاب کنید ',]
    ) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
