<?php

namespace hesabro\task\api\modules\v1\controllers;


use common\models\User;
use hesabro\task\models\Project;
use hesabro\task\models\Subtask;
use hesabro\task\models\Taskboard;
use hesabro\task\controllers\BaseApiController;
use hesabro\task\models\Tasks;
use hesabro\task\models\Workdesk;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\data\Pagination;
use yii\helpers\ArrayHelper;


use function Symfony\Component\Translation\t;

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



    public function actionIndex(int $page=1,int $limit=15,$name=null,$project_id=null,$deleted=false,$with_task=null)
    {
        $limit=max(1,min(100,(int) $limit));
        $page=max(1,$page);


        if($with_task){
            $task_board = Taskboard::find()->with('tasks.subtasks');
           }else{
            $task_board=Taskboard::find();
        }


        if($name!==null){
            $task_board->andWhere(['like', 'name', $name]);
        }

       if($project_id!==null && !Project::find()->where(['id'=>$project_id])->exists()){
           return $this->error('پروژه مورد نظر وجود ندارد',400);
       }

       if($project_id!==null){
           $task_board->andWhere(['project_id'=>$project_id]);

       }

//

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
        \yii::error("خطا در ساخت بورد".$name.json_encode($task_bord->errors));

        return $this->error( "خطا در ساخت پروژه".$name,500);

    }


    public function  actionShow($id){
        $task_board=Taskboard::findOne($id);

        if(empty($task_board)){
            return $this->error('بورد مورد نظر یافت نشد', 404);
        }

        $task=Tasks::find()->where(['board_id'=>$task_board->id])->with('subtasks')->all();

        $seleted_task=ArrayHelper::toArray($task,[
            Tasks::class => [
                'id', 'title', 'description', 'assignee_id', 'project_id','done','board_id','status','subtasks'
            ]
        ]);
        return $this->success([
            'task_board'=>$seleted_task,
            'task'=>$seleted_task
        ]);
    }


    public function actionDelete($id){
        $task_board=Taskboard::findOne($id);

        if(empty($task_board)){
            return $this->error("بورد مورد نظر یافت نشد");
        }

        $task_board->is_deleted=time();

        if($task_board->save()){
            return $this->success('بورد با موقیت جدید اضافه شد');
        }else{
            \yii::error("خطا در به روزرسانی بورد".json_encode($task_bord->errors));
            return $this->error("خطا در حذف بورد ",500);

        }
    }



    public function actionUpdate($id){
        $task_board=Taskboard::findOne($id);
        $request=\yii::$app->request;


        if(empty($task_board)){
            return $this->error('بورد مورد نظر یافت نشد',404);
        }


        $data=$request->getBodyParams();
        $task_board->load($data,'');
        if(!$task_board->validate()){
            \Yii::error('خطا در به روزرسانی بورد'.json_encode($user->errors));
            return $this->error('خطای اعتبار سنجی',422,$user->errors);
        }

        if($task_board->save(false)){
            return $this->success('کاربر با موقیت به روز رسانی شد');
        }
        \yii::error("خطا در به روز رسانی بورد  $id  ".$user->errors);
        return $this->error("خطا در به روز رسانی بورد  $id  ",500);

    }


}
