<?php

namespace hesabro\task\api\modules\v1\controllers;

use hesabro\task\models\LoginForm;
use hesabro\task\models\Tasks;
use hesabro\task\models\Token;
use common\models\User;
use Yii;
use hesabro\task\api\modules\v1\controllers\BaseApiController;
class AuthController extends BaseApiController{

    public function actionLogin(){
        $request=\Yii::$app->request;
        $username=$request->post('username');
        $password=$request->post('password');

        if(empty($username) ||empty($password) ){
            return $this->error('رمز عبور و نام کاربری الزامی است '.$username.$password,400);
        }else{
            $user = User::findOne(['username' => $username]);

            if($user && $user->validatePassword($password)){
                if($user->status==User::STATUS_DELETED){
                    return $this->error('کاربر مورد نظر حذف شده',403);
                }
                $user->generatePasswordResetToken();
                $user->generateEmailVerificationToken();
                if (!$user->save()) {
                     return $this->error('خطا در ذخیره توکن: ' . json_encode($user->errors), 500);
                }

                $userSummery=[
                    'id'=>$user->id,
                    'email'=>$user->username
                ];
                $token=$user->verification_token;
                return $this->success(['username'=>$userSummery,'token'=>$token]);

            }else{
                return $this->error('نام کاربری یا رمز عبور اشتباه است',401);
            }
        }
    }


}




