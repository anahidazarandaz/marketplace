<?php

namespace hesabro\task\api\modules\v1\controllers;


use hesabro\task\models\Project;
use hesabro\task\api\modules\v1\controllers\BaseApiController;
use hesabro\task\api\modules\v1\controllers\ApiController;
use hesabro\task\models\Taskboard;
use yii\data\Pagination;


class TaskboardController extends BaseApiController
{
    public function actionIndex(string  $name=null,int $project_id=null,bool $is_deleted=false,$limit=20,$page=1)
    {
        $limit = max(1, min(100, $limit));
        $page = max(1, $page);

        $taskbord= Taskboard::find();

        if ($is_deleted) {
            $taskbord->where(['not', ['is_deleted' => null]]);
        } else {
            $taskbord->where(['is_deleted' => null]);
        }

        if ($name !== null) {
            $taskbord->andWhere(['like', 'name', $name]);
        }

        if ($project_id !== null) {
            $project = Project::findOne($project_id);
            if (empty($project)) {
                return $this->error('پروژه مورد نظر وجود ندارد', 422);
            }
            if ($project->deleted_at) {
                return $this->error('پروژه مورد نظر حذف شده است', 422);
            }
            $taskbord->andWhere(['project_id' => $project_id]);
        }

        $count = $taskbord->count();

        $pagination = new Pagination([
            'totalCount' => $count,
            'page' => $page - 1,
            'pageSize' => $limit
        ]);


        $taskBoards =$taskbord->offset($pagination->offset)
            ->limit($pagination->limit)
            ->all();

        $meta = [
            'page' => $page,
            'limit' => $limit,
            'total' => $count,
        ];

        return $this->success($taskBoards, $meta);
    }


    public function actionShow(int $id=null){
        if($id===null){
            return $this->error('id بورد مورد نظر وارد نشده است',500);
        }
        $board=Taskboard::findOne($id);
        if(empty($board)){
            return $this->error("بورد مورد نظر یافت نشد",404);
        }
        return $this->success($board);
    }


    public function actionCreate(){
        $request=\Yii::$app->request;

        if(!$request->isPost){
            return $this->error('متد درخواست معتبر نیست',405);
        }

        $name=$request->post('name');
        $project_id=$request->post('project_id');

        if (empty($project_id)) {
        }

        $project = Project::findOne($project_id);
        if (empty($project)) {
            return $this->error('پروژه مورد نظر وجود ندارد', 422);
        }
        if ($project->deleted_at) {
            return $this->error('پروژه مورد نظر حذف شده است', 422);}
        $task_board=new Taskboard();

        $task_board->name=$name;
        $task_board->project_id=$project_id;


        if(!$task_board->validate()){
            $this->error('خطای اعتبار سنجی',422,$task_board->errors);
        }
        if($task_board->save()){
            return $this->success('بورد جدید با موفیت ساخته شد',['task_bord'=>$task_board]);
        }
        \yii::error("خطا در به ساخت بورد تسک  $id  ".$task_board->errors);
        return $this->error('خطا در ساخت بورد جدید',500,$task_board->errors);

    }

    public function actionDelete($id){
        $task_board=Taskboard::findOne($id);

        if(empty($task_board)){
            return $this->error('بورد مورد نظر یافیت نشد',404);
        }
        $task_board->is_deleted=time();

        if($task_board->save()){
            return  $this->success("بورد $id با موفییت حذف شد  ");
        }
        \yii::error("خطا در به حذف بورد تسک  $id  ".$task_board->errors);
        return $this->error("خطا در حذف بورد  تسک",500);
    }

    public function actionUpdate($id){
        $task_board=Taskboard::findOne($id);
        $request=\Yii::$app->request;

        if(empty($task_board)){
            return $this->error('بورد مورد نظر یافیت نشد',404);
        }

        if(!$request->isPut){
            return $this->error('متد درخواست معتبر نیست',405);
        }
        $data=$request->getBodyParams();

        $task_board->load($data,'');

        if(!$task_board->validate()){
            return $this->error('خطای اعتبار سنجی',422,$task_board->errors);
        }
        if($task_board->save(false)){
            return $this->success('بورد با موفیت به روز رسانی شد',['task_bord'=>$task_board]);
        }
        \yii::error("خطا در به روز رسانی بورد تسک  $id  ".$task_board->errors);
        return $this->error('خطا در به روزرسانی بورد  تسک '.$id, 500);
    }
}
