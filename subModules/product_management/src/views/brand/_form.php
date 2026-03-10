<?php
use yii\widgets\ActiveForm;
use yii\helpers\Html;
/* @var $model ProductManagement\models\Brand */

$this->registerCss("
    .brand-form label { font-weight: bold; color: #555; }
    .brand-form .form-control { border-radius: 8px; border: 1px solid #ddd; }
    .brand-form .form-control:focus { border-color: #396ACC; box-shadow: 0 0 0 0.2rem rgba(57, 106, 204, 0.25); }
");
?>

<div class="brand-form" dir="rtl" style="background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <?php $form = ActiveForm::begin([
        'options' => ['enctype' => 'multipart/form-data'],
    ]); ?>

    <div class="row">
        <div class="col-md-8">
            <?= $form->field($model, 'name')->textInput(['maxlength' => true, 'placeholder' => 'نام برند را وارد کنید...']) ?>

            <?= $form->field($model, 'slug')->textInput(['maxlength' => true, 'placeholder' => 'نامک انگلیسی (مثلاً: nike)']) ?>

            <?= $form->field($model, 'description')->textarea(['rows' => 6, 'placeholder' => 'توضیحات برند...']) ?>

            <div class="card" style="background-color: #f8f9fa; border: 1px solid #e9ecef; border-radius: 8px; padding: 15px; margin-bottom: 20px;">
                <h6 class="fw-bold mb-3" style="color: #396ACC;">تصویر برند</h6>
                <?= $form->field($model, 'logo')->fileInput(['accept' => 'image/*'])->label('فایل لوگو') ?>
                <?php if (!$model->isNewRecord && $model->logo): ?>
                    <div class="mt-2">
                        <span>تصویر فعلی:</span><br>
                        <?= Html::img($model->logo, ['style' => 'max-height: 100px; border-radius: 5px; border: 1px solid #ddd;']) ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card" style="background-color: #E0EDFF; border: 1px solid #396ACC; border-radius: 8px; padding: 20px;">
                <h6 class="fw-bold mb-3" style="color: #396ACC;">تنظیمات انتشار</h6>

                <div class="form-group mt-3">
                    <label class="form-label d-block mb-2">وضعیت فعال بودن:</label>
                    <div class="form-check form-switch">
                        <input type="hidden" name="Brand[is_active]" value="0">
                        <input type="checkbox" class="form-check-input" id="brand-is_active" name="Brand[is_active]" value="1" <?= $model->is_active ? 'checked' : '' ?> style="width: 3em; height: 1.5em; cursor: pointer;">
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