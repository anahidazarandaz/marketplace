<?php
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use Inventory\models\InventorySerial;
use Inventory\models\Warehouse;
use ProductManagement\models\ProductVariant;

/* @var $this yii\web\View */
/* @var $searchModel Inventory\models\InventorySerialSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'مدیریت سریال‌های کالا';

$warehouses = ArrayHelper::map(Warehouse::find()->where(['is_deleted' => false])->all(), 'id', 'title');
$variants = ArrayHelper::map(ProductVariant::find()->where(['is_deleted' => false])->all(), 'id', 'variant_label');

$statuses = [
    'in_stock' => 'موجودی در انبار',
    'sold' => 'فروخته شده',
    'reserved' => 'رزرو شده',
    'returned' => 'مرجوعی',
    'damaged' => 'خراب/ضایع',
];
?>

<div class="inventory-serial-index" dir="rtl" style="padding: 20px;">
    <div style="background: #fff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); overflow: hidden;">
        <div style="padding: 20px; background-color: #E0EDFF; border-bottom: 3px solid #396ACC; display: flex; justify-content: space-between; align-items: center;">
            <h1 style="margin: 0; font-size: 1.5rem; color: #396ACC;"><?= Html::encode($this->title) ?></h1>
            <?= Html::a('ثبت سریال جدید', ['create'], ['class' => 'btn text-white fw-bold', 'style' => 'background-color: #396ACC; border: none;']) ?>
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
                        'attribute' => 'serial_number',
                        'label' => 'شماره سریال',
                        'contentOptions' => ['style' => 'direction: ltr; font-family: monospace; font-weight: bold;'],
                    ],
                    [
                        'attribute' => 'variant_id',
                        'label' => 'محصول',
                        'value' => function ($model) {
                            return $model->variant ? $model->variant->variant_label : '-';
                        },
                        'filter' => $variants,
                    ],
                    [
                        'attribute' => 'warehouse_id',
                        'label' => 'انبار',
                        'value' => function ($model) {
                            return $model->warehouse ? $model->warehouse->title : '-';
                        },
                        'filter' => $warehouses,
                    ],
                    [
                        'attribute' => 'status',
                        'label' => 'وضعیت',
                        'format' => 'raw',
                        'value' => function ($model) {
                            $map = [
                                'in_stock' => '<span style="background:#d1e7dd; color:#0f5132; padding:4px 10px; border-radius:12px; font-size:12px;">موجود</span>',
                                'sold' => '<span style="background:#f8d7da; color:#842029; padding:4px 10px; border-radius:12px; font-size:12px;">فروخته شده</span>',
                                'reserved' => '<span style="background:#fff3cd; color:#856404; padding:4px 10px; border-radius:12px; font-size:12px;">رزرو</span>',
                                'returned' => '<span style="background:#cff4fc; color:#055160; padding:4px 10px; border-radius:12px; font-size:12px;">مرجوعی</span>',
                                'damaged' => '<span style="background:#e2e3e5; color:#41464b; padding:4px 10px; border-radius:12px; font-size:12px;">خراب</span>',
                            ];
                            return $map[$model->status] ?? $model->status;
                        },
                        'filter' => $statuses,
                    ],
                    [
                        'attribute' => 'purchase_cost',
                        'label' => 'قیمت خرید',
                        'value' => function ($model) {
                            return $model->purchase_cost !== null
                                ? Yii::$app->formatter->asDecimal($model->purchase_cost) . ' تومان'
                                : '-';
                        },
                    ],
                    [
                        'attribute' => 'created_at',
                        'format' => 'raw',
                        'value' => function ($model) {
                            return $model->created_at
                                ? Yii::$app->formatter->asDate($model->created_at, 'php:Y-m-d H:i:s')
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