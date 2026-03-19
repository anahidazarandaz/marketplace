<?php
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use Inventory\models\WarehouseLocation;

/* @var $this yii\web\View */
/* @var $searchModel Inventory\models\WarehouseLocationSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $warehouse Inventory\models\Warehouse */

$this->title = 'مدیریت مکان‌های انبار: ' . $warehouse->title;

$parents = ArrayHelper::map(WarehouseLocation::find()->where(['warehouse_id' => $warehouse->id])->all(), 'id', 'name');
?>

<div class="warehouse-location-index" dir="rtl" style="padding: 20px;">
    <div style="background: #fff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); overflow: hidden;">
        <div style="padding: 20px; background-color: #E0EDFF; border-bottom: 3px solid #396ACC; display: flex; justify-content: space-between; align-items: center;">
            <h1 style="margin: 0; font-size: 1.5rem; color: #396ACC;"><?= Html::encode($this->title) ?></h1>
            <?= Html::a('ایجاد مکان جدید', ['create', 'warehouse_id' => $warehouse->id], ['class' => 'btn text-white fw-bold', 'style' => 'background-color: #396ACC; border: none;']) ?>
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
                        'label' => 'نام مکان'
                    ],
                    [
                        'attribute' => 'code',
                        'label' => 'کد',
                        'contentOptions' => ['style' => 'direction: ltr;'],
                    ],
                    [
                        'attribute' => 'type',
                        'label' => 'نوع',
                        'value' => function ($model) {
                            $types = [
                                'zone' => 'منطقه',
                                'aisle' => 'راهرو',
                                'shelf' => 'قفسه',
                                'bin' => 'خانه',
                            ];
                            return $types[$model->type] ?? $model->type;
                        },
                        'filter' => [
                            'zone' => 'منطقه',
                            'aisle' => 'راهرو',
                            'shelf' => 'قفسه',
                            'bin' => 'خانه',
                        ],
                    ],
                    [
                        'attribute' => 'parent_id',
                        'label' => 'والد',
                        'value' => function ($model) {
                            return $model->parent ? $model->parent->name : '<span class="text-muted">اصلی</span>';
                        },
                        'format' => 'raw',
                        'filter' => $parents,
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