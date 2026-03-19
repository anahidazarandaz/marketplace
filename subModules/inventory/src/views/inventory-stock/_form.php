<?php
use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use Inventory\models\InventoryStock;
use Inventory\models\Warehouse;
use ProductManagement\models\ProductVariant;

/* @var $model Inventory\models\InventoryStock */

$this->registerCss("
    .inventory-stock-form label { font-weight: bold; color: #555; }
    .inventory-stock-form .form-control { border-radius: 8px; border: 1px solid #ddd; }
    .inventory-stock-form .form-control:focus { border-color: #396ACC; box-shadow: 0 0 0 0.2rem rgba(57, 106, 204, 0.25); }
");

$warehouses = ArrayHelper::map(Warehouse::find()->where(['is_deleted' => false])->all(), 'id', 'title');
$variants = ArrayHelper::map(ProductVariant::find()->where(['is_deleted' => false])->all(), 'id', 'variant_label');
?>

<div class="inventory-stock-form" dir="rtl" style="background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <?php $form = ActiveForm::begin([
        'options' => ['enctype' => 'multipart/form-data'],
    ]); ?>

    <div class="row">
        <div class="col-md-8">
            <div class="card" style="background-color: #f8f9fa; border: 1px solid #e9ecef; border-radius: 8px; padding: 15px; margin-bottom: 20px;">
                <h6 class="fw-bold mb-3" style="color: #396ACC;">اطلاعات موجودی</h6>

                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'warehouse_id')->dropDownList($warehouses, ['prompt' => 'انتخاب انبار...']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'variant_id')->dropDownList($variants, ['prompt' => 'انتخاب تنوع محصول...']) ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <?= $form->field($model, 'quantity_on_hand')->textInput(['type' => 'number', 'placeholder' => 'موجودی فعلی']) ?>
                    </div>
                    <div class="col-md-4">
                        <?= $form->field($model, 'quantity_reserved')->textInput(['type' => 'number', 'value' => 0, 'placeholder' => 'مقدار رزرو شده']) ?>
                    </div>
                    <div class="col-md-4">
                        <?= $form->field($model, 'last_cost_price')->textInput(['type' => 'number', 'step' => '0.01', 'placeholder' => 'آخرین قیمت تمام شده']) ?>
                    </div>
                </div>
            </div>

            <div class="card" style="background-color: #f8f9fa; border: 1px solid #e9ecef; border-radius: 8px; padding: 15px; margin-bottom: 20px;">
                <h6 class="fw-bold mb-3" style="color: #396ACC;">تنظیمات سطح موجودی</h6>
                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'reorder_level')->textInput(['type' => 'number', 'placeholder' => 'حد سفارش مجدد (Reorder Point)']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'max_stock')->textInput(['type' => 'number', 'placeholder' => 'حداکثر ظرفیت انبار']) ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card" style="background-color: #E0EDFF; border: 1px solid #396ACC; border-radius: 8px; padding: 20px;">
                <h6 class="fw-bold mb-3" style="color: #396ACC;">راهنما</h6>

                <div class="alert alert-info" style="font-size: 12px; background-color: #e7f1ff; border-color: #396ACC; color: #0c2e5a;">
                    <strong>حد سفارش دوباره:</strong> سطحی که در آن باید سفارش خرید جدید ثبت شود.
                    <br><br>
                    <strong>گنجایش:</strong> حداکثر تعدادی که این انبار می‌تواند از این محصول نگهداری کند.
                </div>
            </div>
        </div>
    </div>

    <div class="form-group mt-4 text-center">
        <?= Html::submitButton('<i class="fas fa-save"></i> ذخیره موجودی', ['class' => 'btn btn-lg fw-bold', 'style' => 'background-color: #396ACC; color: white; width: 200px; border-radius: 8px;']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>