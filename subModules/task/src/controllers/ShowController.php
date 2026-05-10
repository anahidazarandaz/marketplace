<?php

namespace hesabro\task\controllers;

use hesabro\task\models\Task;
use hesabro\task\models\Tasks;
use hesabro\task\models\Token;
use common\models\User;
use yii\base\Action;
use yii\data\ActiveDataProvider;
use yii\db\Exception;
use yii\filters\AccessControl;
use yii\helpers\Json;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use hesabro\task\models\Subtask;
use yii\web\Response;
use hesabro\task\models\Taskboard;
use hesabro\task\models\TaskSearch;

/**
 * ShowController implements the CRUD actions for Task model.
 */
class ShowController extends Controller
{
    /**
     * @inheritDoc
     */

    public $defaultAction = 'show';

    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [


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


    /**
     * Lists all Task models.
     *
     * @return string
     */
    public function actionShow()
    {
        $session_project_id = \Yii::$app->session->get('project_id');
        if (empty($session_project_id)) {
            return $this->redirect("../task/new");
        }
        $boards = Taskboard::find()->where(['project_id' => (int)$session_project_id])->andWhere(['is_deleted'=>null])->all();
        return $this->render('new', ['boards' => $boards, 'project_id' => $session_project_id]);
    }


    /**
     * Displays a single Task model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Task model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate($board_id = null)
    {

        $session_project_id = \Yii::$app->session->get('project_id');
        if (empty($session_project_id)) {
            return $this->redirect("../new");
        }
        $model = new Tasks();
        if ($board_id !== null) {
            $model->board_id = $board_id;
        }
        if ($this->request->isPost) {
            $model->created_at = time();
//            $model->created_by = \Yii::$app->user->identity->id;
            $model->status = Tasks::STATUS_ASSIGABLE;
            $max_sort = Tasks::find()->max('sort_order');
            $model->sort_order = $max_sort + 1;
            $model->created_by = \Yii::$app->user->identity->id;
            $model->project_id = $session_project_id;
            $due_date = $this->request->post('due-date');
            if (!empty($due_date)) {
                $model->due_date = strtotime($due_date);
            }
            $filtered = array_filter(array_keys($this->request->post()), function ($key) {
                return strpos($key, 'subtask_') === 0;
            });
            ksort($filtered);

            if ($model->load($this->request->post()) && $model->save()) {
                foreach ($filtered as $key) {
                    $sub_task = new Subtask();
                    $sub_task->detail = $this->request->post($key);
                    $sub_task->task_id = $model->id;
                    if (!$sub_task->save()) {
                        $model->loadDefaultValues();

                    }
                }
                return $this->redirect(['show']);

//                return $this->redirect(['view', 'id' => $model->id]);

            }
        } else {
            $model->loadDefaultValues();


        }
//        Token::find()->where()->one()
        return $this->render("create", [
            'model' => $model, 'board_id' => $board_id
        ]);
    }

    /**
     * Updates an existing Task model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $sub_tasks = Subtask::find()->where(['task_id' => $id])->all();

        if ($this->request->isPost && $model->load($this->request->post())) {
            $model->updated_at = time();
            $updated = true;
            $filtered = array_filter(array_keys($this->request->post()), function ($key) {
                return strpos($key, 'subtask_') === 0;
            });
//            $filtered= $this->request->post('subtask', []);

            ksort($filtered);
            $transaction = \Yii::$app->db->beginTransaction();
            Subtask::deleteAll(['task_id' => $id]);
            try {
                foreach ($filtered as $key) {
                    $sub_task = new Subtask();
                    $sub_task->detail = $this->request->post($key);
                    if (empty($this->request->post($key))) {
                        continue;
                    }
                    $sub_task->task_id = $model->id;
                    if (!$sub_task->save()) {
                        throw new Exception('خطا در ذخیره سازی زیر وظایف');

                    }
                }
            } catch (\Exception $e) {
                $updated = false;
            }
            if ($updated === true) {
                $transaction->commit();
            } else {
                $transaction->rollBack();
            }

            if ($model->save() && $updated) {
                return $this->redirect(['show']);
            }
        }

        return $this->render('update', [
            'model' => $model,
            'sub_tasks' => $sub_tasks
        ]);
    }

    /**
     * Deletes an existing Task model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $model->status = Tasks::STATUS_NOT_ASSIGABLE;
        if ($model->save()) {
            return $this->redirect($this->request->referrer);
//            return $this->redirect(['show']);

        }
    }

    /**
     * Finds the Task model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Task the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Tasks::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

//    public function actionUser(){
//        $user=\Yii::$app->user->identity;
//        $user_id=(int) $user->id;
//
//        $tasks=Tasks::find()->where(['assignee_id'=>$user_id,'status'=>Tasks::STATUS_ASSIGABLE])->all();
//        return $this->render('user_tasks',['tasks'=>$tasks]);
//    }
    public function actionUser()
    {
        $user = \Yii::$app->user->identity;
        $tasksSearch = new TaskSearch();
        $dataProvider = $tasksSearch->search(\Yii::$app->request->queryParams, $user->id);
        return $this->render('user_tasks', ['tasks' => $dataProvider, 'searchModel' => $tasksSearch]);
    }

    public function actionUpdateStatus($id, $checked = true)
    {
        \Yii::$app->response->format = Response::FORMAT_JSON;
        $sub_task = Subtask::findOne($id);
        if ($checked === true) {
            $sub_task->done = time();
            if ($sub_task->save()) {
                return ['success' => true];
            }
            return ['success' => false];
        } else {
            $sub_task->done = null;
            if ($sub_task->save()) {
                return ['success' => true];
            }
            return ['success' => false];
        }

    }


    public function actionDoneTask($id)
    {
        $task = Tasks::findOne($id);

        if (empty($task)) {
            return ['success' => false, 'message' => $task->getErrors()];
        }
        \Yii::$app->response->format = Response::FORMAT_JSON;
        $tranaction = \Yii::$app->db->beginTransaction();
        try {
            $task->done = time();
            if (!$task->save()) {
                return ['success' => false, 'message' => $task->getErrors()];
            }
            $subtasks = Subtask::updateAll(['done' => time()], ['task_id' => $task->id]);
            $tranaction->commit();
            return ['success' => true];

        } catch (\Exception $e) {
            $tranaction->rollBack();
            return ['success' => true];

        }

    }


    public function actionOnTask($id)
    {
        $task = Tasks::findOne($id);

        if (empty($task)) {
            return ['success' => false, 'message' => $task->getErrors()];
        }
        \Yii::$app->response->format = Response::FORMAT_JSON;
        $tranaction = \Yii::$app->db->beginTransaction();
        try {
            $task->done = null;
            if (!$task->save()) {
                return ['success' => false, 'message' => $task->getErrors()];
            }
            $subtasks = Subtask::updateAll(['done' => null], ['task_id' => $task->id]);
            $tranaction->commit();
            return ['success' => true];

        } catch (\Exception $e) {
            $tranaction->rollBack();
            return ['success' => true];

        }

    }

    public function actionBoard()
    {
         \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $project_id = \Yii::$app->session->get('project_id');

        if (empty($project_id)) {
             return ['success' => false, 'message' => 'Project ID is empty'];
        }

        $model = new Taskboard();
        $model->project_id = $project_id;

        if (\Yii::$app->request->isPost) {
            $model->load(\Yii::$app->request->post());

            if ($model->save()) {
                return [
                    'success' => true,
                    'data' => $model
                ];
            }

            return [
                'success' => false,
                'errors' => $model->errors
            ];
        }

        return [
            'success' => false,
            'message' => 'Invalid request'
        ];
    }




}
