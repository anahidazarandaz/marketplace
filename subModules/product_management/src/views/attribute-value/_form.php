<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use ProductManagement\models\Attribute;

/* @var $model ProductManagement\models\AttributeValue */

$this->registerCss("
    .attribute-value-form label { font-weight: bold; color: #555; }
    .attribute-value-form .form-control { border-radius: 8px; border: 1px solid #ddd; }
    .attribute-value-form .form-control:focus { border-color: #396ACC; box-shadow: 0 0 0 0.2rem rgba(57, 106, 204, 0.25); }
");

$attributesList = ArrayHelper::map(Attribute::find()->all(), 'id', 'name');

?>

<div class="attribute-value-form" dir="rtl" style="background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-8">
            <?= $form->field($model, 'attribute_id')->dropDownList(
                $attributesList,
                ['prompt' => 'ویژگی مورد نظر را انتخاب کنید...']
            ) ?>

            <?= $form->field($model, 'value_text')->textInput(['maxlength' => true, 'placeholder' => 'مقدار متنی (مثلاً: قرمز، بزرگ)']) ?>

            <?= $form->field($model, 'value_numeric')->textInput(['type' => 'number', 'placeholder' => 'مقدار عددی (مثلاً: 100)']) ?>
        </div>

        <div class="col-md-4">
            <div class="card" style="background-color: #E0EDFF; border: 1px solid #396ACC; border-radius: 8px; padding: 20px;">
                <h6 class="fw-bold mb-3" style="color: #396ACC;">راهنما</h6>
                <p class="small text-muted mb-0">
                    بسته به نوع ویژگی انتخاب شده، می‌توانید مقدار را به صورت متن یا عدد وارد کنید.
                </p>
            </div>
        </div>
    </div>

    <div class="form-group mt-4 text-center">
        <?= Html::submitButton('<i class="fas fa-save"></i> ذخیره تغییرات', ['class' => 'btn btn-lg fw-bold', 'style' => 'background-color: #396ACC; color: white; width: 200px; border-radius: 8px;']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>