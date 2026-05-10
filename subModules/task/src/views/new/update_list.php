<?php

use yii\helpers\Html;
use hesabro\task\models\User;
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>پروژه‌ها</title>

    <style>
        body{
            font-family:tahoma;
            background:#f4f6f9;
            margin:0;
            padding:40px;
        }

        .title{
            font-size:28px;
            font-weight:bold;
            margin-bottom:30px;
        }

        .container{
            max-width:1000px;
            margin:auto;
            display:flex;
            flex-wrap:wrap;
            gap:20px;
        }

        .card{
            flex:0 0 calc(20% - 20px); /* پنج کارت در هر ردیف */
            background:white;
            border-radius:12px;
            box-shadow:0 3px 10px rgba(0,0,0,0.1);
            padding:20px;
        }

        .avatar{
            width:60px;
            height:60px;
            border-radius:50%;
            background:#b89a8c;
            color:white;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:22px;
            margin-bottom:10px;
        }

        .project-title{
            font-size:15px;
            font-weight:bold;
            margin-bottom:10px;
        }
        .card:hover{
            transform:translate3d(5px,2px,14px);
        }

        .progress{
            height:8px;
            background:#eee;
            border-radius:10px;
            margin:8px 0;
            overflow:hidden;
        }

        .progress-bar{
            height:100%;
            background:#00bcd4;
        }

        .small{
            font-size:12px;
            color:#777;
        }
        .ProjectBtn{
            padding: 5px 13px;
            background-color:#00bcd4 ;
            color: white;
            border-radius: 5px;
            border: 2px solid white;
            margin: 8px 2px;
            text-decoration: none;

        }
        .midel-box{
            height: 60px;
            color: #a2a2a2;
        }
    </style>
</head>

<body>

<div class="title">پروژه‌ها</div>

<div class="container">

    <!-- کارت‌ها -->
    <?php foreach ($projects as $project):?>
        <div class="card">
            <div class="avatar"><?=$project->title!==null?$project->title[0]:'?'?></div>
            <div class="project-title"><?=$project->title?></div>
            <div class="midel-box">

                <?=$project->description?>


            </div>


            <?php

                $user=User::findOne(['id'=>$project->owner_id]);
                print_r($user->full_name);
            ?>
             <?=Html::a('ویرایش پروژه',['new/update','id'=>$project->id],['class'=>'ProjectBtn']);?>

            <?=Html::a('جرعیات پروژه',['new/detail','id'=>$project->id],['class'=>'ProjectBtn']);?>

        </div>

    <?php endforeach;?>

</div>

</body>
</html>
