<?php
use yii\widgets\DetailView;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model Inventory\models\StockTransaction */

$this->title = 'تراکنش شماره ' . $model->id;

$transactionTypes = [
    'purchase_in' => 'ورود خرید',
    'sale_out' => 'خروج فروش',
    'transfer_in' => 'انتقال (ورودی)',
    'transfer_out' => 'انتقال (خروجی)',
    'adjustment' => 'موجودی انبار',
    'return' => 'مرجوعی',
    'reserve' => 'رزرو',
    'release' => 'آزادسازی',
];
?>

<div class="stock-transaction-view" dir="rtl" style="padding: 20px;">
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
                    'id',
                    [
                        'attribute' => 'warehouse_id',
                        'value' => $model->warehouse ? $model->warehouse->title : '-',
                    ],
                    [
                        'attribute' => 'variant_id',
                        'value' => $model->variant ? $model->variant->variant_label : '-',
                    ],
                    [
                        'attribute' => 'type',
                        'value' => $transactionTypes[$model->type] ?? $model->type,
                    ],
                    'quantity',
                    [
                        'attribute' => 'unit_cost',
                        'value' => $model->unit_cost ? number_format($model->unit_cost) . ' تومان' : '-',
                    ],
                    'batch_number',
                    'description:ntext',
                    [
                        'label' => 'مبدا / مقصد',
                        'format' => 'raw',
                        'value' => function ($model) {
                            $source = $model->sourceLocation ? $model->sourceLocation->name : '-';
                            $dest = $model->destLocation ? $model->destLocation->name : '-';
                            return "از: $source <br> به: $dest";
                        }
                    ],
                    [
                        'label' => 'ارجاع',
                        'value' => function ($model) {
                            return $model->reference_type . ' (' . $model->reference_id . ')';
                        }
                    ],
                    [
                        'attribute' => 'is_active',
                        'format' => 'raw',
                        'value' => $model->is_active ? '<span class="badge bg-success">فعال</span>' : '<span class="badge bg-danger">غیرفعال</span>',
                    ],
                    'created_at:datetime',
                ],
            ]) ?>
        </div>
    </div>
</div>