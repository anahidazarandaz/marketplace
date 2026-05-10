<?php

namespace hesabro\task\api\modules\v1\controllers;


use Cassandra\Exception\ValidationException;
use hesabro\task\api\modules\v1\controllers\ApiController;
use hesabro\task\models\Project;
use hesabro\task\models\Task;
use backend\models\User;
use yii\data\Pagination;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use hesabro\task\models\Workdesk;


class ProjectController extends ApiController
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

    public function actionIndex(int $page = 1, int $limit = 20, string $title = null, string $description = null, string $sort = null, int $owner_id = null)
    {
        $limit = min(max(1, $limit), 100);
        $page = max(1, $page);

        $query = Project::find()->select(['id', 'title', 'description'])->asArray();

        $sortableFields = [
            'createdAt' => 'create_at',
        ];


        if ($title !== null) {
            $query->andWhere(['like', 'title', $title]);
        }

        if ($description !== null) {
            $query->andWhere(['like', 'description', $description]);
        }

        if ($owner_id !== null) {
            if (!is_numeric($owner_id)) {
                return $this->error('id کاربر باید از نوع عددی باشد', 422);
            }
            $user = User::findOne((int)$owner_id);
            if (empty($user)) {
                return $this->error('کاربر مورد نظر وجود ندارد', 422);
            }
            $query->andWhere(['owner_id' => $owner_id]);
        }


        if ($sort !== null) {
            if (str_starts_with($sort, '-')) {
                $dir = SORT_DESC;
                $sort = substr($sort, 1);
            } else {
                $dir = SORT_ASC;
            }
            if (!array_key_exists($sort, $sortableFields)) {
                return $this->error('کلید مرتب سازی معتبر نیست', 422);
            }
            $query->orderBy([$sortableFields[$sort] => $dir]);
        } else {
            $query->orderBy(['id' => SORT_DESC]);
        }

        $total = $query->count();

        $pagination = new Pagination([
            'totalCount' => $total,
            'pageSize'   => $limit,
            'page'       => $page - 1,
        ]);

        $projects = $query->offset($pagination->offset)
            ->limit($pagination->limit)
            ->all();

        $meta = [
            'page'           => $page,
            'limit'          => $limit,
            'total_projects' => $total,
        ];

        $projects=ArrayHelper::toArray(
            $projects,
            [Project::class=>['id','title','description']]
        );
        return $this->success($projects, $meta);
    }

    public function actionCreate(){
        $request=\Yii::$app->request;
        $project=new Project();

        $title=$request->post('title');
        $description=$project->description=$request->post('description');
        $owner_id=$request->post('owner_id');
        $work_desk=$request->post('work_desk');
        $project->description=$request->post('description');

        try{
            $project->title=$title;
            $project->description=$description;
            $project->owner_id=$owner_id;
            $project->work_desk_id=$work_desk;
            $project->create_at=time();
            $project->save();
            $project=ArrayHelper::toArray($project,[$project::class=>['title','description']]);

            $meta=[
                'project'=>$project,

            ];
            if($owner_id){
                $meta['project_owner']=ArrayHelper::toArray($owner_id,[
                    User::class => [
                        'id', 'username', 'email', 'role', 'status',
                    ]
                ]);
            }

            if($work_desk){
                $meta['work_desk']=ArrayHelper::toArray($work_desk,[
                    Workdesk::class => [
                        'title','description'
                    ]
                ]);
            }
            return $this->success('پروژه جدید با موفقیت ساخته شد',$meta);
        }catch (ValidationException $e){
            return $this->error ("خطا در ساخت پروژه جدید",400,$project->errors);
        }catch (\Exception $e){
            Yii::error("خطا در ساخت کاربر با نام کاربری $title: " . json_encode($project->errors));
            return $this->error("خطا در ساخت کاربر جدید ". json_encode($project->errors),500);
        }



    }

    public function actionShow(int $id=null){
        if($id===null){
            return $this->error('id پروژه مورد نظر وارد نشده است',500);
        }
        $project=Project::findOne($id);
        if(empty($project)){
            return $this->error('پروژه مورد نظر یافت نشد',404);
        }
        return $this->success($project);
    }

    public function actionDelete($id=null){
        if($id===null){
            return $this->error('id پروژه مورد نظر وارد نشده است',500);
        }
        $project=Project::findOne($id);
        if(empty($project)){
            return $this->error('پروژه مورد نظر یافت نشد',404);
        }
        $project->deleted_at=time();
        if($project->save()){
            return $this->success('پروژه با موفیت حذف شد');
        }

        \yii::error("خطا در  حذف پروژه با عنوان '$name': " . json_encode($project->errors));
        return $this->error('خطا در حذف پروژه',400);
    }

    public function actionUpdate($id=null){
        $request=\Yii::$app->request;
        $project=Project::findOne($id);


        if($id===null){
            return $this->error('id پروژه مورد نظر واد نشده است');
        }
        $data=$request->getBodyParams();

        $project->load($data,'');

        if(!$project->validate()){
            return $this->error('خطای اعتبار سنجی',422,$project->errors);
        }
        if($project->save(false)){
            $project=ArrayHelper::toArray($project,[$project::class=>['title','description','owner_id','work_desk_id']]);

        }
        \yii::error("خطا در به روزرسانی پروژه با عنوان $project->title " . json_encode($project->errors));
        return $this->error(" خطا در به روز رسانی پروژه  $project->title  ",500);
    }
}
