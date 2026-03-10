<?php
use yii\grid\GridView;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

// Register Yii JS + Bootstrap
\yii\web\YiiAsset::register($this);
\yii\bootstrap\BootstrapAsset::register($this); // adjust based on version
?>

    <h1>محصولات</h1>

<?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
                'id',
                'name',
                'sku',
                'status',
                [
                        'label' => 'موجودی',
                        'value' => function($model) {
                            return $model->inventory ? $model->inventory->total_quantity : 0;
                        },
                ],
                [
                        'label' => 'رزرو شده',
                        'value' => function($model) {
                            return $model->inventory ? $model->inventory->reserved_quantity : 0;
                        },
                ],
                [
                        'label' => 'تراکنش‌ها',
                        'format' => 'raw',
                        'value' => function($model) {
                            $count = $model->getTransactions()->count();
                            if ($count > 0) {
                                return Html::a("نمایش ($count)", ['product-web/transaction', 'product_id' => $model->id], ['class' => 'btn btn-info btn-sm']);
                            } else {
                                return '<span class="text-muted">خالی</span>';
                            }
                        }
                ],
                [
                        'class' => 'yii\grid\ActionColumn',
                        'template' => '{view} {update} {delete}',
                ],
        ],
        'tableOptions' => ['class' => 'table table-bordered'],
        'filterModel' => null,
]) ?>