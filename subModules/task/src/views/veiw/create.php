<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var \hesabro\task\models\User $model */

$this->title = 'Create User';
$this->params['breadcrumbs'][] = ['label' => 'Users', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

?>
<div class="user-create" dir="rtl">

    <h1> ساخت کاربر جدید</h1>

    <?= $this->render('_form', [
        'model' => $model,

    ]) ?>

</div>
