<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use hesabro\task\models\Tasks;
use hesabro\task\models\User;

/** @var yii\web\View $this */
/** @var app\models\Tasks $model */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Tasks', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="tasks-view">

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
            'title',
            'description',
            'status',
            'priority',
            'tag_json',

            [
                'attribute' => 'due_date',
                'value' => function ($model) {
                    if($model->due_date){
                        return 'تعیین نشده';
                    };
                    return Yii::$app->formatter->asDatetime($model->due_date);
                },
            ],

            [
                'attribute' => 'assignee_id',
                'value' => function ($model) {
                    if($model->assignee_id){
                        return 'تعیین نشده';
                    };
                    $user=User::findOne((int) $model->assignee_id);
                    return $user->full_name;
                },
            ],
            'sort_order',
            [
                'attribute' => 'assignee_id',
                'value' => function ($model) {
                    $user=User::findOne($model->assignee_id);
                    if(!empty($user)){
                        return $user->full_name;
                    }else{
                        return 'کاربری وجود نداد';
                    }
                },
            ],

            [
                'attribute' => 'tag_json',
                'value' => function ($model) {
                    $data=json_decode($model->tag_json);
                    $tags="";
                    foreach ($data as $d) {
                        $tags=$tags."   ".$d.",";
                    }

                    return $tags;
                },
            ],

            [
                'attribute' => 'assignee_id',
                'value' => function ($model) {
                    $user=User::findOne($model->assignee_id);
                    if(!empty($user)){
                        return $user->full_name;
                    }else{
                        return 'کاربری وجود نداد';
                    }
                },
            ],
            [
                'attribute' => 'status',
                'value' => function ($model) {
                    if($model->status==Tasks::STATUS_NOT_ASSIGABLE){
                        return 'غیر قابل دسترسی';
                    }else{
                        return 'قابل دسترسی';
                    }
                },
            ],
        ],
    ]) ?>

</div>
