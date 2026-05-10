<?php

namespace hesabro\task\controllers;


use hesabro\task\models\Taskboard;
use hesabro\task\controllers\BaseApiController;


class BoardtaskController extends \yii\web\Controller
{




    public function actionIndex()
    {
        return $this->render('index');
    }

    public function actionCreate($project_id = null)
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $model = new Taskboard();

        if ($project_id !== null) {
            $model->project_id = $project_id;
        }

        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post(), 'Taskboard')) {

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
