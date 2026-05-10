<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use hesabro\task\models\User;

/** @var yii\web\View $this */
/** @var User $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Users', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="user-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'full_name',
            'email:email',

            'phone',
            [
                'attribute' => 'status',
                'value' => function ($model) {
                    return $model->status==User::STATUS_ACTIVE ? 'فعال' : 'غیرفعال';
                },
            ],
            [
                'attribute' => 'role',
                'value' => function ($model) {
                    if($model->role===User::ROLE_USER){
                        return 'کاربر';
                    }else if($model->role==User::ROLE_ADMIN){
                        return 'ادمین';
                    }else{
                        return 'مدیر پروژه';
                    }
                },
            ],
        ],
    ]) ?>

</div>
