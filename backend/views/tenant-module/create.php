<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\TenantModule $model */

$this->title = 'Create Tenant Module';
$this->params['breadcrumbs'][] = ['label' => 'Tenant Modules', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tenant-module-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
