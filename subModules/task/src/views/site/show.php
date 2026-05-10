<?php


use hesabro\task\models\User;

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title >صفحه فروشگاهی</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            padding: 0px;
            margin: 0px;
            max-width: 1200px;
            margin: auto;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            word-wrap: break-word;
            overflow-wrap: break-word
        }
        .product {
            background: white;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin: 10px;
            padding: 15px;
            width: calc(30% - 40px);
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
        }
        .product:hover {
            transform: scale(1.05);
        }
        .product img {
            max-width: 100%;
            border-radius: 5px;
        }
        .product h3 {
            font-size: 18px;
            margin: 10px 0;
        }
        .product p {
            color: #555;
        }
        .price {
            font-size: 20px;
            color: #e74c3c;
        }
        .button {
            background-color: #3498db;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            display: inline-block;
        }
        .button:hover {
            background-color: #2980b9;
        }
        .title{
            text-align: center;
            margin: auto;
            margin-bottom: 50px;;
        }

        .user{
            color: #0d6efd;
            text-decoration: none;
        }
        .user:hover{
            font-size: 25px;
        }
        .tag{
            background-color: #99ee99;
            color:  white;
            padding: 10px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            display: inline-block;
        }
    </style>
</head>
<body>
<div>
<h1 class="title">لیست تسک ها</h1>
</div>
<br/>
<div>
    <form>
        <input placeholder="سرچ کنید "/>
    </form>
</div>
<div class="container">


    <?php foreach ($model as $m):?>

        <div class="product" onclick="<?= \yii\helpers\Url::to(['new/view', 'id' => $m->id]) ?>" id="my-div">
            <a herf="http://localhost:8080/">
            <h3><?=$m->title?></h3>
            <p><?=$m->description?></p>
             <?php
                $user=User::findOne($m->assignee_id);
            ?>
                <?php
                $tags=json_decode($m->tag_json);
                ?>
                <br/>
                <?php foreach ($tags as $tag):?>
                <div class="tag">
                    <?=$tag?>
                </div>
                <?php endforeach;?>
                <br/>
                <?php if(!empty($user)):?>
                <a href="<?= \yii\helpers\Url::to(['veiw/view', 'id' => $m->assignee_id]) ?>" class="user">
                <?=$user->first_name?>
                    <?=$user->last_name?>
                </a>
                <?php endif; ?>
            </a>
                <br/>
            <a href="<?= \yii\helpers\Url::to(['new/view', 'id' => $m->id]) ?>" class="button">
                مشخصات وظیفه
            </a>
        </div>


    <?php endforeach;?>
</div>

</body>
</html>
