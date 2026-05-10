<?php
use hesabro\task\models\User;
use hesabro\task\models\Subtask;
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>داشبورد وظایف</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f7f6;
            color: #333;
        }
        .container {
            display: flex;
            justify-content: center; /* وسط چین کردن ستون‌ها */
            padding: 20px;
            gap: 20px; /* فاصله بین ستون‌ها */
            overflow-x: auto; /* فعال کردن اسکرول افقی در صورت نیاز */
        }
        .column {
            background-color: #e0e0e0;
            border-radius: 8px;
            padding: 15px;
            width: 300px; /* عرض ثابت برای هر ستون */
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column; /* چیدمان کارت‌ها به صورت ستونی */
            min-height: 400px; /* حداقل ارتفاع برای ستون‌ها */
        }
        .column-header {
            font-size: 1.2em;
            font-weight: bold;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #ccc;
            text-align: center;
            color: #555;
        }
        .card {
            background-color: #ffffff;
            border-radius: 6px;
            padding: 15px;
            margin-bottom: 15px; /* فاصله بین کارت‌ها */
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            cursor: grab; /* شبیه سازی قابلیت جابجایی */
            transition: box-shadow 0.2s ease-in-out;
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
        .content{
            padding-top:40px;
        }
        /* استایل برای نوار کناری (در صورت نیاز) */
        .sidebar {
            width: 250px;
            background-color: #334257;
            color: white;
            padding: 20px;
            position: fixed; /* یا absolute بسته به نیاز */
            right: 0; /* یا left */
            top: 0;
            height: 100%;
            box-shadow: -2px 0 5px rgba(0,0,0,0.1);
        }

        /* استایل برای هدر (در صورت نیاز) */
        .header {
            background-color: #222831;
            color: white;
            padding: 10px 20px;
            text-align: right; /* یا left */
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .header h1 {
            margin: 0;
            font-size: 1.5em;
        }

        /* برای نمایش اسکرولbar ستون‌ها */
        .column {
            max-height: 70vh; /* محدود کردن ارتفاع ستون‌ها */
            overflow-y: auto; /* اضافه کردن اسکرول عمودی به ستون‌ها */
        }
        .content{
            padding-top: 30px;
        }

    </style>
</head>
<body>

<!-- هدر (اختیاری) -->
<!--
<div class="header">
    <h1>داشبورد پروژه</h1>
</div>
-->

<!-- نوار کناری (اختیاری) -->
<!--
<div class="sidebar">
    <h2>منوها</h2>
    <ul>
        <li><a href="#">لینک اول</a></li>
        <li><a href="#">لینک دوم</a></li>
    </ul>
</div>
-->
<div class="content" >

<div class="container">

<!--    ============================-->
    <?php foreach ($tasks as $key => $value):?>

    <div class="column">
            <?php

                $id=(int) $key;
                $user=User::findOne($id);
            ?>
        <div class="column-header"><?=$user->full_name?></div>
        <?php foreach ($value as $v):?>
            <div class="card">
                <div class="card-title">
                    <?=$v->title?>
                </div>
                <div class="card-description">
                    <?=$v->description?>
                </div>
                <?php
                $subs=Subtask::find()->where(['task_id' => $v->id])->all()
                ?>

                <?php foreach($subs as $sub):?>
                    <?=
                        $sub->detail
                    ?>
                    <br/>
                <?php endforeach;?>

                <div class="card-footer">مسئول: علی</div>
                <?=$key?>
            </div>
        <?php endforeach; ?>

    </div>
    <?php endforeach; ?>

</div>
</div>
</body>
</html>
