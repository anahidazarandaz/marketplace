<?php
use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use Inventory\models\WarehouseLocation;
use Inventory\models\Warehouse;

/* @var $model Inventory\models\WarehouseLocation */

$this->registerCss("
    .warehouse-location-form label { font-weight: bold; color: #555; }
    .warehouse-location-form .form-control { border-radius: 8px; border: 1px solid #ddd; }
    .warehouse-location-form .form-control:focus { border-color: #396ACC; box-shadow: 0 0 0 0.2rem rgba(57, 106, 204, 0.25); }
");

$parentLocations = ArrayHelper::map(WarehouseLocation::find()
    ->where(['warehouse_id' => $model->warehouse_id])
    ->andWhere(['is_active' => true])
    ->all(), 'id', 'name');

$warehouseName = $model->warehouse ? $model->warehouse->title : '';
?>

<div class="warehouse-location-form" dir="rtl" style="background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <?php $form = ActiveForm::begin([
        'options' => ['enctype' => 'multipart/form-data'],
    ]); ?>

    <div class="row">
        <div class="col-md-8">
            <div class="card" style="background-color: #f8f9fa; border: 1px solid #e9ecef; border-radius: 8px; padding: 15px; margin-bottom: 20px;">
                <h6 class="fw-bold mb-3" style="color: #396ACC;">اطلاعات مکان</h6>

                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'name')->textInput(['maxlength' => true, 'placeholder' => 'نام مکان (مثلاً: قفسه A)']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'code')->textInput(['maxlength' => true, 'placeholder' => 'کد مکان (مثلاً: LOC-001)']) ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'type')->dropDownList(
                            [
                                'zone' => 'منطقه (Zone)',
                                'aisle' => 'راهرو (Aisle)',
                                'shelf' => 'قفسه (Shelf)',
                                'bin' => 'خانه (Bin)',
                            ],
                            ['prompt' => 'انتخاب نوع مکان...']
                        ) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'parent_id')->dropDownList(
                            $parentLocations,
                            ['prompt' => 'بدون والد (اصلی)']
                        ) ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card" style="background-color: #E0EDFF; border: 1px solid #396ACC; border-radius: 8px; padding: 20px;">
                <h6 class="fw-bold mb-3" style="color: #396ACC;">اطلاعات انبار</h6>

                <div class="form-group">
                    <label class="form-label" style="font-weight: bold; color: #555;">انبار مربوطه:</label>
                    <div class="form-control" style="background-color: #e9ecef; border: none;">
                        <?= Html::encode($warehouseName) ?>
                    </div>
                    <?= Html::activeHiddenInput($model, 'warehouse_id') ?>
                </div>

                <hr style="border-top: 1px solid #396ACC; opacity: 0.2;">

                <div class="form-group mt-3">
                    <label class="form-label d-block mb-2">وضعیت فعال بودن:</label>
                    <div class="form-check form-switch">
                        <input type="hidden" name="WarehouseLocation[is_active]" value="0">
                        <input type="checkbox" class="form-check-input" id="warehouselocation-is_active" name="WarehouseLocation[is_active]" value="1" <?= $model->is_active ? 'checked' : '' ?> style="width: 3em; height: 1.5em; cursor: pointer;">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="form-group mt-4 text-center">
        <?= Html::submitButton('<i class="fas fa-save"></i> ذخیره تغییرات', ['class' => 'btn btn-lg fw-bold', 'style' => 'background-color: #396ACC; color: white; width: 200px; border-radius: 8px;']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>