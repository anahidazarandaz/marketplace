<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
?>
<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <style>

        body{
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg,#3498db,#ff5454,#ffff93,#2ecc71);
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            margin:0;
        }

        .login-box{
            background:white;
            padding:40px;
            border-radius:12px;
            width:320px;
            box-shadow:0 10px 25px rgba(0,0,0,0.2);
            text-align:center;
        }

        .logo{
            font-size:26px;
            font-weight:bold;
            margin-bottom:25px;
        }

        .form-group{
            margin-bottom:15px;
        }

        .form-control{
            width:100%;
            padding:12px;
            border:1px solid #ccc;
            border-radius:6px;
            font-size:14px;
            box-sizing:border-box;
        }

        .form-control:focus{
            outline:none;
            border-color:#4285F4;
        }

        button{
            width:100%;
            padding:12px;
            background:#4285F4;
            color:white;
            border:none;
            border-radius:6px;
            font-size:16px;
            cursor:pointer;
            transition:0.3s;
        }

        button:hover{
            background:#3367d6;
        }

        .links{
            margin-top:15px;
            display:flex;
            justify-content:center;
            gap:15px;
        }

        .links a{
            text-decoration:none;
            color:#4285F4;
            font-size:14px;
        }

        .links a:hover{
            text-decoration:underline;
        }

        .error-summary{
            color:#e74040;
            font-size:13px;
            margin-bottom:15px;
        }

        .error-summary ul{
            list-style:none;
            padding:0;
            margin:0;
        }

    </style>
</head>

<body>

<div class="login-box">

    <div class="logo">ثبت نام</div>

    <?php $form = ActiveForm::begin(); ?>



    <?= $form->field($model,'email')
        ->textInput([
            'placeholder'=>'نام کاربری',
            'class'=>'form-control'
        ])
        ->label(false)->error(false) ?>

    <?= $form->field($model,'password')
        ->passwordInput([
            'placeholder'=>'رمز عبور',
            'class'=>'form-control'
        ])
        ->label(false)->error(false) ?>
    <?= $form->errorSummary($model,[
        'header'=>'',
        'class'=>'error-summary'
    ]) ?>
    <?= Html::submitButton('ورود') ?>

    <?php ActiveForm::end(); ?>

    <div class="links">
        <a href="#">Forgot Password?</a>
        <a href="#">Sign Up</a>
    </div>

</div>

</body>
</html>
