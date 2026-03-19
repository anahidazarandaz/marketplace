<?php
use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use Inventory\models\StockTransaction;
use Inventory\models\Warehouse;
use Inventory\models\WarehouseLocation;
use ProductManagement\models\ProductVariant;

/* @var $model Inventory\models\StockTransaction */

$this->registerCss("
    .stock-transaction-form label { font-weight: bold; color: #555; }
    .stock-transaction-form .form-control { border-radius: 8px; border: 1px solid #ddd; }
    .stock-transaction-form .form-control:focus { border-color: #396ACC; box-shadow: 0 0 0 0.2rem rgba(57, 106, 204, 0.25); }
");

$warehouses = ArrayHelper::map(Warehouse::find()->where(['is_deleted' => false])->all(), 'id', 'title');
$variants = ArrayHelper::map(ProductVariant::find()->where(['is_deleted' => false])->all(), 'id', 'variant_label');
$locations = ArrayHelper::map(WarehouseLocation::find()->all(), 'id', 'name');

$transactionTypes = [
    'purchase_in' => 'ورود خرید',
    'sale_out' => 'خروج فروش',
    'transfer_in' => 'انتقال (ورودی)',
    'transfer_out' => 'انتقال (خروجی)',
    'adjustment' => 'موجودی انبار',
    'return' => 'مرجوعی',
    'reserve' => 'رزرو',
    'release' => 'آزادسازی',
];
?>

<div class="stock-transaction-form" dir="rtl" style="background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <?php $form = ActiveForm::begin([
        'options' => ['enctype' => 'multipart/form-data'],
    ]); ?>

    <div class="row">
        <div class="col-md-8">
            <div class="card" style="background-color: #f8f9fa; border: 1px solid #e9ecef; border-radius: 8px; padding: 15px; margin-bottom: 20px;">
                <h6 class="fw-bold mb-3" style="color: #396ACC;">اطلاعات تراکنش</h6>

                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'warehouse_id')->dropDownList($warehouses, ['prompt' => 'انتخاب انبار...']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'variant_id')->dropDownList($variants, ['prompt' => 'انتخاب تنوع محصول...']) ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'type')->dropDownList($transactionTypes, ['prompt' => 'انتخاب نوع تراکنش...']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'quantity')->textInput(['type' => 'number', 'placeholder' => 'مقدار']) ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'unit_cost')->textInput(['type' => 'number', 'step' => '0.01', 'placeholder' => 'هزینه واحد']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'batch_number')->textInput(['maxlength' => true, 'placeholder' => 'شماره سری / دسته']) ?>
                    </div>
                </div>

                <?= $form->field($model, 'description')->textarea(['rows' => 3, 'placeholder' => 'توضیحات تکمیلی...']) ?>
            </div>

            <div class="card" style="background-color: #f8f9fa; border: 1px solid #e9ecef; border-radius: 8px; padding: 15px; margin-bottom: 20px;">
                <h6 class="fw-bold mb-3" style="color: #396ACC;">اطلاعات مکانی و ارجاع</h6>
                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'source_location_id')->dropDownList($locations, ['prompt' => 'مبدا (در صورت وجود)']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'dest_location_id')->dropDownList($locations, ['prompt' => 'مقصد (در صورت وجود)']) ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'reference_type')->textInput(['maxlength' => true, 'placeholder' => 'نوع سند مرجع']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'reference_id')->textInput(['type' => 'number', 'placeholder' => 'شناسه سند مرجع']) ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card" style="background-color: #E0EDFF; border: 1px solid #396ACC; border-radius: 8px; padding: 20px;">
                <h6 class="fw-bold mb-3" style="color: #396ACC;">تنظیمات</h6>

                <div class="form-group mt-3">
                    <label class="form-label d-block mb-2">وضعیت فعال بودن:</label>
                    <div class="form-check form-switch">
                        <input type="hidden" name="StockTransaction[is_active]" value="0">
                        <input type="checkbox" class="form-check-input" id="stocktransaction-is_active" name="StockTransaction[is_active]" value="1" <?= $model->is_active ? 'checked' : '' ?> style="width: 3em; height: 1.5em; cursor: pointer;">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="form-group mt-4 text-center">
        <?= Html::submitButton('<i class="fas fa-save"></i> ثبت تراکنش', ['class' => 'btn btn-lg fw-bold', 'style' => 'background-color: #396ACC; color: white; width: 200px; border-radius: 8px;']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>