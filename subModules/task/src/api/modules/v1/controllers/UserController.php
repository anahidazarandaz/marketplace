<?php

namespace hesabro\task\api\modules\v1\controllers;


use Cassandra\Exception\ValidationException;
use hesabro\task\models\Tasks;
use hesabro\task\models\Token;
use common\models\User;
use PHPUnit\Exception;
use yii\data\Pagination;
use hesabro\task\api\modules\v1\controllers\BaseApiController;
use hesabro\task\api\modules\v1\controllers\ApiController;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;
use Yii;
use yii\filters\VerbFilter;

class UserController extends  ApiController

{

        public function behaviors()
        {
            return array_merge(
                parent::behaviors(),
                [

                    'Verbs'=>[
                        'class' => VerbFilter::class,
                        'actions' => [
                            'update' => ['PUT'],
                            'delete'=>['DELETE'],
                            'create'=>['POST'],
                            'show'=>['GET'],
                            'index'=>['GET']

                        ]
                    ],
                    'access' => [
                        'class' => AccessControl::class,
                        'only' => ['show'],
                        'rules' => [
                            [

                                'allow' => true,
                                'roles' => ['@'],
                            ],
                        ],
                    ],
                ]
            );
        }


    public function actionIndex(int $page=1,int $limit=15,string  $username=null, string $email=null,string $role=null,string $status=null,string $sort=null){
        $limit=max(1,min(100,(int) $limit));
        $page=max(1,$page);
        $users=User::find();
        $sortableFields = [
            'createdAt' => 'created_at',
            'fullName'  => 'full_name',
        ];
        if($username!==null){
            $users->andWhere(['like', 'username', $username]);
        }

        if($email!==null){
            $users->andWhere(['like','email',$email]);
        }

        if($role!==null && in_array((string) $role,User::ROLES,true)){
            $users->andWhere(['role'=>(int) $role]);
        }else if ($role!==null){
            return $this->renderContent('نقش نا متعبر است');
        }

        if($status!==null && in_array((string) $status,User::STATUSES,true)){
            $users->andWhere(['status'=>(int) $status]);
        }else if ($status!==null){
            return $this->renderContent( "وظعیت نامعتبر است");
        }
        if($status===null){
            $users->andWhere(['status'=>User::STATUS_ACTIVE]);
        }
        if(!empty($sort)){
            if (str_starts_with($sort,'-')){
                $dir=SORT_DESC;
                $sort=substr($sort,1);
            }else{
                $dir=SORT_ASC;
            }
            if(!array_key_exists($sort,$sortableFields)){
                return $this->renderContent('کلید جستجو نامعتبر است ');
            }
            $users->orderBy([$sortableFields[$sort]=>$dir]);
        }

        $count=$users->count();
        $pagination=new Pagination(['totalCount'=>$count,'pageSize'=>$limit, 'page'=> $page - 1,]);

        $page_users=$users->offset($pagination->offset)->limit($pagination->limit)->all();
        $page_users=ArrayHelper::toArray($page_users,[
            User::class => [
                'id', 'username', 'email', 'role', 'status'
            ]
        ]);
        $meta=[
            'page'=>$page,
            'limit'=>$limit,
            'total'=>$count
        ];
        return $this->success($page_users,$meta);

    }


    public function actionShow(int $id){
        if(empty($id)){
            return  $this->error('id کاربر وارد نشده است',500);
        }
        $user=User::findOne(['id'=>$id]);
        if(empty($user)){
            return $this->error('کاربر مورد نظر یافت نشد',404);
        }else{
            $user=ArrayHelper::toArray($user,[
                User::class => [
                    'id', 'username' , 'email', 'role', 'status',]
            ]);
            return $this->success($user);
        }
    }


    public function actionCreate()
    {
        $request = Yii::$app->request;

        $username = $request->post('username');
        $password = $request->post('password');
        $email = $request->post('email');
        $role = $request->post('role');


        if (empty($username)) {
            return $this->error('نام کاربری نمی تواند خالی باشد', 400);
        }
        if (empty($password)) {
            return $this->error('رمز عبور نمی تواند خالی باشد', 400);
        }

        if (empty($email)) {
            return $this->error('ایمیل عبور نمی تواند خالی باشد', 400);
        }
        if (strlen($password) < 6) {
            return $this->error('رمز عبور باید حداقل ۶ کاراکتر باشد', 400);
        }

        if(User::find()->where(['username'=>$username])->exists()){
            return $this->error( "نام کاربری تکراری می باشد", 400);

        }

        if(User::find()->where(['email'=>$email])->exists()){
            return $this->error(  "ایمیل تکراری می باشد", 400);

        }


        $user = new User();
        $user->username = $username;
        $user->setPassword($password);
        $user->email = $email;
        $user->status = User::STATUS_ACTIVE;
        $user->role = $role ?? 'user';

        // ذخیره‌سازی با بررسی موفقیت
        if ($user->save()) {
            return $this->success('کاربر جدید با نام کاربری ' . $username . ' ساخته شد');
        }

        $errors = $user->getErrors();
        Yii::error("خطا در ساخت کاربر: " . json_encode($errors));
        return $this->error('خطا در ساخت کاربر جدید', 400, $errors);
    }


    public function actionDelete($id){
        $user=User::find()->where(['id'=>$id])->one();
        if(empty($user)){
            return $this->error('کاربر مورد نظر یافت نشد',404);
        }
        $transaction=\yii::$app->db->beginTransaction();
        try{
            $user->status=User::STATUS_DELETED;
            $updated = Tasks::updateAll(['status' => Tasks::STATUS_NOT_ASSIGABLE], ['assignee_id' => $id]);
            if ($updated === false) {
                throw new \Exception('خطا در به روزرسانی تسک ها');
            }
            if(!$user->save()){
                throw new \Exception('خطا در ذخیره‌سازی کاربر: ' . json_encode($user->errors));
            }
            $transaction->commit();
            return $this->success("   کاربر $id با موفقیت حذف شد ");

        }catch (\Exception $e){
            $transaction->rollBack();
            Yii::error("خطا در حذف کاربر $id: " . $e->getMessage());
            return $this->error('خطا در حذف کاربر',500);
        }

    }


    public function actionUpdate($id){
        $user=User::findOne($id);
        $request=\yii::$app->request;
        if(empty($user)){
            return $this->error('کاربر مورد نظر یافت نشد',404);
        }
        if(!$request->isPut){
            return $this->error('در خواست باید از نوع put باشد',405);
        }

        $data=$request->getBodyParams();
        $user->load($data,'');
        if(!$user->validate()){
            \Yii::error('خطا در به روزرسانی کاربر'.json_encode($user->errors));
            return $this->error('خطای اعتبار سنجی',422,$user->errors);
        }

        if($user->save(false)){
            return $this->success('کاربر با موقیت به روز رسانی شد');
        }
        \yii::error("خطا در به روز رسانی کاربر  $id  ".$user->errors);
        return $this->error("خطا در به روز رسانی کاربر  $id  ",500);

    }





}


