<?php

use yii\helpers\Html;

$this->params['breadcrumbs'][] = ['label' => 'محصولات', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title ?? ($model->isNewRecord ? 'ایجاد محصول' : 'ویرایش محصول');
?>

    <h1><?= Html::encode($this->title ?? ($model->isNewRecord ? 'ایجاد محصول' : 'ویرایش محصول')) ?></h1>

<?= $this->render('_form', ['model' => $model]) ?>