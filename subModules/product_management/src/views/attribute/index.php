<?php

use yii\grid\GridView;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $searchModel ProductManagement\models\AttributeSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'مدیریت ویژگی‌ها';

?>

<div class="attribute-index" dir="rtl" style="padding: 20px;">
    <div style="background: #fff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); overflow: hidden;">
        <div style="padding: 20px; background-color: #E0EDFF; border-bottom: 3px solid #396ACC; display: flex; justify-content: space-between; align-items: center;">
            <h1 style="margin: 0; font-size: 1.5rem; color: #396ACC;"><?= Html::encode($this->title) ?></h1>
            <?= Html::a('ایجاد ویژگی جدید', ['create'], ['class' => 'btn text-white fw-bold', 'style' => 'background-color: #396ACC; border: none;']) ?>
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
                    'name',
                    [
                        'attribute' => 'type',
                        'label' => 'نوع',
                        'filter' => ['text' => 'متن', 'number' => 'عدد', 'boolean' => 'بله/خیر', 'select' => 'انتخاب'],
                        'value' => function ($model) {
                            $types = ['text' => 'متن', 'number' => 'عدد', 'boolean' => 'بله/خیر', 'select' => 'انتخاب'];
                            return $types[$model->type] ?? $model->type;
                        },
                    ],
                    'display_label',
                    [
                        'attribute' => 'is_filterable',
                        'label' => 'قابل فیلتر',
                        'format' => 'raw',
                        'value' => function ($model) {
                            return $model->is_filterable
                                ? '<span class="badge bg-primary">بله</span>'
                                : '<span class="badge bg-secondary">خیر</span>';
                        },
                        'filter' => [1 => 'بله', 0 => 'خیر'],
                    ],
                    [
                        'attribute' => 'is_required',
                        'label' => 'ضروری',
                        'format' => 'raw',
                        'value' => function ($model) {
                            return $model->is_required
                                ? '<span class="badge bg-danger">بله</span>'
                                : '<span class="badge bg-secondary">خیر</span>';
                        },
                        'filter' => [1 => 'بله', 0 => 'خیر'],
                    ],
                    [
                        'class' => 'yii\grid\ActionColumn',
                        'template' => '{view} {update} {delete}',
                        'buttons' => [
                            'view' => function ($url, $model) {
                                return Html::a('<i class="fas fa-eye"></i>', $url, ['class' => 'btn btn-sm rounded-circle', 'style' => 'width: 35px; height: 35px; padding: 0; display: inline-flex; align-items: center; justify-content: center; color: #396ACC; background-color: #E0EDFF; transition: all 0.2s; border: none;', 'title' => 'مشاهده']);
                            },
                            'update' => function ($url, $model) {
                                return Html::a('<i class="fas fa-edit"></i>', $url, ['class' => 'btn btn-sm rounded-circle', 'style' => 'width: 35px; height: 35px; padding: 0; display: inline-flex; align-items: center; justify-content: center; color: #198754; background-color: #d1e7dd; transition: all 0.2s; border: none;', 'title' => 'ویرایش']);
                            },
                            'delete' => function ($url, $model) {
                                return Html::a('<i class="fas fa-trash"></i>', $url, ['class' => 'btn btn-sm rounded-circle', 'style' => 'width: 35px; height: 35px; padding: 0; display: inline-flex; align-items: center; justify-content: center; color: #dc3545; background-color: #f8d7da; transition: all 0.2s; border: none;', 'title' => 'حذف', 'data' => ['confirm' => 'آیا از حذف این مورد اطمینان دارید؟', 'method' => 'post',]]);
                            },
                        ],
                    ],
                ],
            ]); ?>
        </div>
    </div>
</div>