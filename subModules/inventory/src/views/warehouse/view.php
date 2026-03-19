<?php
use yii\widgets\DetailView;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model Inventory\models\Warehouse */

$this->title = 'انبار: ' . $model->title;

$statuses = [
    1 => 'فعال',
    0 => 'غیرفعال',
];
?>

<div class="warehouse-view" dir="rtl" style="padding: 20px;">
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
                    'id',
                    'title',
                    'code',
                    [
                        'attribute' => 'manager_id',
                        'value' => $model->manager_id ? $model->manager_id : '-',
                    ],
                    'address:ntext',
                    'postal_code',
                    [
                        'label' => 'مختصات جغرافیایی',
                        'format' => 'raw',
                        'value' => function ($model) {
                            if ($model->latitude && $model->longitude) {
                                return "<span dir='ltr'>{$model->latitude}, {$model->longitude}</span>";
                            }
                            return '-';
                        },
                    ],
                    [
                        'attribute' => 'is_active',
                        'format' => 'raw',
                        'value' => function ($model) use ($statuses) {
                            $bg = $model->is_active ? 'success' : 'secondary';
                            $label = $statuses[$model->is_active] ?? 'نامشخص';
                            return '<span class="badge bg-' . $bg . '">' . $label . '</span>';
                        }
                    ],
                ],
            ]) ?>
        </div>
    </div>
</div>