<?php
use yii\grid\GridView;
use yii\helpers\Html;

/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $product \inventory\models\Product */

?>

    <h2>Transactions for <?= Html::encode($product->name) ?></h2>
<?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
                'id',
                [
                        'attribute' => 'type',
                        'label' => 'نوع تراکنش',
                        'value' => function($model) {
                            return $model->getTypeLabel();
                        }
                ],
                'quantity',
                'created_at',
        ],
        'tableOptions' => ['class' => 'table table-bordered'],
]) ?>