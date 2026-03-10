<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model inventory\models\Product */

$this->title = 'ایجاد محصول';
$this->params['breadcrumbs'][] = ['label' => 'محصولات', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-create">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
            'model' => $model,
    ]) ?>
</div>