<?php

namespace hesabro\task\api\modules\v1\controllers;


use Yii;
use hesabro\task\models\Project;
use hesabro\task\models\Task;
use yii\base\Action;
use hesabro\task\models\Tasks;
use yii\data\Pagination;
use yii\db\Exception;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;
use hesabro\task\api\modules\v1\controllers\BaseApiController;
use hesabro\task\api\modules\v1\controllers\ApiController;
use api\models\User;
use hesabro\task\models\Taskboard;
use yii\filters\VerbFilter;


class TaskController extends  ApiController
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



        public function actionIndex(int $page = 1, int $limit = 15,  int $status = null, int $priority = null, int $assigneeId = null, string $title = null, string $description = null, string $order=null ,int $bord_id=null)
    {
        $sortableFields = [
            'createdAt' => 'created_at',
            'sortOrder' => 'sort_order',
        ];
        $limit = min(max(1, $limit), 100);
        $page = max(1, $page);
        $tasks = Tasks::find();


        if ($order !== null) {
            if (str_starts_with($order, '-')) {
                $dir = SORT_DESC;
                $order = substr($order, 1);
            } else {
                $dir = SORT_ASC;
            }
            if (!array_key_exists($order, $sortableFields)) {
                return $this->error('کلید جستجو نامعتبر است ', 400);
            }
            if ($order == 'createdAt') {
                $tasks->orderBy(['created_at' => $dir]);
            } else {
                $tasks->orderBy(['sort_order' => $dir]);
            }
        } else {
            $tasks->orderBy(['sort_order' => SORT_ASC]);
        }

        if ($status !== null) {
            if (!in_array((int) $status, Tasks::Statuse, true)) {
                return $this->error(' وضعیت  نا معتبر است', 400);
            }
            $tasks->andWhere(['status' => $status]);
        }else{
            $tasks->andWhere(['status'=>Tasks::STATUS_ASSIGABLE]);
        }
        if ($priority !== null) {
            if (!in_array((int) $priority, Tasks::PRIORITIES, true)) {
                return $this->error('الویت نامعتبر است', 400);
            }
            $tasks->andWhere(['priority' => $priority]);
        }
        if ($assigneeId !== null) {
            $selected_user = User::findOne($assigneeId);
            if (empty($selected_user)) {
                return $this->error('کاربر مورد نظر یافت نشد', 404);
            }
            if ($selected_user->status === User::STATUS_DEACTIVE) {
                return $this->error('حساب کاربری کاربر غیر فعال شده است ', 400);

            }
            $tasks->andWhere(['assignee_id' => $assigneeId]);
        }

        if ($title !== null) {
            $tasks->andWhere(['like', 'title', $title]);
        }

        if ($description !== null) {
            $tasks->andWhere(['like', 'description', $description]);
        }
        if($bord_id!==null){
            $task_board=Taskboard::findOne($bord_id);
            if(empty($task_boards)){
                return $this->error('بورد مورد نضر وجود ندازد');
            }
            if($task_board->is_deleted!==null){
                return $this->error('بورد مورد نظر حذف شده است');
            }
            $tasks->andWhere(['board_id'=>$bord_id]);
        }
        $count = $tasks->count();
        $pagination = new Pagination(['totalCount' => $count, 'pageSize' => $limit, 'page' => $page]);
        $page_tasks =$tasks->with('subtasks')->offset($pagination->offset)->limit($pagination->limit)->all();
        $meta = [
            'page' => $page,
            'limit' => $limit,
            'total' => $count
        ];
        $page_tasks = ArrayHelper::toArray($page_tasks, [Tasks::class => ['id', 'title', 'description', 'priority', 'status', 'tag_json','subtasks']]);
        return $this->success($page_tasks, $meta);
    }


    public function actionShow($id)
    {
        $task = Tasks::find()->where(['id' => $id])->with('subtasks')->one();
        $meta=[];
        if ($task === null) {
            return $this->error('تسک مورد نظر یافت نشد', 404);
        }
        $task_user=User::findOne(['id' => $task->assignee_id]);
        if($task_user!==null){
            if ($task_user->status) {
                $user_status = 'active';
            } else {
                $user_status = 'deactive';
            }
            $meta["user status"]=$user_status;
        }

        $task_user = ArrayHelper::toArray($task_user, [User::class => ['full_name', 'email', 'avatar_url', 'phone']]);
        if (empty($task)) {
            return $this->error('تسک مورد نظر یافت نشد', 404);
        } else {
            if ($task->status) {
                $task_status = 'assigiable';
                $meta["task status"]=$task_status;
            } else {
                $task_status = 'not assigiable';
                $meta["task status"]=$task_status;

            }
            $task = ArrayHelper::toArray($task, [Tasks::class => ['id', 'title', 'description', 'priority', 'status', 'tag_json', 'sort_order','subtasks']]);
            return $this->success($task,$meta);
        }

    }


    //   **** postman test ****

    public function actionDelete($id)
    {
        $task = Tasks::findOne($id);
        if (empty($task)) {
            return $this->error('تسک مورد نظر یافت نشد',404);
        }
        $task->status= Tasks::STATUS_NOT_ASSIGABLE;
        if ($task->save()) {
            return $this->success('تسک ' . $id . 'با موفیت حذف شد');
        } else {
            \Yii::error("خطا در حذف کردن تسک $task->errors");
            return $this->error('خطا در حذف تسک ها',400);
        }
    }


    public function actionUpdate($id)
    {
        $request = \Yii::$app->request;

        $task=Tasks::findOne($id);

        if (empty($task)) {
            return $this->error('تسک مورد نظر یافت نشد', 404);
        }
        if (!$request->isPut) {
            return $this->error('متد درخواست باید از نوع put باشد', 405);
        }

        $data = $request->getBodyParams();
        $task->load($data,'');
        if(!$task->validate()){
            return $this->error('خطای اعتبار سنجی',422,$task->errors);
        }
        if($task->save(false)){
            return $this->success("تسک $id با موفقیت به روزرسانی شد ",[$task]);
        }
        \Yii::error("خطا در به روزرسانی تسک ".json_encode($task->errors));
        return $this->error("خطا در به روز رسانی تسک",500);

    }




    public function actionCreate()
    {
        $request = \Yii::$app->request;

        if (!$request->isPost) {
            return $this->error('متد درخواست معتبر نیست',405);
        }

        $title=$request->post('title');
        $description = $request->post('description');
        $board_id = $request->post('board_id');
        $status = $request->post('status');
        $priority = $request->post('priority');
        $assignee_id = $request->post('assignee_id');
        $due_date = $request->post('due_date');

        if (empty($title)) {
            return $this->error('عنوان تسک نمی تواند خالی باشد',422);
        }

        if (empty($description)) {
            return $this->error('توضیحات تسک نمی تواند خالی باشد',422);
        }

        if ($board_id === null || !is_numeric($board_id)) {
            return $this->error('بورد تسک معتبر نیست',422);
        }

        $board = Taskboard::findOne((int)$board_id);

        if (!$board) {
            return $this->error('بورد مورد نظر وجود ندارد',404);
        }


        if ($status !== null && !in_array((int)$status, Tasks::Statuse, true)) {
            return $this->error('وضعیت تسک معتبر نیست',422);
        }

        if ($priority !== null && !in_array((int)$priority, Tasks::PRIORITIES, true)) {
            return $this->error('اولویت تسک معتبر نیست',422);
        }

        $user = null;

        if (!empty($assignee_id)) {
            $user = User::findOne((int)$assignee_id);

            if (!$user) {
                return $this->error('کاربر مورد نظر وجود ندارد',404);
            }
        }

        $max_sort = Tasks::find()
            ->where(['board_id'=>$board->id])
            ->max('sort_order');

        $task = new Tasks();
        $task->title = $title;
        $task->description = $description;
        $task->board_id = $board->id;
        $task->status = (int)$status;
        $task->priority = (int)$priority;
        $task->sort_order = $max_sort !== null ? (int)$max_sort + 1 : 1;
        $task->created_at = time();

        if ($user) {
            $task->assignee_id = $user->id;
        }


        if (!empty($due_date)) {
            if (!is_numeric($due_date)) {
                return $this->error('مهلت انجام باید عددی باشد',422);
            }
            $task->due_date = (int)$due_date;
        }

        if ($task->save()) {

            $meta = [];

            if ($user) {
                $meta['user'] = ArrayHelper::toArray(
                    $user,
                    [User::class=>['id','full_name','email','role','status','avatar_url']]
                );
            }

            $meta['total_task'] = Tasks::find()
                ->where(['board_id'=>$board->id])
                ->count();

            $meta['task_status'] = $task->status === 1 ? "not assignable" : "assignable";

            $task = ArrayHelper::toArray(
                $task,
                [Tasks::class=>['id','title','description','priority','status','sort_order','board_id']]
            );

            return $this->success($task,$meta);
        }

        \Yii::error('خطا در ساختن تسک جدید: '.json_encode($task->errors));

        return $this->error('خطایی رخ داده',500,$task->errors);
    }


    public function actionOrder($id) {
        $request = \Yii::$app->request;

        if (!$request->isPatch) {
            return $this->error('متد رخواست معتبر نیست', 405);
        }

        $task = Tasks::findOne($id);
        if (empty($task)) {
            return $this->error("تسک مورد نظر پیدا نشد", 404);
        }

        $order = $request->getBodyParam('sort_order');
        if ($order === null) {
            return $this->error('ترتیب جدید تسک ارسال نشده است', 422);
        }
        if (!is_numeric($order)) {
            return $this->error('ترتیب باید از نوع عددی باشد', 422);
        }

        $transaction = \yii::$app->db->beginTransaction();
        try {
            $selected_task= Tasks::find()->where(['board_id'=>$task->board_id])->andWhere(['>=', 'sort_order', $order])->andWhere(['!=', 'id', $task->id])->orderBy(['sort_order' => SORT_DESC])->all();
            foreach ($selected_task as $t) {
                $t->sort_order += 1;
                if (!$t->save(false)) {
                    $transaction->rollBack();
                    return $this->error(implode(', ', $t->errors), 500);
                }
            }
            $task->sort_order = (int)$order;
            if ($task->save(false)) {
                $transaction->commit();
                return $this->success('تسک مورد نظر ترتیب جدید را گرفت ' . $order, ['task' => $task]);
            } else {
                $transaction->rollBack();
                return $this->error(implode(', ', $task->errors), 500);
            }
        } catch (\Exception $e) {
            $transaction->rollBack();
            return $this->error('خطا در به روز رسانی تسک جدید: ' . $e->getMessage(), 500);
        }
    }



    public function actionBoardTask(){

        $tasks = Taskboard::find()
            ->with(['assignableTasks.subtasks'])
            ->all();

        return $this->success($tasks);
    }



}









