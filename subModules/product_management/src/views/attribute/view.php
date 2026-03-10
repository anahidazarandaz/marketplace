<?php

use yii\widgets\DetailView;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model ProductManagement\models\Attribute */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'مدیریت ویژگی‌ها', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

?>

<div class="attribute-view" dir="rtl" style="padding: 20px;">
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
                    'name',
                    'display_label',
                    [
                        'attribute' => 'type',
                        'value' => function ($model) {
                            $types = ['text' => 'متن', 'number' => 'عدد', 'boolean' => 'بله/خیر', 'select' => 'انتخاب'];
                            return $types[$model->type] ?? $model->type;
                        },
                    ],
                    [
                        'attribute' => 'is_filterable',
                        'format' => 'raw',
                        'value' => $model->is_filterable ? '<span class="badge bg-primary">بله</span>' : '<span class="badge bg-secondary">خیر</span>',
                    ],
                    [
                        'attribute' => 'is_required',
                        'format' => 'raw',
                        'value' => $model->is_required ? '<span class="badge bg-danger">بله</span>' : '<span class="badge bg-secondary">خیر</span>',
                    ],
                    'created_at:datetime',
                    'updated_at:datetime',
                ],
            ]) ?>
        </div>
    </div>
</div>