<?php
use yii\widgets\DetailView;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model Inventory\models\StockMovement */

$this->title = 'جابجایی شماره ' . $model->id;

$statuses = [
    'pending' => 'در انتظار',
    'in_transit' => 'در حال حمل',
    'completed' => 'تکمیل شده',
    'cancelled' => 'لغو شده',
];
?>

<div class="stock-movement-view" dir="rtl" style="padding: 20px;">
    <div style="background: #fff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); overflow: hidden;">
        <div style="padding: 20px; background-color: #E0EDFF; border-bottom: 3px solid #396ACC; display: flex; justify-content: space-between; align-items: center;">
            <h1 style="margin: 0; font-size: 1.5rem; color: #396ACC;"><?= Html::encode($this->title) ?></h1>
            <div>
                <?= Html::a('ویرایش', ['update', 'id' => $model->id], ['class' => 'btn fw-bold', 'style' => 'background-color: #198754; color: white; border: none; border-radius: 6px; margin-left: 5px;']) ?>
                <?= Html::a('حذف', ['delete', 'id' => $model->id], ['class' => 'btn fw-bold', 'style' => 'background-color: #dc3545; color: white; border: none; border-radius: 6px;', 'data' => ['confirm' => 'آیا مطمئن هستید؟', 'method' => 'post',]]) ?>
            </div>
        </div>
        <div style="padding: 20px;">
            <?= DetailView::widget([
                'model' => $model,
                'options' => ['class' => 'table table-striped mb-0 text-center', 'style' => 'font-size: 14px;'],
                'attributes' => [
                    [
                        'attribute' => 'from_warehouse_id',
                        'value' => $model->fromWarehouse ? $model->fromWarehouse->title : '-',
                    ],
                    [
                        'attribute' => 'to_warehouse_id',
                        'value' => $model->toWarehouse ? $model->toWarehouse->title : '-',
                    ],
                    [
                        'attribute' => 'variant_id',
                        'value' => $model->variant ? $model->variant->variant_label : '-',
                    ],
                    'quantity',
                    [
                        'attribute' => 'status',
                        'format' => 'raw',
                        'value' => function ($model) use ($statuses) {
                            $color = [
                                'pending' => 'warning',
                                'in_transit' => 'info',
                                'completed' => 'success',
                                'cancelled' => 'danger',
                            ];
                            $label = $statuses[$model->status] ?? $model->status;
                            $bg = $color[$model->status] ?? 'secondary';
                            return '<span class="badge bg-' . $bg . '">' . $label . '</span>';
                        }
                    ],
                    'notes:ntext',
//                    'created_at:datetime',
//                    'updated_at:datetime',
                    [
                        'attribute' => 'created_at',
                        'type' => 'raw',
                        'value' => function ($model) {
                            return $model->created_at
                                ? Yii::$app->formatter->asDate($model->created_at, 'php:Y-m-d H:i:s')
                                : '-';
                        },
                    ],
                    [
                        'attribute' => 'updated_at',
                        'type' => 'raw',
                        'value' => function ($model) {
                            return $model->updated_at
                                ? Yii::$app->formatter->asDate($model->updated_at, 'php:Y-m-d H:i:s')
                                : '-';
                        },
                    ],
                ],
            ]) ?>
        </div>
    </div>
</div>