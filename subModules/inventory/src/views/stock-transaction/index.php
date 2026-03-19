<?php
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use Inventory\models\StockTransaction;
use Inventory\models\Warehouse;
use ProductManagement\models\ProductVariant;

/* @var $this yii\web\View */
/* @var $searchModel Inventory\models\StockTransactionSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'مدیریت تراکنش‌های انبار';

$warehouses = ArrayHelper::map(Warehouse::find()->where(['is_deleted' => false])->all(), 'id', 'title');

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

<div class="stock-transaction-index" dir="rtl" style="padding: 20px;">
    <div style="background: #fff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); overflow: hidden;">
        <div style="padding: 20px; background-color: #E0EDFF; border-bottom: 3px solid #396ACC; display: flex; justify-content: space-between; align-items: center;">
            <h1 style="margin: 0; font-size: 1.5rem; color: #396ACC;"><?= Html::encode($this->title) ?></h1>
            <?= Html::a('ثبت تراکنش جدید', ['create'], ['class' => 'btn text-white fw-bold', 'style' => 'background-color: #396ACC; border: none;']) ?>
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
                        'attribute' => 'warehouse_title',
                        'label' => 'انبار',
                        'value' => 'warehouse.title',
                        'filter' => $warehouses,
                    ],
                    [
                        'attribute' => 'variant_name',
                        'label' => 'محصول',
                        'value' => 'variant.variant_label',
                    ],
                    [
                        'attribute' => 'type',
                        'label' => 'نوع تراکنش',
                        'value' => function ($model) use ($transactionTypes) {
                            return $transactionTypes[$model->type] ?? $model->type;
                        },
                        'filter' => $transactionTypes,
                    ],
                    [
                        'attribute' => 'quantity',
                        'label' => 'مقدار',
                        'contentOptions' => function ($model) {
                            $color = in_array($model->type, ['purchase_in', 'transfer_in', 'return']) ? 'green' : 'red';
                            return ['style' => "color: $color; font-weight: bold; direction: ltr;"];
                        },
                    ],
                    [
                        'attribute' => 'unit_cost',
                        'label' => 'هزینه واحد',
                        'value' => function ($model) {
                            return $model->unit_cost ? number_format($model->unit_cost) . ' تومان' : '-';
                        }
                    ],
                    [
                        'attribute' => 'batch_number',
                        'label' => 'شماره دسته',
                        'contentOptions' => ['style' => 'direction: ltr;'],
                    ],
                    [
                        'attribute' => 'created_at',
                        'label' => 'تاریخ',
                        'format' => 'datetime',
                        'filter' => false,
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