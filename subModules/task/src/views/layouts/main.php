<?php
use yii\helpers\Html;
use app\assets\AppAsset;
use  hesabro\task\models\User;
AppAsset::register($this);

$users=User::find()->all()
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>


    <?php $this->head() ?>
    <style>
        /* ===== Reset ===== */
        * {
            box-sizing: border-box;
            font-family: Vazirmatn, Tahoma, sans-serif;
        }

        body {
            margin: 0;
            background: #f4f6f8;
        }



        .mizito-layout {
            display: flex;
            height: 100vh;
        }


        .right-sidebar {
            width: 280px;
            height: 100%;
            background: #fff;
            border-left: 1px solid #ddd;
            display: flex;
            flex-direction: column;
        }

        .logo {
            height: 60px;
            background: #e53935;
            color: #fff;
            font-size: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .menu li {
            padding: 14px 16px;
            cursor: pointer;
            border-bottom: 1px solid #eee;
        }

        .menu li i {
            margin-left: 8px;
        }

        .menu li.active {
            background: #fceaea;
            color: #e53935;
            border-right: 4px solid #e53935;
        }



        .collaborators ul {
            list-style: none;
            padding: 0;
        }

        .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
            margin-left: 6px;
        }

        .online { background: #4caf50; }
        .offline { background: #ccc; }


        .main-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            height: 100vh;
            min-height: 0;
        }




        .top-header {
            height: 60px;
            background: #e53935;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }



        .header-left i {
            margin-right: 15px;
            cursor: pointer;
        }

        .support-btn {
            background: #fff;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
        }

         .content {
            padding: 20px;


         }


        .left-sidebar {
            width: 260px;
            background: #fff;
            border-right: 1px solid #ddd;
            padding: 20px;
        }

        .profile {
            text-align: center;
        }

        .avatar {
            width: 90px;
            height: 90px;
            background: #ddd;
            border-radius: 50%;
            margin: 0 auto 10px;
        }

        .status {
            color: green;
            font-size: 13px;
        }

        .workspaces {
            margin-top: 30px;
        }

        .workspace {
            border: 1px solid #ddd;
            padding: 10px;
            margin-top: 10px;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
        }

        .workspace.active {
            background: #fceaea;
            border-color: #e53935;
        }

        .workspace.add {
            color: #e53935;
            font-weight: bold;
        }
        .link{
            text-decoration: none;
        }
        .sidebar-users{
            margin-top:0px;
            max-height: calc(100vh - 200px);
            overflow-y: auto;
            padding-right: 5px;
        }
        .item{
            display:flex;
            align-items:center;
            padding:3px 0;
            border-bottom:1px solid #f0f0f0;
            transition:all .2s ease;
        }
        .avatar{
            width:60px;
            height:60px;
            margin-left:18px;
            flex-shrink:0;
        }
        .profile-pic{
            width:60px;
            height:60px;
            border-radius:50%;
            object-fit:cover;
            border:4px solid #f1f1f1;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
        }


        .info{
            flex:1;
        }

        .name{
            font-size:12px;
            font-weight:700;
            color:#333;
        }

        .desc{
            font-size:8px;
            margin-top:5px;
        }
        .status-active{
            color:#2ecc71;
            font-weight:600;
        }

        .status-inactive{
            color:#e74c3c;
            font-weight:600;
        }
        .header-item{
            background:#ff7b7b;
            text-align: center;
            color: white;
            font-size:15px;
            padding: 10px 0px;

        }
        .sidebar-users::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar-users::-webkit-scrollbar-thumb {
            background: #ddd;
            border-radius: 4px;
        }

        .item:hover{
            background:#fafafa;
            transform:translateX(-3px);
        }

    </style>


</head>
<body>
<?php $this->beginBody() ?>

<div class="mizito-layout">


    <aside class="right-sidebar">
        <div class="logo">
            سیستم مدیریت تسک
        </div>

        <ul class="menu">
            <li class="active"><i class="fa fa-home"></i> داشبورد</li>
            <li><i class="fa fa-folder"></i><?=Html::a('پروژه ها',['new/index'],['class'=>'link'])?></li>
            <li><i class="fa fa-folder"></i><?=Html::a('همکاران',['veiw/show'],['class'=>'link'])?></li>
            <li><i class="fa fa-check-square"></i> <?=Html::a('وظایف',['show/user'],['class'=>'link'])?> </li>
            <li><i class="fa fa-file"></i> <?=Html::a('اضافه کردن پروژه',['new/create'],['class'=>'link'])?></li>
            <li><i class="fa fa-sticky-note"></i>  <?=Html::a('ویرایش پروژه ها',['new/update-project'],['class'=>'link'])?></li>
        </ul>

        <div class="sidebar-users">
            <div class="header-item">
                همکاران
            </div>
            <?php foreach ($users as $user):?>
                <?php
                if($user->avatar_url){
                    $upload_path = Yii::getAlias('@web')."/upload/users/{$user->id}/".$user->avatar_url;
                }else{
                    if($user->profile!==null){
                        if($user->profile->gender===\app\models\Profile::GENDER_MALE){
                            $upload_path = Yii::getAlias('@web')."/upload/users/boy/profile.png";
                        }else{
                            $upload_path = Yii::getAlias('@web')."/upload/users/girl/profile3.png";
                        }
                    }else{
                        $upload_path = Yii::getAlias('@web')."/upload/users/boy/profile.png";
                    }
                }
                ?>
            <div class="item">
                 <div class="avatar">
                     <img src="<?=$upload_path?>" class="profile-pic">
                 </div>
                <div class="info">
                    <div class="name"><?=$user->full_name?></div>

                    <div class="desc">
                    <span class="<?=$user->status ? 'status-active' : 'status-inactive'?>">
                    <?=$user->status ? 'فعال' : 'غیرفعال'?>
                    </span>
                    </div>

                </div>

            </div>
            <?php endforeach;?>
        </div>

    </aside>


    <div class="main-wrapper">


        <header class="top-header">
            <div class="header-right">

            </div>

            <div class="header-left">
                <button class="support-btn">پشتیبانی</button>
                <i class="fa fa-bell"></i>
                <i class="fa fa-question-circle"></i>
            </div>
        </header>

        <!-- محتوا -->
        <main class="content">
            <?= $content ?>
        </main>

    </div>

    <!-- سایدبار چپ -->
    <aside class="left-sidebar">
        <div class="profile">
            <div class="avatar"></div>
            <h3><?=Yii::$app->user->isGuest?'کاربر مهمان':Yii::$app->user->identity->full_name;?></h3>
            <span class="status">آنلاین</span>
        </div>

        <div class="workspaces">
            <h4>سایر میزکارهای شما</h4>
            <div class="workspace active">آواپرداز</div>
            <div class="workspace">شرکت نمونه</div>
            <div class="workspace add">
                <i class="fa fa-plus"></i> ایجاد میزکار جدید
            </div>
        </div>
    </aside>

</div>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
