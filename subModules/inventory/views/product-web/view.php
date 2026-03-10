<?php
use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Products', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$this->registerJs(<<<JS
$(function () {
    $('.inventory-btn').on('click', function (e) {
        e.preventDefault();
        var form = $('#inventory-form');
        var url = $(this).data('url');
        var data = form.serialize();

        $.ajax({
            url: url,
            type: 'post',
            data: data,
            success: function (response) {
                if (response.inventory) {
                    $('#total-quantity').text(response.inventory.total_quantity);
                    $('#reserved-quantity').text(response.inventory.reserved_quantity);
                    $('#available-quantity').text(response.inventory.total_quantity - response.inventory.reserved_quantity);
                }
            },
            error: function (xhr, status, error) {
                alert('An error occurred: ' + error);
            }
        });
    });
});
JS
);
?>

<h1><?= Html::encode($this->title) ?></h1>

<p>
    <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
</p>

<?= DetailView::widget([
        'model' => $model,
        'attributes' => [
                'id',
                'name',
                'sku',
                'price',
                'created_at',
                'updated_at',
        ],
]) ?>

<hr>

<h3>Inventory</h3>

<p>
    <strong>Total:</strong> <span id="total-quantity"><?= $inventory->total_quantity ?></span><br>
    <strong>Reserved:</strong> <span id="reserved-quantity"><?= $inventory->reserved_quantity ?></span><br>
    <strong>Available:</strong>
    <span id="available-quantity"><?= $inventory->total_quantity - $inventory->reserved_quantity ?></span>
</p>


    <h4>Inventory Actions</h4>

<?php $form = ActiveForm::begin(['id' => 'inventory-form']); ?>

<?= Html::hiddenInput('product_id', $model->id) ?>
<?= Html::hiddenInput('warehouse_id', $inventory->warehouse_id ?? 1) ?>
<?= Html::input('number', 'quantity', null, ['min'=>1, 'required'=>true]) ?>

<?= Html::button('Reserve', ['class'=>'btn btn-warning inventory-btn', 'data-url'=>Url::to(['/inventory/transaction/reserve'])]) ?>
<?= Html::button('Commit', ['class'=>'btn btn-success inventory-btn', 'data-url'=>Url::to(['/inventory/transaction/commit'])]) ?>
<?= Html::button('Release', ['class'=>'btn btn-secondary inventory-btn', 'data-url'=>Url::to(['/inventory/transaction/release'])]) ?>
<?= Html::button('Adjust', ['class'=>'btn btn-danger inventory-btn', 'data-url'=>Url::to(['/inventory/transaction/adjust'])]) ?>

<?php ActiveForm::end(); ?>
