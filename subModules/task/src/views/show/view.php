<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var \hesabro\task\models\Task $model */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Tasks', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="task-view">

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
            'title',
            'description',
            'tag_json',
            'sort_order',
            'project_id',
            [
                'attribute' => 'due_date',
                'value' => function ($model) {
                    if(empty($model->due_date)){
                        return 'تعیین نشده';
                    };
                    return Yii::$app->formatter->asDatetime($model->due_date);
                },
            ],
            [
                'attribute' => 'assignee_id',
                'value' => function ($model) {
                    $user=\app\models\User::findOne($model->assignee_id);
                    if(!empty($user)){
                        return $user->full_name;
                    }else{
                        return 'کاربری وجود نداد';
                    }
                },
            ],
            [
                'attribute' => 'assignee_id',
                'value' => function ($model) {
                    $project=\app\models\Project::findOne($model->project_id);
                    if(!empty($project)){
                        return $project->title;
                    }else{
                        return 'پروژه وجود نداد';
                    }
                },
            ],
        ],
    ]) ?>

</div>
