<?php

use yii\helpers\Html;
use yii\bootstrap5\Modal;
use hesabro\task\models\Subtask;
use common\models\User;

$hasFilters=!empty($_GET);




$users=User::find()->all();
$userDic=[];
if(!empty($users)){
    foreach ($users as $user){
        $userDic[$user->id]=$user->username;
    }
}

?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لیست وظایف</title>

    <style>

        body{
            margin:0;
            background:#f2f3f5;
            font-family:Vazirmatn;
        }

        .container{
            width:95%;
            margin:auto;
            margin-top:30px;
        }

        /* top bar */

        .topbar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:20px;
        }

        .btn{
            background: #2baeec;
            color:white;
            border:none;
            padding:10px 18px;
            border-radius:4px;
            cursor:pointer;
            font-size:14px;
        }

        .btn:hover{
            background: #85d5ff;
        }

        .filter{
            color:#666;
            font-size:14px;
        }

        /* section title */

        .section-title{
            color:#888;
            font-size:13px;
            margin:15px 0;
        }

        /* task card */

        .task{
            background:white;
            border-radius:6px;
            padding:15px;
            display:flex;
            align-items:center;
            justify-content:space-between;
            margin-bottom:10px;
            box-shadow:0 2px 6px rgba(0,0,0,0.05);
            border-right:4px solid #e53935;
        }

        .task.no-deadline{
            border-right:4px solid #9e9e9e;
        }
        .task-no-deadline{
            border-right:4px solid #26b645;
        }
        .task-deedline{
            border-right:4px solid #e53935;
        }

        .task-right{
            display:flex;
            align-items:center;
            gap:10px;
        }

        .checkbox{
            width:18px;
            height:18px;
        }

        .task-title{
            font-size:14px;
            color:#333;
        }

        .task-left{
            display:flex;
            align-items:center;
            gap:10px;
            color:#777;
            font-size:12px;
        }

        .tag{
            background:#f1f1f1;
            padding:4px 8px;
            border-radius:4px;
        }

        .progress{
            background:#4caf50;
            color:white;
            padding:3px 8px;
            border-radius:4px;
            font-size:11px;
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
        }
        .profile-img{
            width:60px;
            height:60px;
            border-radius:50%;
            object-fit:cover;
            border:4px solid #f1f1f1;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
            margin-right: 10px;
        }
        .task-done{
            text-decoration: line-through;
        }
        .task-not-done{
            text-decoration:none;
        }



        .filter-box {
            width: 90%;
            margin: auto;
            background: #f5f5f5;
            border: 1px solid #ccc;
            border-radius: 10px;
            padding: 25px;
            direction: rtl;
            width: 100%;
        }

        .filter-header {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .filter-row {
            display: flex;
            align-items: center;
            margin-bottom: 18px;
        }

        .filter-row label {
            width: 120px;
            display: inline-block;
            font-size: 15px;
        }

        .filter-row input,
        .filter-row select {
            flex: 1;
            padding: 7px 10px;
            border: 1px solid #bbb;
            border-radius: 5px;
            font-size: 14px;
        }

        /* سوییچ */
        .switch {
            position: relative;
            display: inline-block;
             width: 14px;
            height: 24px;
            margin-left: 10px;
        }

        .switch input { display: none; }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0; left: 0;
            right: 0; bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 24px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 18px; width: 18px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }

        input:checked + .slider {
            background-color: #215cff;
        }

        input:checked + .slider:before {
            transform: translateX(95px);
        }

        .buttons {
            margin-top: 20px;
            text-align: left;
        }

        .btn {
            padding: 7px 20px;
            border-radius: 5px;
            border: none;
            font-size: 14px;
            cursor: pointer;
        }

        .btn-green {
            background-color: #3c98e8;
            color: white;
        }

        .btn-gray {
            background-color: #cccccc;
        }

        .left-arrow {
            position: absolute;
            left: 20px;
            top: 20px;
            font-size: 30px;
            cursor: pointer;
        }
    </style>

</head>

<body>

