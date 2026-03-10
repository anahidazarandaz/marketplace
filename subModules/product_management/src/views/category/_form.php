<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use ProductManagement\models\Category;

/* @var $model ProductManagement\models\Category */

$this->registerCss("
    .category-form label { font-weight: bold; color: #555; }
    .category-form .form-control { border-radius: 8px; border: 1px solid #ddd; }
    .category-form .form-control:focus { border-color: #396ACC; box-shadow: 0 0 0 0.2rem rgba(57, 106, 204, 0.25); }
");

$parentCategories = ArrayHelper::map(Category::find()->where(['is_deleted' => false, 'parent_id' => null])->all(), 'id', 'name');

?>

<div class="category-form" dir="rtl" style="background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">

    <?php $form = ActiveForm::begin([
        'options' => ['enctype' => 'multipart/form-data'], // اگر فایل آپلود کنید نیاز است
    ]); ?>

    <div class="row">
        <div class="col-md-8">

            <?= $form->field($model, 'name')->textInput(['maxlength' => true, 'placeholder' => 'نام دسته‌بندی را وارد کنید...']) ?>
            <?= $form->field($model, 'slug')->textInput(['maxlength' => true, 'placeholder' => 'نامک انگلیسی (مثلاً: electronics)']) ?>
            <?= $form->field($model, 'description')->textarea(['rows' => 4, 'placeholder' => 'توضیحات دسته‌بندی...']) ?>

            <div class="card" style="background-color: #f8f9fa; border: 1px solid #e9ecef; border-radius: 8px; padding: 15px; margin-bottom: 20px;">
                <h6 class="fw-bold mb-3" style="color: #396ACC;">تنظیمات سئو (SEO)</h6>

                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'meta_title')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'meta_description')->textInput(['maxlength' => true]) ?>
                    </div>
                </div>
            </div>

        </div>

        <div class="col-md-4">

            <div class="card" style="background-color: #E0EDFF; border: 1px solid #396ACC; border-radius: 8px; padding: 20px;">
                <h6 class="fw-bold mb-3" style="color: #396ACC;">تنظیمات انتشار</h6>

                <?= $form->field($model, 'parent_id')->dropDownList(
                    $parentCategories,
                ['prompt' => 'بدون والد (اصلی)']
                ) ?>

                <?= $form->field($model, 'sort_order')->textInput(['type' => 'number', 'value' => $model->isNewRecord ? 0 : $model->sort_order]) ?>

                <div class="form-group mt-3">
                    <label class="form-label d-block mb-2">وضعیت فعال بودن:</label>
                    <div class="form-check form-switch">
                        <input type="hidden" name="Category[is_active]" value="0">
<!--                        <label class="form-check-label" for="category-is_active" style="color: #555;">فعال باشد</label>-->
                        <input type="checkbox" class="form-check-input" id="category-is_active" name="Category[is_active]" value="1" <?= $model->is_active ? 'checked' : '' ?> style="width: 3em; height: 1.5em; cursor: pointer;">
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