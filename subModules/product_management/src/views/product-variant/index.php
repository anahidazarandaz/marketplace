<?php
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use ProductManagement\models\Product;
use ProductManagement\models\Brand;
use ProductManagement\models\Color;
use ProductManagement\models\Storage;
use ProductManagement\models\Ram;

/* @var $this yii\web\View */
/* @var $searchModel ProductManagement\models\ProductVariantSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'مدیریت تنوع‌های محصول';
$products = ArrayHelper::map(Product::find()->where(['is_deleted' => false])->all(), 'id', 'name');
$brands = ArrayHelper::map(Brand::find()->where(['is_deleted' => false])->all(), 'id', 'name');
$colors = ArrayHelper::map(Color::find()->where(['is_active' => true])->all(), 'id', 'name');
$storages = ArrayHelper::map(Storage::find()->all(), 'id', 'value');
$rams = ArrayHelper::map(Ram::find()->all(), 'id', 'value');
?>
<div class="product-variant-index" dir="rtl" style="padding: 20px;">
    <div style="background: #fff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); overflow: hidden;">
        <div style="padding: 20px; background-color: #E0EDFF; border-bottom: 3px solid #396ACC; display: flex; justify-content: space-between; align-items: center;">
            <h1 style="margin: 0; font-size: 1.5rem; color: #396ACC;"><?= Html::encode($this->title) ?></h1>
            <?= Html::a('ایجاد تنوع جدید', ['create'], ['class' => 'btn text-white fw-bold', 'style' => 'background-color: #396ACC; border: none;']) ?>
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
                        'attribute' => 'product_id',
                        'label' => 'محصول',
                        'value' => function ($model) {
                            return $model->product ? $model->product->name : '-';
                        },
                        'filter' => $products,
                    ],
                    [
                        'attribute' => 'sku',
                        'label' => 'SKU',
                        'contentOptions' => ['style' => 'direction: ltr;'],
                    ],
                    'variant_label',
                    [
                        'attribute' => 'brand_id',
                        'label' => 'برند',
                        'value' => function ($model) {
                            return $model->brand ? $model->brand->name : '-';
                        },
                        'filter' => $brands,
                    ],
                    [
                        'attribute' => 'color_id',
                        'label' => 'رنگ',
                        'value' => function ($model) {
                            return $model->color ? $model->color->name : '-';
                        },
                        'filter' => $colors,
                    ],
                    [
                        'attribute' => 'storage_id',
                        'label' => 'حافظه',
                        'value' => function ($model) {
                            return $model->storage ? $model->storage->value : '-';
                        },
                        'filter' => $storages,
                    ],
                    [
                        'attribute' => 'ram_id',
                        'label' => 'رم',
                        'value' => function ($model) {
                            return $model->ram ? $model->ram->value : '-';
                        },
                        'filter' => $rams,
                    ],
                    [
                        'attribute' => 'price_reference',
                        'label' => 'قیمت',
                        'value' => function ($model) {
                            return number_format($model->price_reference) . ' تومان';
                        }
                    ],
                    [
                        'attribute' => 'status',
                        'label' => 'وضعیت',
                        'format' => 'raw',
                        'value' => function ($model) {
                            return $model->status === 'Active'
                                ? '<span style="background:#d1e7dd; color:#0f5132; padding:4px 10px; border-radius:12px; font-size:12px;">فعال</span>'
                                : '<span style="background:#f8d7da; color:#842029; padding:4px 10px; border-radius:12px; font-size:12px;">غیرفعال</span>';
                        },
                        'filter' => ['Active' => 'فعال', 'Inactive' => 'غیرفعال'],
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