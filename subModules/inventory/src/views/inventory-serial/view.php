<?php
use yii\widgets\DetailView;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model Inventory\models\InventorySerial */

$this->title = 'سریال: ' . $model->serial_number;

$statuses = [
    'in_stock' => 'موجودی در انبار',
    'sold' => 'فروخته شده',
    'reserved' => 'رزرو شده',
    'returned' => 'مرجوعی',
    'damaged' => 'خراب/ضایع',
];
?>

<div class="inventory-serial-view" dir="rtl" style="padding: 20px;">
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
                        'attribute' => 'serial_number',
                        'contentOptions' => ['style' => 'direction: ltr; font-family: monospace; font-weight: bold; font-size: 16px;'],
                    ],
                    [
                        'attribute' => 'variant_id',
                        'value' => $model->variant ? $model->variant->variant_label : '-',
                    ],
                    [
                        'attribute' => 'warehouse_id',
                        'value' => $model->warehouse ? $model->warehouse->title : '-',
                    ],
                    [
                        'attribute' => 'location_id',
                        'value' => $model->warehouseLocation ? $model->warehouseLocation->name : '-',
                    ],
                    [
                        'attribute' => 'status',
                        'format' => 'raw',
                        'value' => function ($model) use ($statuses) {
                            $color = [
                                'in_stock' => 'success',
                                'sold' => 'danger',
                                'reserved' => 'warning',
                                'returned' => 'info',
                                'damaged' => 'secondary',
                            ];
                            $label = $statuses[$model->status] ?? $model->status;
                            $bg = $color[$model->status] ?? 'secondary';
                            return '<span class="badge bg-' . $bg . '">' . $label . '</span>';
                        }
                    ],
                    [
                        'attribute' => 'purchase_cost',
//                        'value' => $model->purchase_cost ? number_format($model->purchase_cost) . ' تومان' : '-',
                        'value' => function ($model) {
                            return $model->purchase_cost !== null
                                ? Yii::$app->formatter->asDecimal($model->purchase_cost) . ' تومان'
                                : '-';
                        },
                    ],
                    'purchase_date',
                    'warranty_expiry',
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