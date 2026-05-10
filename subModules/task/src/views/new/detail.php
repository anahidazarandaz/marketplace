<?php
 use yii\widgets\DetailView;
 use hesabro\task\models\User;
use hesabro\task\models\Workdesk;
use yii\helpers\Html;

?>

<style>
    .red-header{
        background-color: #fc7676;
        padding: 10px 20px;
        margin-bottom: 0px;
        border-radius: 15px 15px 0px 0px;
        margin-top: 80px;
        color: white;
        text-align: center;
    }
    .task-checklist-item:hover{
        background:#fafafa;
        transform:translateX(-3px);
    }
</style>


<h1 class="red-header">پروژه </h1>

 <?=DetailView::widget([
     'model'=>$model,
     'attributes'=>[
         'title',
         'description',
         [
             'attribute' => 'owner_id',
             'value' => function ($model) {
                 if($model->owner_id==null){
                     return 'تعیین نشده';
                 };
                 $user_id=Yii::$app->user->identity->id;

                 if($model->owner_id==$user_id){
                     return 'خودم';
                 }
                 $user=User::findOne($model->owner_id);
                 return $user->full_name;
             },
         ],
         [
             'attribute' => 'work_desk_id',
             'value' => function ($model) {
                 if($model->work_desk_id==null){
                     return 'تعیین نشده';
                 }else{
                     $work_desk=Workdesk::findOne($model->work_desk_id);
                     return $work_desk->title;
                 }


             },
         ],[
             'label' => 'اعضای پروژه',
             'format' => 'raw',
             'value' => function () {
                 return '<span style="color:#2575fc;cursor:pointer;font-weight:bold"
                data-bs-toggle="modal" data-bs-target="#projectMembersModal">
                نمایش اعضا
                </span>';
             }
         ],
]
])?>

<?= Html::a('ویرایش', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
<?= Html::a('حذف', ['delete', 'id' => $model->id], [
    'class' => 'btn btn-danger',
    'data' => [
        'confirm' => 'Are you sure you want to delete this item?',
        'method' => 'post',
    ],
]) ?>
<?php
\yii\bootstrap5\Modal::begin([
    'id'=>'projectMembersModal',
    'title'=>'اعضای پروژه',
    'size' => 'modal-dialog-centered'
]);
?>
<div style="padding:1rem 0">
    <?php foreach ($model->userProjects as $userProject): ?>
        <?php
        $user = $userProject->user;
        if(!$user) continue;

        if($user->avatar_url){
            $upload_path = Yii::getAlias('@web')."/upload/users/{$user->id}/".$user->avatar_url;
        } elseif ($user->profile && $user->profile->gender === \app\models\Profile::GENDER_FEMALE) {
            $upload_path = Yii::getAlias('@web')."/upload/users/girl/profile2.png";
        } else {
            $upload_path = Yii::getAlias('@web')."/upload/users/boy/profile.png";
        }
        ?>
        <div class="task-checklist-item" style="display:flex;align-items:center;gap:10px;padding:8px 0;">
            <img src="<?=$upload_path?>" class="profile-img" style="width:36px;height:36px;border-radius:50%;object-fit:cover;">
            <div>
                <div class="text-muted" style="font-weight:500"><?=$user->full_name?></div>
                <div style="font-size:12px;color:#999"><?=$user->email?></div>
            </div>
        </div>
    <?php endforeach; ?>



</div>
<?php
\yii\bootstrap5\Modal::end();
?>


