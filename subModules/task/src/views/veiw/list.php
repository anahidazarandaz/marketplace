<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>همکاران</title>

    <style>

        body{
            margin:0;
            background:#f4f6fb;
            font-family:"Vazirmatn", sans-serif;
        }

        /* container */
        .container{
            width:720px;
            margin:50px auto;
            background:white;
            border-radius:14px;
            box-shadow:0 10px 30px rgba(0,0,0,0.08);
            overflow:hidden;
        }

        /* header */
        .header{
            background:linear-gradient(135deg,#ff4b4b,#ff7b7b);
            color:white;
            text-align:center;
            padding:18px;
            font-size:20px;
            font-weight:700;
        }

        /* list */
        .list{
            padding:10px 25px;
        }

        .item{
            display:flex;
            align-items:center;
            padding:16px 0;
            border-bottom:1px solid #f0f0f0;
            transition:all .2s ease;
        }

        .item:hover{
            background:#fafafa;
            transform:translateX(-3px);
        }

        .item:last-child{
            border-bottom:none;
        }


        .avatar{
            width:90px;
            height:90px;
            margin-left:18px;
            flex-shrink:0;
        }

        .profile-pic{
            width:90px;
            height:90px;
            border-radius:50%;
            object-fit:cover;
            border:4px solid #f1f1f1;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
        }


        .info{
            flex:1;
        }

        .name{
            font-size:16px;
            font-weight:700;
            color:#333;
        }

        .desc{
            font-size:13px;
            margin-top:5px;
        }

        /* status */
        .status-active{
            color:#2ecc71;
            font-weight:600;
        }

        .status-inactive{
            color:#e74c3c;
            font-weight:600;
        }

    </style>
</head>

<body>

<div class="container">

    <div class="header">همکاران</div>

    <div class="list">

        <?php foreach ($users as $user):?>

            <?php
            if($user->avatar_url){
                $upload_path = Yii::getAlias('@web')."/upload/users/{$user->id}/".$user->avatar_url;
            }else{
                if($user->profile!==null){
                    if($user->profile->gender===\app\models\Profile::GENDER_MALE){
                        $upload_path = Yii::getAlias('@web')."/upload/users/boy/profile.png";
                    }else{
                        $upload_path = Yii::getAlias('@web')."/upload/users/girl/profile2.png";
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

        <?php endforeach; ?>

    </div>
</div>

</body>
</html>
