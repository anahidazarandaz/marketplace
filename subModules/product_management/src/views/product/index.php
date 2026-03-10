<?php
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use ProductManagement\models\Category;

/* @var $this yii\web\View */
/* @var $searchModel ProductManagement\models\ProductSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'مدیریت محصولات';
$categories = ArrayHelper::map(Category::find()->where(['is_deleted' => false])->all(), 'id', 'name');
?>
<div class="product-index" dir="rtl" style="padding: 20px;">
    <div style="background: #fff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); overflow: hidden;">
        <div style="padding: 20px; background-color: #E0EDFF; border-bottom: 3px solid #396ACC; display: flex; justify-content: space-between; align-items: center;">
            <h1 style="margin: 0; font-size: 1.5rem; color: #396ACC;"><?= Html::encode($this->title) ?></h1>
            <?= Html::a('ایجاد محصول جدید', ['create'], ['class' => 'btn text-white fw-bold', 'style' => 'background-color: #396ACC; border: none;']) ?>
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
                        'attribute' => 'name',
                        'label' => 'نام محصول'
                    ],
                    [
                        'attribute' => 'category_id',
                        'label' => 'دسته‌بندی',
                        'value' => function ($model) {
                            return $model->category ? $model->category->name : '-';
                        },
                        'filter' => $categories,
                    ],
                    [
                        'attribute' => 'status',
                        'label' => 'وضعیت',
                        'format' => 'raw',
                        'value' => function ($model) {
                            $statusLabels = [
                                'Draft' => '<span style="background:#e2e3e5; color:#41464b; padding:4px 10px; border-radius:12px; font-size:12px;">پیش‌نویس</span>',
                                'Published' => '<span style="background:#d1e7dd; color:#0f5132; padding:4px 10px; border-radius:12px; font-size:12px;">منتشر شده</span>',
                                'Archived' => '<span style="background:#fff3cd; color:#664d03; padding:4px 10px; border-radius:12px; font-size:12px;">بایگانی شده</span>',
                            ];
                            return $statusLabels[$model->status] ?? $model->status;
                        },
                        'filter' => ['Draft' => 'پیش‌نویس', 'Published' => 'منتشر شده', 'Archived' => 'بایگانی شده'],
                    ],
                    [
                        'attribute' => 'has_variant',
                        'label' => 'تنوع',
                        'format' => 'boolean',
                        'filter' => [1 => 'دارد', 0 => 'ندارد'],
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