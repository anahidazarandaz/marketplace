<?php
use yii\widgets\ActiveForm;
use yii\helpers\Html;

/* @var $model ProductManagement\models\Storage */

$this->registerCss("
    .storage-form label { font-weight: bold; color: #555; }
    .storage-form .form-control { border-radius: 8px; border: 1px solid #ddd; }
    .storage-form .form-control:focus { border-color: #396ACC; box-shadow: 0 0 0 0.2rem rgba(57, 106, 204, 0.25); }
");
?>

<div class="storage-form" dir="rtl" style="background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-8">
            <?= $form->field($model, 'value')->textInput(['maxlength' => true, 'placeholder' => 'مثلاً: 8 GB']) ?>
        </div>

        <div class="col-md-4">
            <div class="card" style="background-color: #E0EDFF; border: 1px solid #396ACC; border-radius: 8px; padding: 20px;">
                <h6 class="fw-bold mb-3" style="color: #396ACC;">تنظیمات انتشار</h6>

                <div class="form-group mt-3">
                    <label class="form-label d-block mb-2">وضعیت فعال بودن:</label>
                    <div class="form-check form-switch">
                        <input type="hidden" name="Storage[is_active]" value="0">
                        <input type="checkbox" class="form-check-input" id="storage-is_active" name="storage[is_active]" value="1" <?= $model->is_active ? 'checked' : '' ?> style="width: 3em; height: 1.5em; cursor: pointer;">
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