<?php

namespace hesabro\task\api\modules\v1\controllers;


use hesabro\task\models\Project;
use hesabro\task\models\Taskboard;
use hesabro\task\controllers\BaseApiController;
use hesabro\task\models\Tasks;
use hesabro\task\models\Workdesk;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use hesabro\task\models\Taskboard;

class BoardtaskController extends ApiController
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



    public function actionIndex(int $page=1,int $limit=15,$name=null,$project_id=null,$deleted=false,$with_task=false)
    {
        $limit=max(1,min(100,(int) $limit));
        $page=max(1,$page);

        if($with_task){
            $task_board=Taskboard::find()->with('tasks');
        }else{
            $task_board=Taskboard::find();
        }


        if($name!==null){
            $task_board->andWhere(['like', 'name', $name]);
        }

       if($project_id!==null && !Project::find()->where(['project_id'=>$project_id])->exists()){
           return $this->error('پروژه مورد نظر وجود ندارد',400);
       }
       $task_board->andWhere(['is_deleted'=>$deleted]);

       $count=$task_board->count();
       $pagination=new Pagination(['totalCount'=>$count,'pageSize'=>$limit, 'page'=> $page - 1,]);

        $selected_task_board=$task_board->offset($pagination->offset)->limit($pagination->limit)->all();

        $meta=[
            'page'=>$page,
            'limit'=>$limit,
            'total'=>$count
        ];

        return $this->success($selected_task_board,$meta);


    }


    public function actionCreate(){
        $request=\Yii::$app->request;
        $name=$request->post('name');
        $project_id=$request->post('project_id');

        if(empty($name)){
            return $this->error("عنوان بورد نمی تواند خالی باشد",400);
        }

        if(empty($project_id)){
            return $this->error( "لطفن پروژه بورد را انتخاب کنید ",400);
        }

        $task_bord=new Taskboard();

        $task_bord->project_id=$project_id;
        $task_bord->name=$name;

        if($task_bord->save()){
            return $this->success("بورد جدید با اسم $name اضافه شد ");
        }

        return $this->error( "خطا در ساخت پروژه".$name,500);

    }


    public function  actionShow($id){
        $task_board=Taskboard::findOne($id);

        if(empty($task_board)){
            return $this->error('بورد مورد نظر یافت نشد', 404);
        }

        $task=Tasks::find()->where(['board_id'=>$task_board->id])->with('subt');
    }

//    public function actionCreate()
//    {
//        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
//
//        $model = new Taskboard();
//
//        if ($project_id !== null) {
//            $model->project_id = $project_id;
//        }
//
//        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post(), 'Taskboard')) {
//
//            if ($model->save()) {
//                return [
//                    'success' => true,
//                    'data' => $model
//                ];
//            }
//
//            return [
//                'success' => false,
//                'errors' => $model->errors
//            ];
//        }
//
//        return [
//            'success' => false,
//            'message' => 'Invalid request'
//        ];
//    }

}
