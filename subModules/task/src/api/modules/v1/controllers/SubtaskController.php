<?php

namespace hesabro\task\api\modules\v1\controllers;

use hesabro\task\api\modules\v1\controllers\ApiController;
use hesabro\task\models\Subtask;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use hesabro\task\models\Tasks;



class SubtaskController extends  ApiController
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
                        'index'=>['GET']

                    ]
                ],
                'access' => [
                    'class' => AccessControl::class,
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

    public function actionIndex(string $detail = null, int $task_id = null, bool $done = null, $include_deleted = false)
    {     if ($include_deleted) {
        $query = Subtask::find()->where(['!=', 'deleted_at', null]);
    } else {
        $query = Subtask::find()->where(['deleted_at' => null]);
    }

        if ($detail !== null) {
            $query->andWhere(['like', 'detail', $detail]);
        }

        if ($task_id !== null) {
            $task = Tasks::findOne($task_id);
            if (empty($task)) {
                return $this->error('تسک مورد نظر موجود نیست', 404);
            }
            $query->andWhere(['task_id' => $task->id]);
        }

        if ($done !== null) {
            $query->andWhere(['done' => $done]);
        }


        $subtasks = $query->orderBy('sort_order')->all();


        $subtasksArray = ArrayHelper::toArray($subtasks, [
            Subtask::class => ['id', 'detail', 'task_id', 'sort_order']
        ]);

        return $this->success($subtasksArray);
    }
    public function actionCreate(){
        $request=\Yii::$app->request;
        $subtask=new Subtask();

        if(!$request->isPost){
            return $this->error( 'متد درخواست معتبر نیست',405);
        }

        $detail=$request->post('detail');
        $task_id=$request->post('task_id');
        $sort_order=$request->post('sort_order');

        $sub_task=new Subtask();
        $sub_task->detail=$detail;

        if ($task_id !== null) {
            $task = Tasks::findOne($task_id);
            if ($task === null) {
                return $this->error('تسک مورد نظر یافت نشد، کجای کاری؟', 404);
            }
        }

        $sub_task->task_id = $task_id;
        if($sort_order!==null){
            $sub_task->sort_order=$sort_order;
        }else{
            if($task_id!==null){
                $max = Subtask::find()->where(['task_id' => $task_id])->max('sort_order');
                $sub_task->sort_order = ($max === null) ? 0 : $max + 1;
            }
        }
        if(!$sub_task->validate()){
            return $this->error('خطای اعتبار سنجی',422,$sub_task->errors);
        }
        if($sub_task->save(false)){
            return $this->success('زیر تسک با موفیت ساخته شد',['sub_task'=>$sub_task]);
        }
        \Yii::error('خطا در ساختن زیر تسک جدید: '.json_encode($sub_task->errors));

        return $this->error('خطا در ساخت زیر وظیفه جدید',500);
    }


    public function actionDelete($id){
        $sub_tasks=Subtask::findOne($id);
        if(empty($sub_tasks)){
            $this->error('زیر وظیفه مورد نظر یافت نشد',404);
        }
        $sub_tasks->deleted_at=time();
        if($sub_tasks->save()){
            return $this->success('زیر وظیه با موفقیت حذف شد'.$id);
        }
        \Yii::error( "خطا در ساخت زیر وظیفه".json_encode($sub_tasks->errors));

        return $this->error('خطا در حذف زیر وظیفه',500);
    }


    public function actionUpdate($id){
        $sub_tasks=Subtask::findOne($id);
        $request=\Yii::$app->request;
        if(empty($sub_tasks)){
            return $this->error('زیر وظیفه مورد نظر یافت نشد',404);
        }



        $data = $request->getBodyParams();
        $sub_tasks->load($data, '');

        if(!$sub_tasks->validate()){
            return $this->error('خطای اعتبار سنجی',422,$sub_tasks->errors);
        }
        if($sub_tasks->save(false)){
            return $this->success('زیروظیفه با موفیت  به روزرسانی شد',['sub_task'=>$sub_tasks]);
        }
        \Yii::error('خطا در  به روزرسانی زیر تسک جدید: '.json_encode($sub_tasks->errors));

        return $this->error('خطا در به روزرسانی زیر تسک '.$id, 500);

    }





}