<div class="container">

    <div class="topbar">

         <?=Html::a('+ ایجاد وظیفه',['show/create'],['class'=>'btn']);?>

        <div class="filter">
           <a style="text-decoration: none;" id="task-filter-bar" name="task-filter-bar"">فیلتر نمایش وظایف</a>
        </div>

    </div>



    <form method="get">
    <div class="filter-box" id="filter-box-task"  style="display:<?=$hasFilters?'block':'none'?>">
        <div class="filter-header">فیلتر نمایش وظایف</div>

        <div class="filter-row">
            <label>عنوان:</label>
            <input type="text" placeholder="" value="<?=$searchModel->title?>" name="title">
        </div>

        <div class="filter-row">
            <label>ایجاد کننده:</label>
            <select name="created_by">
                <option value="">همه</option>
                <?php foreach ($userDic as $key=>$value):?>
                    <option value="<?=$key?>" <?= ($searchModel->created_by == $key) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($value) ?>
                    </option>
                <?php endforeach;?>
            </select>

        </div>

        <div class="filter-row">
            <label >بازه‌ زمان:</label>
            <input type="date" name="due_date_str" value="<?= htmlspecialchars($searchModel->due_date_str ?? '') ?>">
        </div>

        <div class="filter-row">
            <label>برچسب‌ها:</label>
            <select name="tags_json">
                <option value="">انتخاب</option>
                <option value="1">برچسب 1</option>
                <option value="2">برچسب 2</option>
            </select>
        </div>

        <div class="filter-row">
            <label>وضعیت انجام:</label>

            <label class="switch">
                <input type="checkbox"  name="done" id="done" <?=$searchModel->done?'checked':''?> value="1" <?=$searchModel->done ? 'checked' : ''?>>
                <span class="slider"></span>
            </label>

            <span>انجام شده</span>
        </div>

        <div class="buttons">

            <a href="<?= Yii::$app->request->url ?>" class="btn btn-gray">انصراف</a>

            <button class="btn btn-green" type="button">فیلتر</button>
        </div>

    </div>
    </form>

    <div class="section-title">
        لیست وظایف من
     </div>





    <?php foreach ($tasks->getModels()  as $task):?>
    <div  class="task <?=$task->due_date!==null && $task->due_date<time()?'task-deadline':'task-no-deadline' ?>" data-bs-toggle="modal" data-bs-target="#Modal<?=$task->id?>"   >
        <div class="task-right" >
            <input  <?=$task->done!==null?'checked':''?> type="checkbox" class="checkbox" value="<?=$searchModel->title?>" id="task-checkbox" data-id="<?=$task->id?>" >
            <div class="task-title">
                 <?=$task->title?>
            </div>
        </div>

        <div class="task-left">
            <div class="tag"><?=$task->project?$task->project->title:''?></div>
        </div>


    </div>
        <?php
        Modal::begin(([
            'id'=>'Modal'.$task->id,
            'size' => 'modal-dialog-centered'
        ]));
    $subs=Subtask::find()->where(['task_id' => $task->id])->andWhere(['deleted_at'=>null])->all()

        ?>
        <div class="modal-header border-0 d-block">
            <h5 class="mb-0"><?=$task->title?></h5>

        </div>

        <div class="modal-body py-0">
            <div class="mb-4">
                <p class="mb-0" style="font-size: 0.95rem;"><?=$task->description?></p>
            </div>

            <div class="d-flex align-items-center gap-2 mb-4 flex-wrap">
                <span class="badge-outline-success"><?=$task->assignee->username?>


                    <i class="bi bi-list-check">    </i></span>
                <i class="bi bi-paperclip text-muted fs-5"></i>
                <span class="badge bg-light text-success border border-success rounded-pill px-3 py-2" style="font-weight: normal;">
                        <i class="bi bi-clock"></i><?=$task->due_date!==null?Yii::$app->formatter->asDatetime($task->due_date):"بدون زمان یادآوری"?>
                    </span>
<!--                <img src="--><?//=$upload_path?><!--" class="profile-img">-->
            </div>
        </div>
        <div class="mb-4 bg-light p-3 rounded">
            <?php if(!empty($subs)):?>
                <?php foreach($subs as $sub):?>
                    <div class="task-checklist-item">
                        <div class="d-flex align-items-center gap-2">
                            <input class="form-check-input mt-0" type="checkbox"  <?= $sub->done !== null ? 'checked' : '' ?>>
                            <span class="text-muted <?=$sub->done===null?'task-not-done':'task-done'?>" id="checklist-span"   data-id="<?=$sub->id?>"  style="margin-right: 20px"><?=$sub->detail?></span>
                        </div>
                    </div>
                <?php endforeach;?>
            <?php endif;?>
        </div>
        <div class="link">
            <?= Html::a('Update', ['update', 'id' => $task->id], ['class' => 'btn btn-primary status-green']) ?>
            <?= Html::a('Delete', ['delete', 'id' => $task->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'ایا از حذف این تسک اطمینان دارید',
                    'method' => 'post',
                ],
            ]) ?>
<!--            --><?php
//            $task->assignee->profile;
//            ?>
        </div>

        <?php
        Modal::end();?>

    <?php endforeach;?>

</div>

</body>
</html>

<script>
    document.querySelectorAll('.checkbox').forEach(el => {
        el.addEventListener('click', (e) => {
            e.stopPropagation();
        });
        el.addEventListener('change', (e) => {
            e.stopPropagation();

            let id = el.dataset.id;

            if (el.checked) {
                let ask = confirm("آیا از تکمیل کردن این تسک اطمینان دارید؟");
                if(ask===true){
                    fetch('../show/done-task?id=' + id, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-Token': yii.getCsrfToken()
                        }
                    })
                        .then(res => res.json())
                        .then(json => console.log(json));
                }else{
                    el.checked=false;
                }

            }else{
                let ask = confirm("آیا از تکمیل کردن این تسک اطمینان دارید؟");
                if(ask){
                    fetch('../show/on-task?id=' + id, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-Token': yii.getCsrfToken()
                        }
                    })
                        .then(res => res.json())
                        .then(json => console.log(json));
                }


            }

        });
    });

    document.querySelectorAll('.task-checklist-item input').forEach(el => {
        el.addEventListener('change', (e) => {
            let textSpan = el.nextElementSibling;

            let id=textSpan.dataset.id;
            if (el.checked) {
                textSpan.style.textDecoration = "line-through";
                fetch('../show/update-status?id='+ id,{
                    'method':'POST',
                    headers: {
                        'X-CSRF-Token': yii.getCsrfToken()
                    }
                }).then(res=>res).then(json=>{console.log(json)})
            } else {
                textSpan.style.textDecoration = "none";
                fetch('../show/update-status?id='+ id +'&checked=false',{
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
                }).then(res=>res).then(json=>{console.log(json)})
            }


        });
    });



    document.getElementById('task-filter-bar').addEventListener('click',()=>{
        const ParrentEllement=document.getElementById("filter-box-task");
        const $text=ParrentEllement.style.display='block'

    })


    document.getElementById("remove-filter-box").addEventListener('click',()=>{
        const ParrentEllement=document.getElementById("filter-box-task");
        const $text=ParrentEllement.style.display='none'
    })

</script>

