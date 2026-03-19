<?php
use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use Inventory\models\InventorySerial;
use Inventory\models\Warehouse;
use Inventory\models\WarehouseLocation;
use ProductManagement\models\ProductVariant;
//use kartik\select2\Select2; // for related locations based on the selected warehouse

/* @var $model Inventory\models\InventorySerial */

$this->registerCss("
    .inventory-serial-form label { font-weight: bold; color: #555; }
    .inventory-serial-form .form-control { border-radius: 8px; border: 1px solid #ddd; }
    .inventory-serial-form .form-control:focus { border-color: #396ACC; box-shadow: 0 0 0 0.2rem rgba(57, 106, 204, 0.25); }
");

$warehouses = ArrayHelper::map(Warehouse::find()->where(['is_deleted' => false])->all(), 'id', 'title');
$variants = ArrayHelper::map(ProductVariant::find()->where(['is_deleted' => false])->all(), 'id', 'variant_label');
$locations = ArrayHelper::map(WarehouseLocation::find()->all(), 'id', 'name');

$statuses = [
    'in_stock' => 'موجودی در انبار',
    'sold' => 'فروخته شده',
    'reserved' => 'رزرو شده',
    'returned' => 'مرجوعی',
    'damaged' => 'خراب/ضایع',
];
?>

<div class="inventory-serial-form" dir="rtl" style="background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <?php $form = ActiveForm::begin([
        'options' => ['enctype' => 'multipart/form-data'],
    ]); ?>

    <div class="row">
        <div class="col-md-8">
            <div class="card" style="background-color: #f8f9fa; border: 1px solid #e9ecef; border-radius: 8px; padding: 15px; margin-bottom: 20px;">
                <h6 class="fw-bold mb-3" style="color: #396ACC;">اطلاعات سریال و محصول</h6>

                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'serial_number')->textInput(['maxlength' => true, 'placeholder' => 'شماره سریال یکتا (مثلاً: SN123456789)']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'variant_id')->dropDownList($variants, ['prompt' => 'انتخاب محصول/تنوع...']) ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'warehouse_id')->dropDownList($warehouses, ['prompt' => 'انتخاب انبار...']) ?>

<!--                        --><?php //= $form->field($model, 'warehouse_id')->dropDownList(
//                            ArrayHelper::map(Warehouse::find()->all(), 'id', 'title'),
//                            [
//                                'prompt' => 'انتخاب انبار',
//                                'id' => 'warehouse-select',
//                                'onchange' => '
//                                    $.get("' . Url::to(['inventory-serial/list-locations']) . '", {id: $(this).val()}, function(data){
//                                        $("select#location-select").html(data);
//                                    });
//                                '
//                            ]
//                        ) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'location_id')->dropDownList($locations, ['prompt' => 'انتخاب موقعیت (اختیاری)...']) ?>

<!--                        --><?php //= $form->field($model, 'location_id')->dropDownList(
//                            [],
//                            [
//                                'prompt' => 'ابتدا انبار را انتخاب کنید',
//                                'id' => 'location-select',
//                            ]
//                        ) ?>
                    </div>
                </div>
            </div>

            <div class="card" style="background-color: #f8f9fa; border: 1px solid #e9ecef; border-radius: 8px; padding: 15px; margin-bottom: 20px;">
                <h6 class="fw-bold mb-3" style="color: #396ACC;">اطلاعات مالی و گارانتی</h6>
                <div class="row">
                    <div class="col-md-4">
                        <?= $form->field($model, 'purchase_cost')->textInput(['type' => 'number', 'step' => '0.01', 'placeholder' => 'قیمت خرید']) ?>
                    </div>
                    <div class="col-md-4">
                        <?= $form->field($model, 'purchase_date')->textInput(['type' => 'date']) ?>
                    </div>
                    <div class="col-md-4">
                        <?= $form->field($model, 'warranty_expiry')->textInput(['type' => 'date', 'placeholder' => 'تاریخ پایان گارانتی']) ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'sale_reference_id')->textInput(['type' => 'number', 'placeholder' => 'شناسه مرجع فروش']) ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card" style="background-color: #E0EDFF; border: 1px solid #396ACC; border-radius: 8px; padding: 20px;">
                <h6 class="fw-bold mb-3" style="color: #396ACC;">وضعیت</h6>

                <?= $form->field($model, 'status')->dropDownList($statuses, ['prompt' => 'انتخاب وضعیت...']) ?>

                <div class="alert alert-info" style="font-size: 12px; background-color: #e7f1ff; border-color: #396ACC; color: #0c2e5a;">
                    <i class="fas fa-info-circle"></i> وضعیت پیش‌فرض برای کالاهای جدید "موجودی در انبار" است.
                </div>
            </div>
        </div>
    </div>

    <div class="form-group mt-4 text-center">
        <?= Html::submitButton('<i class="fas fa-save"></i> ذخیره سریال', ['class' => 'btn btn-lg fw-bold', 'style' => 'background-color: #396ACC; color: white; width: 200px; border-radius: 8px;']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>