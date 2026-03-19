<?php
use yii\widgets\DetailView;
use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $model Inventory\models\StockCount */

$this->title = 'برگه شمارش: ' . $model->title;

$statuses = [
    'draft' => 'پیش‌نویس',
    'ongoing' => 'در حال انجام',
    'completed' => 'تکمیل شده',
    'approved' => 'تایید شده',
    'cancelled' => 'لغو شده',
];

$itemsProvider = new \yii\data\ActiveDataProvider([
    'query' => \Inventory\models\StockCountItem::find()->where(['stock_count_id' => $model->id]),
    'pagination' => ['pageSize' => 10],
]);
?>

<div class="stock-count-view" dir="rtl" style="padding: 20px;">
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
                    'title',
                    [
                        'attribute' => 'warehouse_id',
                        'value' => $model->warehouse ? $model->warehouse->title : '-',
                    ],
                    [
                        'attribute' => 'status',
                        'format' => 'raw',
                        'value' => function ($model) use ($statuses) {
                            $color = [
                                'draft' => 'secondary',
                                'ongoing' => 'warning',
                                'completed' => 'info',
                                'approved' => 'success',
                                'cancelled' => 'danger',
                            ];
                            $label = $statuses[$model->status] ?? $model->status;
                            $bg = $color[$model->status] ?? 'secondary';
                            return '<span class="badge bg-' . $bg . '">' . $label . '</span>';
                        }
                    ],
                    'counted_at',
                    'approved_at',
                    [
                        'attribute' => 'created_at',
                        'type' => 'raw',
                        'value' => function ($model) {
                            return $model->created_at
                                ? Yii::$app->formatter->asDate($model->created_at, 'php:Y-m-d H:i:s')
                                : '-';
                        },
                    ],
                ],
            ]) ?>
        </div>
    </div>

    <div style="background: #fff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); overflow: hidden; margin-top: 20px;">
        <div style="padding: 15px 20px; background-color: #f8f9fa; border-bottom: 1px solid #dee2e6; display: flex; justify-content: space-between; align-items: center;">
            <h5 style="margin: 0; color: #495057;">آیتم‌های این برگه شمارش</h5>
            <?= Html::a('<i class="fas fa-plus"></i> افزودن آیتم', ['stock-count-item/create', 'stock_count_id' => $model->id], ['class' => 'btn btn-sm fw-bold', 'style' => 'background-color: #396ACC; color: white; border: none; border-radius: 6px;']) ?>
        </div>
        <div style="padding: 20px;">
            <?= GridView::widget([
                'dataProvider' => $itemsProvider,
                'summary' => '',
                'tableOptions' => ['class' => 'table table-hover mb-0 text-center', 'style' => 'font-size: 13px;'],
                'headerRowOptions' => ['style' => 'background-color: #6c757d; color: white;'],
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn', 'header' => 'ردیف'],
                    [
                        'attribute' => 'variant_id',
                        'label' => 'محصول',
                        'value' => function ($model) {
                            return $model->variant ? $model->variant->variant_label : '-';
                        },
                    ],
                    [
                        'attribute' => 'expected_qty',
                        'label' => 'توقعی',
                        'contentOptions' => ['style' => 'direction: ltr;'],
                    ],
                    [
                        'attribute' => 'counted_qty',
                        'label' => 'شمارش شده',
                        'contentOptions' => ['style' => 'direction: ltr; font-weight: bold;'],
                    ],
                    [
                        'attribute' => 'variance_qty',
                        'label' => 'تفاوت',
                        'value' => function ($model) {
                            $val = $model->variance_qty;
                            if ($val > 0) return "<span style='color:green'>+{$val}</span>";
                            if ($val < 0) return "<span style='color:red'>{$val}</span>";
                            return $val;
                        },
                        'format' => 'raw',
                        'contentOptions' => ['style' => 'direction: ltr;'],
                    ],
                    [
                        'class' => 'yii\grid\ActionColumn',
                        'template' => '{view} {update} {delete}',
                        'controller' => 'stock-count-item',
                        'buttons' => [
                            'view' => function ($url, $model) {
                                return Html::a('<i class="fas fa-eye"></i>', $url, [
                                    'class' => 'btn btn-sm rounded-circle',
                                    'style' => 'width: 30px; height: 30px; padding: 0; display: inline-flex; align-items: center; justify-content: center; color: #396ACC; background-color: #E0EDFF; transition: all 0.2s; border: none;',
                                    'title' => 'مشاهده'
                                ]);
                            },
                            'update' => function ($url, $model) {
                                return Html::a('<i class="fas fa-edit"></i>', $url, [
                                    'class' => 'btn btn-sm rounded-circle',
                                    'style' => 'width: 30px; height: 30px; padding: 0; display: inline-flex; align-items: center; justify-content: center; color: #198754; background-color: #d1e7dd; transition: all 0.2s; border: none;',
                                    'title' => 'ویرایش'
                                ]);
                            },
                            'delete' => function ($url, $model) {
                                return Html::a('<i class="fas fa-trash"></i>', $url, [
                                    'class' => 'btn btn-sm rounded-circle',
                                    'style' => 'width: 30px; height: 30px; padding: 0; display: inline-flex; align-items: center; justify-content: center; color: #dc3545; background-color: #f8d7da; transition: all 0.2s; border: none;',
                                    'title' => 'حذف',
                                    'data' => ['confirm' => 'آیا از حذف این مورد اطمینان دارید؟', 'method' => 'post',]
                                ]);
                            },
                        ],
                    ],
                ],
            ]); ?>
        </div>
    </div>
</div>