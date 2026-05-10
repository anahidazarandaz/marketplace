<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var \hesabro\task\models\Task $model */

$this->title = 'Create Task';
$this->params['breadcrumbs'][] = ['label' => 'Tasks', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="task-create">


    <?= $this->render('_form', [
        'model' => $model,
        'board_id'=>$board_id
    ]) ?>

</div>
