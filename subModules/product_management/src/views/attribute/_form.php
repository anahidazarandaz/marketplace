<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;

/* @var $model ProductManagement\models\Attribute */

$this->registerCss("
    .attribute-form label { font-weight: bold; color: #555; }
    .attribute-form .form-control { border-radius: 8px; border: 1px solid #ddd; }
    .attribute-form .form-control:focus { border-color: #396ACC; box-shadow: 0 0 0 0.2rem rgba(57, 106, 204, 0.25); }
");

?>

<div class="attribute-form" dir="rtl" style="background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-8">
            <?= $form->field($model, 'name')->textInput(['maxlength' => true, 'placeholder' => 'نام ویژگی را وارد کنید...']) ?>

            <?= $form->field($model, 'display_label')->textInput(['maxlength' => true, 'placeholder' => 'متن نمایشی برای کاربر (مثلاً: رنگ)']) ?>

            <?= $form->field($model, 'type')->dropDownList([
                'text' => 'متن (Text)',
                'number' => 'عدد (Number)',
                'boolean' => 'بله/خیر (Boolean)',
                'select' => 'انتخاب از لیست (Select)',
            ], ['prompt' => 'نوع ورودی را انتخاب کنید...']) ?>
        </div>

        <div class="col-md-4">
            <div class="card" style="background-color: #E0EDFF; border: 1px solid #396ACC; border-radius: 8px; padding: 20px;">
                <h6 class="fw-bold mb-3" style="color: #396ACC;">تنظیمات</h6>

                <div class="form-group mb-3">
                    <label class="form-label d-block mb-2">قابل فیلتر باشد؟</label>
                    <div class="form-check form-switch form-check-reverse">
                        <input type="hidden" name="Attribute[is_filterable]" value="0">
                        <input type="checkbox" class="form-check-input" id="attr-is_filterable" name="Attribute[is_filterable]" value="1" <?= $model->is_filterable ? 'checked' : '' ?> style="width: 3em; height: 1.5em; cursor: pointer;">
<!--                        <label class="form-check-label" for="attr-is_filterable" style="color: #555;">بله</label>-->
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label d-block mb-2">ضروری باشد؟</label>
                    <div class="form-check form-switch form-check-reverse">
                        <input type="hidden" name="Attribute[is_required]" value="0">
                        <input type="checkbox" class="form-check-input" id="attr-is_required" name="Attribute[is_required]" value="1" <?= $model->is_required ? 'checked' : '' ?> style="width: 3em; height: 1.5em; cursor: pointer;">
<!--                        <label class="form-check-label" for="attr-is_required" style="color: #555;">بله</label>-->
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