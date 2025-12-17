<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\TenantModule $model */

$this->title = 'Update Tenant Module: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Tenant Modules', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="tenant-module-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
