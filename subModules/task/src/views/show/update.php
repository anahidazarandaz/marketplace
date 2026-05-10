<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var \Aws\Token\Token $model */

$this->title = 'Update Task: ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Tasks', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="task-update">



    <?= $this->render('_form', [
        'model' => $model,
        '_items'=>$sub_tasks,
        'board_id'=>null

    ]) ?>

</div>
