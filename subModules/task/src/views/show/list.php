<?php
use hesabro\task\models\User;
use hesabro\task\models\Subtask;
use yii\helpers\Html;
?>


<?php
use yii\bootstrap5\Modal;


?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>Kanban Board</title>
    <style>
        body {
            margin: 0;
            font-family: sans-serif;
            background: #f2f2f2;
        }

        .board {
            display: flex;
            padding: 20px;
            gap: 20px;
            overflow-y: auto;
            min-height: auto;
            flex: 1;
        }
        .board::-webkit-scrollbar{
            height: 6px;
        }
        .board::-webkit-scrollbar-thumb{
            background: #ddd;
            border-radius: 4px;
        }
        .column {
            background: #fff;
            width: 300px;
            min-width: 300px;
            border-radius: 8px;
            box-shadow: 0 0 8px rgba(0,0,0,0.15);
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            max-height: calc(100vh - 120px);

        }

        .column-header {
            padding: 12px;
            color: #fff;
            font-weight: bold;
            border-radius: 8px 8px 0 0;
            text-align: center;
        }

        .tasks {
            padding: 10px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .task {
            background: #fafafa;
            border-radius: 6px;
            padding: 10px;
            margin: 10px 2px;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
        }

        .task h4 {
            margin: 0;
            font-size: 15px;
            color: #333;
        }

        .task p {
            margin: 8px 0 0 0;
            font-size: 13px;
            color: #555;
        }

        .add-btn {
            margin: 10px;
            background: #3498db;
            color: #fff;
            padding: 8px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }

        .add-btn:hover {
            background: #2980b9;
        }

        .add-form {
            display: none;
            flex-direction: column;
            padding: 10px;
            gap: 8px;
        }

        .add-form input, .add-form textarea {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        .add-form button {
            padding: 8px;
            border: none;
            background: #2ecc71;
            color: #fff;
            border-radius: 6px;
            cursor: pointer;
        }

        .card {
            background-color: #ffffff;
            border-radius: 6px;
            padding: 15px;
            margin-bottom: 15px; /* فاصله بین کارت‌ها */
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            cursor: grab; /* شبیه سازی قابلیت جابجایی */
            transition: box-shadow 0.2s ease-in-out;
            text-align: center;
        }
        .card:hover {
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        .card-title {
            font-weight: bold;
            margin-bottom: 8px;
            color: #333;
        }
        .card-description {
            font-size: 0.9em;
            color: #666;
            margin-bottom: 10px;
        }
        .card-footer {
            font-size: 0.8em;
            color: #999;
            text-align: right;
        }

        .add-link{
            text-decoration: none;
            color:white;
        }


        .custom-task-modal {
            font-family: Tahoma, "Vazirmatn", sans-serif;
            direction: rtl;
            text-align: right;
        }
        .custom-task-modal .modal-content {
            border-radius: 12px;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .custom-task-modal .modal-header {
            border-bottom: 2px solid #28a745;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .custom-task-modal .text-muted-custom {
            color: #888;
            font-size: 0.85rem;
        }
        .task-checklist-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px dashed #eee;
        }
        .task-checklist-item:last-child {
            border-bottom: none;
        }
        .avatar-circle {
            width: 25px;
            height: 25px;
            background-color: #6c757d;
            color: white;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            overflow: hidden;
        }
        .badge-outline-success {
            border: 1px solid #28a745;
            color: #28a745;
            background: transparent;
            border-radius: 15px;
            padding: 3px 8px;
        }
        .progress-custom {
            height: 8px;
            border-radius: 5px;
            background-color: #e9ecef;
        }
        .progress-custom .progress-bar {
            background-color: #28a745;
        }
        .comment-box {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 10px;
            margin-top: 20px;
        }
        .link{
            text-align: right;
        }
        .profile-img {
            width:60px;
            height:60px;
            border-radius:50%;
            object-fit:cover;
            border:4px solid #f1f1f1;
        }


        .status-green{ background: #2ecc71; }
        .status-blue{ background: #3498db; }
        .status-orange{ background: #e67e22; }
        .status-brown{ background: #8e5a2a; }
        .status-purple{ background: #8e44ad; }
        .status-teal{ background: #16a085; }
        .status-yellow{ background: #ffff93; }
        .status-red{ background: #ff5454; }
        .status-pink{ background: #ff598a; }
        .status-sky{ background: #84d5ff; }


    </style>
</head>
<body>

<div class="board">
    <?php foreach ($tasks as $key => $value):?>
        <?php
            $id=(int) $key;
            $user=User::findOne($id);
        ?>
    <div class="column">

    <div class="column-header">
            <?=$user->full_name?>
        </div>
        <?php foreach ($value as $v):?>
          
            <div class="card" data-bs-toggle="modal" data-bs-target="#myModal<?= $v->id ?>" style="cursor: pointer;">
                <div class="card-title">
                    <?=$v->title?>
                </div>
                <div class="card-description">
                    <?=$v->description?>
                </div>

                <?php foreach($v->subtasks as $sub):?>
                    <div class="task">
                    <?=
                    $sub->detail;
                    ?>
                    </div>
                <?php endforeach;?>
            </div>
            <?php
            Modal::begin(([
                'id' => 'myModal'.$v->id,
                'size' => 'modal-dialog-centered',

            ]));
            ?>
            <?php
            if($v->assignee->avatar_url!==null){
                $upload_path = Yii::getAlias('@web')."/upload/users/{$v->assignee->id}/".$v->assignee->avatar_url;
            }else{
                if($v->assignee->profile!==null){
                    if($v->assignee->profile->gender===\app\models\Profile::GENDER_MALE){
                        $upload_path = Yii::getAlias('@web')."/upload/users/boy/profile.png";
                    }else{
                        $upload_path = Yii::getAlias('@web')."/upload/users/girl/profile3.png";
                    }
                }else{
                    $upload_path = Yii::getAlias('@web')."/upload/users/boy/profile.png";
                }
            }
            ?>


            <div class="modal-header border-0 d-block">
                <h5 class="mb-0"><?=$v->title?></h5>

            </div>

            <div class="modal-body py-0">
                <div class="mb-4">
                    <p class="mb-0" style="font-size: 0.95rem;"><?=$v->description?></p>
                </div>

                <div class="d-flex align-items-center gap-2 mb-4 flex-wrap">
                    <?php if($user->id!==yii::$app->user->identity->id):?>
                            <span class="badge-outline-success"><?=$user->full_name?> <i class="bi bi-list-check"></i></span>
                    <?php else:?>
                            <span class="badge-outline-success"> من <i class="bi bi-list-check"></i></span>
                    <?php endif;?>
                    <i class="bi bi-paperclip text-muted fs-5"></i>
                    <span class="badge bg-light text-success border border-success rounded-pill px-3 py-2" style="font-weight: normal;">
                        <i class="bi bi-clock"></i><?=$v->due_date!==null?Yii::$app->formatter->asDatetime($v->due_date):"بدون زمان یادآوری"?>
                     </span>
                    <img src="<?=$upload_path?>" class="profile-img">
                </div>
            </div>
            <div class="mb-4 bg-light p-3 rounded">
                <?php if(!empty($v->subtasks)):?>
                    <?php foreach($v->subtasks as $sub):?>
                        <div class="task-checklist-item">
                            <div class="d-flex align-items-center gap-2 " id="check-task" name="check-task">
                               <input class="form-check-input mt-0 check-task" type="checkbox">
                                <span class="text-muted"><?=$sub->detail?></span>
                            </div>
                        </div>
                    <?php endforeach;?>
                <?php endif;?>
            </div>
            <div class="link">
                <?= Html::a('Update', ['update', 'id' => $v->id], ['class' => 'btn btn-primary status-green']) ?>
                <?= Html::a('Delete', ['delete', 'id' => $v->id], [
                    'class' => 'btn btn-danger',
                    'data' => [
                        'confirm' => 'ایا از حذف این تسک اطمینان دارید',
                        'method' => 'post',
                    ],
                ]) ?>
            </div>
            <?php
            Modal::end();
            ?>

        <?php endforeach; ?>

<!--        <button class="add-btn" onclick="openForm(this)">+ افزودن وظیفه</button>-->

        <div class="add-form">
            <input type="text" placeholder="عنوان وظیفه" class="ی-input">
            <textarea rows="3" placeholder="توضیحات" class="desc-input"></textarea>
            <button onclick="addTask(this)">ثبت</button>
        </div>
    </div>
    <?php endforeach; ?>





    <div class="column">
        <div class="column-header status-teal">برای انجام</div>

         <button class="add-btn" onclick="">
            <?=Html::a('+ افزودن وظیفه',['create'],['class' => "add-link"])?>
        </button>



        <div class="add-form">
            <input type="text" class="title-input" placeholder="عنوان وظیفه">
            <textarea rows="3" class="desc-input" placeholder="توضیحات"></textarea>
            <button onclick="addTask(this)">ثبت</button>
        </div>

        <div class="tasks"></div>
    </div>

</div>

<script>




    const elements = document.getElementsByClassName("column-header");
    console.log(elements);
    for(i=0;i<=elements.length;i++){
        console.log(elements[i]);
        colors=['status-green','status-red','status-orange','status-brown','status-purple','status-yellow','status-teal','status-blue','status-sky','status-pink'];
        index=i%10;
        elements[i].classList.add(colors[index])
        // elements[i].classList.add('status-green')
    }

    const elements=document.querySelectorAll('.check-task').forEach(el=>{
        el.addEventListener('change',()=>{
            const sibling=el.nextElementSibling;
            if(el.checked){
                sibling.style.textDecoration='line-through'
            }else{
                sibling.style.textDecoration='none'

            }
        })
    })

</script>

</body>
</html>
