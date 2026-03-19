<?php
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use Inventory\models\StockCountItem;
use Inventory\models\Warehouse;
use ProductManagement\models\ProductVariant;

/* @var $this yii\web\View */
/* @var $searchModel Inventory\models\StockCountItemSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'مدیریت آیتم‌های شمارش موجودی';

$warehouses = ArrayHelper::map(Warehouse::find()->where(['is_deleted' => false])->all(), 'id', 'title');
$variants = ArrayHelper::map(ProductVariant::find()->where(['is_deleted' => false])->all(), 'id', 'variant_label');
?>

<div class="stock-count-item-index" dir="rtl" style="padding: 20px;">
    <div style="background: #fff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); overflow: hidden;">
        <div style="padding: 20px; background-color: #E0EDFF; border-bottom: 3px solid #396ACC; display: flex; justify-content: space-between; align-items: center;">
            <h1 style="margin: 0; font-size: 1.5rem; color: #396ACC;"><?= Html::encode($this->title) ?></h1>
            <?= Html::a('ثبت آیتم جدید', ['create'], ['class' => 'btn text-white fw-bold', 'style' => 'background-color: #396ACC; border: none;']) ?>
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
                        'attribute' => 'variant_id',
                        'label' => 'محصول',
                        'value' => function ($model) {
                            return $model->variant ? $model->variant->variant_label : '-';
                        },
                        'filter' => $variants,
                    ],
                    [
                        'attribute' => 'location_id',
                        'label' => 'موقعیت',
                        'value' => function ($model) {
                            return $model->warehouseLocation ? $model->warehouseLocation->name : '-';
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