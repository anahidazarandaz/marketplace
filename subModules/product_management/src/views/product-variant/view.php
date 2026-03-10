<?php
use yii\widgets\DetailView;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model ProductManagement\models\ProductVariant */

$this->title = $model->variant_label;
?>
<div class="product-variant-view" dir="rtl" style="padding: 20px;">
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
                    'variant_label',
                    [
                        'attribute' => 'product_id',
                        'value' => $model->product ? $model->product->name : '-',
                    ],
                    'sku',
                    [
                        'attribute' => 'brand_id',
                        'value' => $model->brand ? $model->brand->name : '-',
                    ],
                    [
                        'attribute' => 'color_id',
                        'value' => $model->color ? $model->color->name : '-',
                    ],
                    [
                        'attribute' => 'storage_id',
                        'value' => $model->storage ? $model->storage->value : '-',
                    ],
                    [
                        'attribute' => 'ram_id',
                        'value' => $model->ram ? $model->ram->value : '-',
                    ],
                    'weight',
                    [
                        'attribute' => 'price_reference',
                        'value' => number_format($model->price_reference) . ' تومان',
                    ],
                    [
                        'attribute' => 'status',
                        'value' => $model->status === 'Active' ? 'فعال' : 'غیرفعال',
                    ],
                    'created_at:datetime',
                    'updated_at:datetime',
                ],
            ]) ?>
        </div>
    </div>
</div>