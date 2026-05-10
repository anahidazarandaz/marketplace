<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var \hesabro\task\models\Tasks $model */

$this->title = 'Create Tasks';
$this->params['breadcrumbs'][] = ['label' => 'Tasks', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tasks-create" dir="rtl">

    <h1> ساخت پروژه جدید</h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
