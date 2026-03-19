<?php
use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use Inventory\models\StockCount;
use Inventory\models\Warehouse;

/* @var $model Inventory\models\StockCount */

$this->registerCss("
    .stock-count-form label { font-weight: bold; color: #555; }
    .stock-count-form .form-control { border-radius: 8px; border: 1px solid #ddd; }
    .stock-count-form .form-control:focus { border-color: #396ACC; box-shadow: 0 0 0 0.2rem rgba(57, 106, 204, 0.25); }
");

$warehouses = ArrayHelper::map(Warehouse::find()->where(['is_deleted' => false])->all(), 'id', 'title');

$statuses = [
    'draft' => 'پیش‌نویس',
    'ongoing' => 'در حال انجام',
    'completed' => 'تکمیل شده',
    'approved' => 'تایید شده',
    'cancelled' => 'لغو شده',
];
?>

<div class="stock-count-form" dir="rtl" style="background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <?php $form = ActiveForm::begin([
        'options' => ['enctype' => 'multipart/form-data'],
    ]); ?>

    <div class="row">
        <div class="col-md-8">
            <div class="card" style="background-color: #f8f9fa; border: 1px solid #e9ecef; border-radius: 8px; padding: 15px; margin-bottom: 20px;">
                <h6 class="fw-bold mb-3" style="color: #396ACC;">اطلاعات برگه شمارش</h6>

                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'title')->textInput(['maxlength' => true, 'placeholder' => 'عنوان عملیات شمارش (مثلاً: شمارش پایان ماه)']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'warehouse_id')->dropDownList($warehouses, ['prompt' => 'انتخاب انبار مورد نظر...']) ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'counted_at')->textInput(['type' => 'date']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'approved_at')->textInput(['type' => 'date', 'placeholder' => 'تاریخ پایان گارانتی']) ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card" style="background-color: #E0EDFF; border: 1px solid #396ACC; border-radius: 8px; padding: 20px;">
                <h6 class="fw-bold mb-3" style="color: #396ACC;">وضعیت و تنظیمات</h6>

                <?= $form->field($model, 'status')->dropDownList($statuses, ['prompt' => 'انتخاب وضعیت...']) ?>

                <div class="alert alert-info" style="font-size: 12px; background-color: #e7f1ff; border-color: #396ACC; color: #0c2e5a;">
                    <i class="fas fa-info-circle"></i> پس از ایجاد برگه، می‌توانید آیتم‌های شمارش را به آن اضافه کنید.
                </div>
            </div>
        </div>
    </div>

    <div class="form-group mt-4 text-center">
        <?= Html::submitButton('<i class="fas fa-save"></i> ذخیره برگه', ['class' => 'btn btn-lg fw-bold', 'style' => 'background-color: #396ACC; color: white; width: 200px; border-radius: 8px;']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>