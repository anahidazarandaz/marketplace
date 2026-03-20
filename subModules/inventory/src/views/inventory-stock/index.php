<?php
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use Inventory\models\InventoryStock;
use Inventory\models\Warehouse;
use ProductManagement\models\ProductVariant;

/* @var $this yii\web\View */
/* @var $searchModel Inventory\models\InventoryStockSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'مدیریت موجودی انبار';

$warehouses = ArrayHelper::map(Warehouse::find()->where(['is_deleted' => false])->all(), 'id', 'title');
?>

<div class="inventory-stock-index" dir="rtl" style="padding: 20px;">
    <div style="background: #fff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); overflow: hidden;">
        <div style="padding: 20px; background-color: #E0EDFF; border-bottom: 3px solid #396ACC; display: flex; justify-content: space-between; align-items: center;">
            <h1 style="margin: 0; font-size: 1.5rem; color: #396ACC;"><?= Html::encode($this->title) ?></h1>
            <?= Html::a('تعریف موجودی جدید', ['create'], ['class' => 'btn text-white fw-bold', 'style' => 'background-color: #396ACC; border: none;']) ?>
        </div>
        <div style="padding: 20px;">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'summary' => '',
                'tableOptions' => ['class' => 'table table-hover mb-0 text-center', 'style' => 'font-size: 14px;'],
                'headerRowOptions' => ['style' => 'background-color: #396ACC; color: white;'],
                'filterRowOptions' => ['style' => 'background-color: #E0EDFF;'],
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn', 'header' => 'ردیف'],
                    [
                        'attribute' => 'warehouse_id',
                        'label' => 'انبار',
                        'value' => function ($model) {
                            return $model->warehouse ? $model->warehouse->title : '-';
                        },
                        'filter' => $warehouses,
                    ],
                    [
                        'attribute' => 'variant_name',
                        'label' => 'محصول',
                        'value' => 'variant.variant_label',
                    ],
                    [
                        'attribute' => 'quantity_on_hand',
                        'label' => 'موجودی',
                        'contentOptions' => function ($model) {
                            $qty = $model->quantity_on_hand;
                            $color = '#198754'; //green
                            if ($qty <= 0) $color = '#dc3545'; // red
                            elseif ($qty <= $model->reorder_level) $color = '#ffc107'; // yellow

                            return ['style' => "font-weight: bold; color: $color; direction: ltr;"];
                        },
                    ],
                    [
                        'attribute' => 'quantity_reserved',
                        'label' => 'رزرو شده',
                        'contentOptions' => ['style' => 'direction: ltr; color: #6c757d;'],
                    ],
                    [
                        'attribute' => 'reorder_level',
                        'label' => 'حد سفارش',
                        'contentOptions' => ['style' => 'direction: ltr;'],
                    ],
                    [
                        'attribute' => 'last_cost_price',
                        'label' => 'آخرین قیمت',
                        'value' => function ($model) {
                            return $model->last_cost_price ? number_format($model->last_cost_price) . ' تومان' : '-';
                        }
                    ],
                    [
                        'attribute' => 'updated_at',
                        'format' => 'raw',
                        'value' => function ($model) {
                            return $model->updated_at
                                ? Yii::$app->formatter->asDate($model->updated_at, 'php:Y-m-d H:i:s')
                                : '-';
                        },
                    ],
                    [
                        'class' => 'yii\grid\ActionColumn',
                        'template' => '{view} {update} {delete}',
                        'buttons' => [
                            'view' => function ($url, $model) {
                                return Html::a('<i class="fas fa-eye"></i>', $url, [
                                    'class' => 'btn btn-sm rounded-circle',
                                    'style' => 'width: 35px; height: 35px; padding: 0; display: inline-flex; align-items: center; justify-content: center; color: #396ACC; background-color: #E0EDFF; transition: all 0.2s; border: none;',
                                    'title' => 'مشاهده'
                                ]);
                            },
                            'update' => function ($url, $model) {
                                return Html::a('<i class="fas fa-edit"></i>', $url, [
                                    'class' => 'btn btn-sm rounded-circle',
                                    'style' => 'width: 35px; height: 35px; padding: 0; display: inline-flex; align-items: center; justify-content: center; color: #198754; background-color: #d1e7dd; transition: all 0.2s; border: none;',
                                    'title' => 'ویرایش'
                                ]);
                            },
                            'delete' => function ($url, $model) {
                                return Html::a('<i class="fas fa-trash"></i>', $url, [
                                    'class' => 'btn btn-sm rounded-circle',
                                    'style' => 'width: 35px; height: 35px; padding: 0; display: inline-flex; align-items: center; justify-content: center; color: #dc3545; background-color: #f8d7da; transition: all 0.2s; border: none;',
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