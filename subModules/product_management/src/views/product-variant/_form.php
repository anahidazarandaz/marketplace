<?php
use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use ProductManagement\models\Product;
use ProductManagement\models\Brand;
use ProductManagement\models\Color;
use ProductManagement\models\Storage;
use ProductManagement\models\Ram;

/* @var $model ProductManagement\models\ProductVariant */

$this->registerCss("
    .product-variant-form label { font-weight: bold; color: #555; }
    .product-variant-form .form-control { border-radius: 8px; border: 1px solid #ddd; }
    .product-variant-form .form-control:focus { border-color: #396ACC; box-shadow: 0 0 0 0.2rem rgba(57, 106, 204, 0.25); }
");

$products = ArrayHelper::map(Product::find()->where(['is_deleted' => false])->all(), 'id', 'name');
$brands = ArrayHelper::map(Brand::find()->where(['is_deleted' => false])->all(), 'id', 'name');
$colors = ArrayHelper::map(Color::find()->where(['is_active' => true])->all(), 'id', 'name');
$storages = ArrayHelper::map(Storage::find()->all(), 'id', 'value');
$rams = ArrayHelper::map(Ram::find()->all(), 'id', 'value');
?>

<div class="product-variant-form" dir="rtl" style="background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-8">
            <div class="card" style="background-color: #f8f9fa; border: 1px solid #e9ecef; border-radius: 8px; padding: 15px; margin-bottom: 20px;">
                <h6 class="fw-bold mb-3" style="color: #396ACC;">اطلاعات اصلی</h6>
                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'product_id')->dropDownList($products, ['prompt' => 'انتخاب محصول...']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'sku')->textInput(['maxlength' => true, 'placeholder' => 'مثلاً: IPH15-BLK-128']) ?>
                    </div>
                </div>
                <?= $form->field($model, 'variant_label')->textInput(['maxlength' => true, 'placeholder' => 'مثلاً: مشه، ۱۲۸ گیگابایت']) ?>
            </div>

            <div class="card" style="background-color: #f8f9fa; border: 1px solid #e9ecef; border-radius: 8px; padding: 15px; margin-bottom: 20px;">
                <h6 class="fw-bold mb-3" style="color: #396ACC;">مشخصات فنی</h6>
                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'brand_id')->dropDownList($brands, ['prompt' => 'انتخاب برند...']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'color_id')->dropDownList($colors, ['prompt' => 'انتخاب رنگ...']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'storage_id')->dropDownList($storages, ['prompt' => 'انتخاب حافظه...']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'ram_id')->dropDownList($rams, ['prompt' => 'انتخاب رم...']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'weight')->textInput(['type' => 'number', 'step' => '0.01', 'placeholder' => 'وزن به کیلوگرم']) ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card" style="background-color: #E0EDFF; border: 1px solid #396ACC; border-radius: 8px; padding: 20px;">
                <h6 class="fw-bold mb-3" style="color: #396ACC;">تنظیمات قیمت و وضعیت</h6>

                <?= $form->field($model, 'price_reference')->textInput(['type' => 'number', 'step' => '0.01']) ?>

                <?= $form->field($model, 'status')->dropDownList(
                    [
                        'Active' => 'فعال',
                        'Inactive' => 'غیرفعال',
                    ],
                    ['prompt' => 'وضعیت را انتخاب کنید...']
                ) ?>
            </div>
        </div>
    </div>

    <div class="form-group mt-4 text-center">
        <?= Html::submitButton('<i class="fas fa-save"></i> ذخیره تغییرات', ['class' => 'btn btn-lg fw-bold', 'style' => 'background-color: #396ACC; color: white; width: 200px; border-radius: 8px;']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>