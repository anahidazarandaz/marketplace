<?php
use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use Inventory\models\StockCountItem;
use Inventory\models\Warehouse;
use Inventory\models\WarehouseLocation;
use ProductManagement\models\ProductVariant;

/* @var $model Inventory\models\StockCountItem */

$this->registerCss("
    .stock-count-item-form label { font-weight: bold; color: #555; }
    .stock-count-item-form .form-control { border-radius: 8px; border: 1px solid #ddd; }
    .stock-count-item-form .form-control:focus { border-color: #396ACC; box-shadow: 0 0 0 0.2rem rgba(57, 106, 204, 0.25); }
");

$warehouses = ArrayHelper::map(Warehouse::find()->where(['is_deleted' => false])->all(), 'id', 'title');
$variants = ArrayHelper::map(ProductVariant::find()->where(['is_deleted' => false])->all(), 'id', 'variant_label');
$locations = ArrayHelper::map(WarehouseLocation::find()->all(), 'id', 'name');
?>

<div class="stock-count-item-form" dir="rtl" style="background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <?php $form = ActiveForm::begin([
        'options' => ['enctype' => 'multipart/form-data'],
    ]); ?>

    <div class="row">
        <div class="col-md-8">
            <div class="card" style="background-color: #f8f9fa; border: 1px solid #e9ecef; border-radius: 8px; padding: 15px; margin-bottom: 20px;">
                <h6 class="fw-bold mb-3" style="color: #396ACC;">اطلاعات آیتم شمارش</h6>

                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'variant_id')->dropDownList($variants, ['prompt' => 'انتخاب تنوع محصول...']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'location_id')->dropDownList($locations, ['prompt' => 'انتخاب موقعیت (اختیاری)...']) ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'cost_price')->textInput(['type' => 'number', 'step' => '0.01', 'placeholder' => 'قیمت واحد']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'expected_qty')->textInput(['type' => 'number', 'placeholder' => 'موجودی سیستم']) ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'counted_qty')->textInput(['type' => 'number', 'placeholder' => 'مقدار شمارش شده']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'variance_qty')->textInput(['type' => 'number', 'placeholder' => 'تفاوت (خودکار یا دستی)']) ?>
                    </div>
                </div>

                <?= $form->field($model, 'reason')->textarea(['rows' => 3, 'placeholder' => 'دلیل تفاوت یا توضیحات...']) ?>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card" style="background-color: #E0EDFF; border: 1px solid #396ACC; border-radius: 8px; padding: 20px;">
                <h6 class="fw-bold mb-3" style="color: #396ACC;">اطلاعات سیستمی</h6>

                <div class="alert alert-info" style="font-size: 12px; background-color: #e7f1ff; border-color: #396ACC; color: #0c2e5a;">
                    <i class="fas fa-info-circle"></i> این آیتم مربوط به یک برگه شمارش (Stock Count) است.
                </div>
                <div class="form-group">
                    <label>برگه شمارش</label>
                    <?php
                    $stockCounts = \Inventory\models\StockCount::find()->all();
                    $stockCountList = \yii\helpers\ArrayHelper::map($stockCounts, 'id', 'title');
                    ?>

                    <?= $form->field($model, 'stock_count_id')->dropDownList($stockCountList, ['prompt' => 'انتخاب برگه شمارش...'])->label(false) ?>
                </div>
            </div>
        </div>
    </div>

    <div class="form-group mt-4 text-center">
        <?= Html::submitButton('<i class="fas fa-save"></i> ذخیره آیتم', ['class' => 'btn btn-lg fw-bold', 'style' => 'background-color: #396ACC; color: white; width: 200px; border-radius: 8px;']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>