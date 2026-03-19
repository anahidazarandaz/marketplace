<?php
use yii\widgets\DetailView;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model Inventory\models\InventoryStock */

$this->title = 'موجودی: ' . ($model->variant ? $model->variant->variant_label : '');
?>

<div class="inventory-stock-view" dir="rtl" style="padding: 20px;">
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
                        'attribute' => 'warehouse_id',
                        'value' => $model->warehouse ? $model->warehouse->title : '-',
                    ],
                    [
                        'attribute' => 'variant_id',
                        'value' => $model->variant ? $model->variant->variant_label : '-',
                    ],
                    [
                        'attribute' => 'quantity_on_hand',
                        'label' => 'موجودی فعلی',
                        'format' => 'raw',
                        'value' => function ($model) {
                            $qty = $model->quantity_on_hand;
                            $color = '#198754';
                            if ($qty <= 0) $color = '#dc3545';
                            elseif ($qty <= $model->reorder_level) $color = '#ffc107';
                            return "<span style='font-weight: bold; color: $color; direction: ltr; font-size: 16px;'>$qty</span>";
                        },
                    ],
                    [
                        'attribute' => 'quantity_reserved',
                        'label' => 'رزرو شده',
                        'contentOptions' => ['style' => 'direction: ltr;'],
                    ],
                    [
                        'attribute' => 'reorder_level',
                        'label' => 'حد سفارش مجدد',
                        'contentOptions' => ['style' => 'direction: ltr;'],
                    ],
                    [
                        'attribute' => 'max_stock',
                        'label' => 'حداکثر ظرفیت',
                        'contentOptions' => ['style' => 'direction: ltr;'],
                    ],
                    [
                        'attribute' => 'last_cost_price',
                        'value' => $model->last_cost_price ? number_format($model->last_cost_price) . ' تومان' : '-',
                    ],
//                    'updated_at:datetime',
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