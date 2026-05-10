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
            width: 350px;
            min-width:350px;
            border-radius: 8px;
            box-shadow: 0 0 8px rgba(0,0,0,0.15);
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            max-height: calc(100vh - 200px);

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
            background: #b0cce8;
            color: #fff;
            padding: 8px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            text-align: center;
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

        .board-input{
            padding: 4px 25px;
            width: 75%;
            border-radius: 5px;
        }

        .board-add-btn{
            background-color: #0cd059;
            padding:4px 9px;
            border-radius: 4px;
            color: white;
            border: 1px white solid;
        }

        .board-add-btn:hover{
            background-color: #52e07b;
            padding:4px 9px;
            border-radius: 4px;
            color: white;
        }


        .task-done{
            text-decoration: line-through;
        }
        .task-not-done{
            text-decoration:none;
        }


        .status-green{ background: #89d3ff; }
        .status-blue{ background: #2980B9; }



    </style>
</head>
<body>

<div class="board">
    <?php foreach ($boards as $board):?>
  
    <div class="column">

    <div class="column-header">
            <?=$board->name?>
        </div>
        <?php foreach ($board->assignableTasks  as $v):?>
          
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



            <div class="modal-header border-0 d-block">
                <h5 class="mb-0"><?=$v->title?></h5>

            </div>

            <div class="modal-body py-0">
                <div class="mb-4">
                    <p class="mb-0" style="font-size: 0.95rem;"><?=$v->description?></p>
                </div>

                <div class="d-flex align-items-center gap-2 mb-4 flex-wrap">
                    <?php if($v->assignee!==null):?>
                           <?php if($v->assignee->id!==yii::$app->user->identity->id):?>
                                <span class="badge-outline-success"><?=$v->assignee->username?> <i class="bi bi-list-check"></i></span>
                            <?php else:?>
                                <span class="badge-outline-success"> من <i class="bi bi-list-check"></i></span>
                            <?php endif;?>
                    <?php endif;?>
                    <i class="bi bi-paperclip text-muted fs-5"></i>
                    <span class="badge bg-light text-success border border-success rounded-pill px-3 py-2" style="font-weight: normal;">
                        <i class="bi bi-clock"></i><?=$v->due_date!==null?Yii::$app->formatter->asDatetime($v->due_date):"بدون زمان یادآوری"?>
                     </span>
                     <?php if($v->assignee!==null):?>
<!--                            <img src="--><?//=$upload_path?><!--" class="profile-img">-->
                    <?php endif;?>
                </div>
            </div>
            <div class="mb-4 bg-light p-3 rounded">
                <?php if(!empty($v->subtasks)):?>
                    <?php foreach($v->subtasks as $sub):?>
                        <div class="task-checklist-item">
                            <div class="d-flex align-items-center gap-2">
                                <input class="form-check-input mt-0 check-task" type="checkbox" <?=$sub->done?'checked':''?>   />
                                <span class="text-muted <?=$sub->done===null?'task-not-done':'task-done'?>"     data-id="<?= $sub->id ?>" style="margin-right: 20px"><?=$sub->detail?></span>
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

         <?=Html::a('+ افزودن وظیفه',['show/create','board_id'=>$board->id],['class'=>"add-btn"]);?>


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
            <?=Html::a('+ افزودن بورد',"#",['class' => "add-link", 'data-bs-toggle' => 'modal', 'data-bs-target' => '#boardModal1'])?>
        </button>

        <?php
        Modal::begin([
                'id' => 'boardModal1',
            'size' => 'modal-dialog-centered']);
        ?>
        <input type="text" class="board-input" placeholder="عنوان بورد جدید" id="board-input"/>
        <button class="board-add-btn" id="board-add-btn" data-id="<?= $project_id ?>">
            افزودن بورد
        </button>



        <?php
        Modal::end()
        ?>
        <div class="add-form">
            <input type="text" class="title-input" placeholder="عنوان وظیفه">
            <textarea rows="3" class="desc-input" placeholder="توضیحات"></textarea>
            <button onclick="addTask(this)">ثبت</button>
        </div>

        <div class="tasks"></div>
    </div>

</div>

<script>


    const BtmElement = document.getElementById('board-add-btn');

    BtmElement.addEventListener('click', () => {

        const id = BtmElement.dataset.id;
        const name = document.getElementById('board-input').value;
        const trim_name = name.trim();

        if (trim_name === '') {
            alert('عنوان بورد را وارد کنید');
            return;
        }
        fetch('/task/show/board', {
            method: 'POST',
            headers: {
                'X-CSRF-Token': yii.getCsrfToken(),
                'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
            },
            body: new URLSearchParams({
                'Taskboard[name]': trim_name
            })
        })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    window.location.reload();
                } else {
                    console.log(data.errors);
                    alert('خطا در ثبت بورد');
                }
            })
            .catch(error => console.error('Error:', error));



    });

    const elements = document.getElementsByClassName("column-header");
    console.log(elements);
    for(i=0;i<elements.length;i++){
        console.log(elements[i]);
        colors=['status-green','status-red','status-orange','status-brown','status-purple','status-yellow','status-teal','status-blue','status-sky','status-pink'];
        index=i%2;
        if(index==0){
            elements[i].classList.add('status-blue')
        }else {
            elements[i].classList.add('status-green')

        }
        // elements[i].classList.add(colors[index])
        // elements[i].classList.add('status-green')
    }



    document.addEventListener('change', function(e){

        if(e.target.classList.contains('check-task')){
            const text= e.target.nextElementSibling;
            let id=text.dataset.id;

            if(e.target.checked){
                text.classList.remove('task-not-done');
                text.classList.add('task-done');
                fetch('../task/show/update-status?id='+ id,{
                    'method':'POST',
                    headers: {
                        'X-CSRF-Token': yii.getCsrfToken()
                    }
                }).then(res=>res).then(json=>{console.log(json)})
            }else{
                text.classList.remove('task-done');
                text.classList.add('task-not-done');
                fetch('../task/show/update-status?id='+ id +'&checked=false',{
                    'method':'POST',
                    headers: {
                        'X-CSRF-Token': yii.getCsrfToken()
                    },
                    body:JSON.stringify(
                        {
                            'Taskboard':{
                                'name':name
                            }
                        }
                    )
                }).then(res=>res).then(json=>{console.log(json)});
            }

        }

    });

</script>

</body>
</html>
