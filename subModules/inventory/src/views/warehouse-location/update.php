<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model Inventory\models\WarehouseLocation */

$this->title = 'ویرایش مکان: ' . $model->name;
?>

<div class="warehouse-location-update" dir="rtl" style="padding: 20px;">
    <div style="background: #fff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); overflow: hidden;">
        <div style="padding: 20px; background-color: #E0EDFF; border-bottom: 3px solid #396ACC; display: flex; justify-content: space-between; align-items: center;">
            <h1 style="margin: 0; font-size: 1.5rem; color: #396ACC;"><?= Html::encode($this->title) ?></h1>
            <?= Html::a('<i class="fas fa-arrow-left"></i> بازگشت به لیست', ['index', 'warehouse_id' => $model->warehouse_id], ['class' => 'btn text-white fw-bold', 'style' => 'background-color: #6c757d; border: none;']) ?>
        </div>
        <div style="padding: 20px;">
            <?= $this->render('_form', ['model' => $model]) ?>
        </div>
    </div>
</div>