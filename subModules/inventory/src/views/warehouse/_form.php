<?php
use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use Inventory\models\Warehouse;
use common\models\User;

/* @var $model Inventory\models\Warehouse */

$this->registerCss("
    .warehouse-form label { font-weight: bold; color: #555; }
    .warehouse-form .form-control { border-radius: 8px; border: 1px solid #ddd; }
    .warehouse-form .form-control:focus { border-color: #396ACC; box-shadow: 0 0 0 0.2rem rgba(57, 106, 204, 0.25); }
");

$managers = ArrayHelper::map(\common\models\User::find()->where(['status' => 10])->all(), 'id', 'username');
?>

<div class="warehouse-form" dir="rtl" style="background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <?php $form = ActiveForm::begin([
        'options' => ['enctype' => 'multipart/form-data'],
    ]); ?>

    <div class="row">
        <div class="col-md-8">
            <div class="card" style="background-color: #f8f9fa; border: 1px solid #e9ecef; border-radius: 8px; padding: 15px; margin-bottom: 20px;">
                <h6 class="fw-bold mb-3" style="color: #396ACC;">اطلاعات اصلی انبار</h6>

                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'title')->textInput(['maxlength' => true, 'placeholder' => 'عنوان انبار را وارد کنید...']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'code')->textInput(['maxlength' => true, 'placeholder' => 'کد انبار (مثلاً: WH-001)']) ?>
                    </div>
                </div>

                <?= $form->field($model, 'address')->textarea(['rows' => 3, 'placeholder' => 'آدرس دقیق انبار...']) ?>

                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'postal_code')->textInput(['maxlength' => true, 'placeholder' => 'کد پستی ۱۰ رقمی']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'manager_id')->dropDownList(
                            $managers,
                            ['prompt' => 'انتخاب مدیر انبار...']
                        ) ?>
                    </div>
                </div>
            </div>

            <div class="card" style="background-color: #f8f9fa; border: 1px solid #e9ecef; border-radius: 8px; padding: 15px; margin-bottom: 20px;">
                <h6 class="fw-bold mb-3" style="color: #396ACC;">مختصات جغرافیایی</h6>
                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'latitude')->textInput(['type' => 'number', 'step' => 'any', 'placeholder' => 'مثلاً: 35.6892']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'longitude')->textInput(['type' => 'number', 'step' => 'any', 'placeholder' => 'مثلاً: 51.3890']) ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card" style="background-color: #E0EDFF; border: 1px solid #396ACC; border-radius: 8px; padding: 20px;">
                <h6 class="fw-bold mb-3" style="color: #396ACC;">تنظیمات انتشار</h6>

                <div class="form-group mt-3">
                    <label class="form-label d-block mb-2">وضعیت فعال بودن:</label>
                    <div class="form-check form-switch">
                        <input type="hidden" name="Warehouse[is_active]" value="0">
                        <input type="checkbox" class="form-check-input" id="warehouse-is_active" name="Warehouse[is_active]" value="1" <?= $model->is_active ? 'checked' : '' ?> style="width: 3em; height: 1.5em; cursor: pointer;">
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