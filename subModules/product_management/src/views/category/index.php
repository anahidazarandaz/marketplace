<?php

use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use ProductManagement\models\Category;

/* @var $this yii\web\View */
/* @var $searchModel ProductManagement\models\CategorySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'مدیریت دسته‌بندی‌ها';

$toPersian = function ($number) {
    $persian = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
    $english = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
    return str_replace($english, $persian, $number);
};

$parentCategories = ArrayHelper::map(Category::find()->where(['is_deleted' => false, 'parent_id' => null])->all(), 'id', 'name');
?>

<div class="category-index" dir="rtl" style="padding: 20px;">
    <div style="background: #fff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); overflow: hidden;">
        <div style="padding: 20px; background-color: #E0EDFF; border-bottom: 3px solid #396ACC; display: flex; justify-content: space-between; align-items: center;">
            <h1 style="margin: 0; font-size: 1.5rem; color: #396ACC;"><?= Html::encode($this->title) ?></h1>
            <?= Html::a('ایجاد دسته‌بندی جدید', ['create'], ['class' => 'btn text-white fw-bold', 'style' => 'background-color: #396ACC; border: none;']) ?>
        </div>

        <div style="padding: 20px;">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
//                'summary' => 'نمایش {begin} تا {end} از {totalCount} مورد.',
                'summary' => '',
                'tableOptions' => ['class' => 'table table-hover mb-0 text-center', 'style' => 'font-size: 14px;'],
                'headerRowOptions' => ['style' => 'background-color: #396ACC; color: white;'],
                'filterRowOptions' => ['style' => 'background-color: #E0EDFF;'],
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn', 'header' => 'ردیف'],
                    [
                        'attribute' => 'id',
                        'label' => 'شناسه',
                        'value' => function ($model) use ($toPersian) {
                            return $toPersian($model->id);
                        },
                    ],
                    [
                        'attribute' => 'name',
                        'label' => 'نام دسته‌بندی'
                    ],
                    [
                        'attribute' => 'slug',
                        'label' => 'نامک (Slug)'
                    ],
                    [
                        'attribute' => 'parent_id',
                        'label' => 'دسته مادر',
                        'value' => function ($model) {
                            return $model->parent ? $model->parent->name : '<span class="text-muted">اصلی</span>';
                        },
                        'format' => 'raw',
                        'filter' => $parentCategories,
                    ],
                    [
                        'attribute' => 'is_active',
                        'label' => 'وضعیت',
                        'format' => 'raw',
                        'value' => function ($model) {
                            return $model->is_active
                                ? '<span style="background:#d1e7dd; color:#0f5132; padding:4px 10px; border-radius:12px; font-size:12px;">فعال</span>'
                                : '<span style="background:#f8d7da; color:#842029; padding:4px 10px; border-radius:12px; font-size:12px;">غیرفعال</span>';
                        },
                        'filter' => [1 => 'فعال', 0 => 'غیرفعال'],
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