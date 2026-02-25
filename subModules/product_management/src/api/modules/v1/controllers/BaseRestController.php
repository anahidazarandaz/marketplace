<?php

namespace ProductManagement\api\modules\v1\controllers;
use Yii;
use yii\filters\auth\HttpBearerAuth;
use yii\rest\ActiveController;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

class BaseRestController extends ActiveController
{
    public function prepareIndexDataProvider()
    {
//        Yii::info('prepareIndexDataProvider called at: ' . date('Y-m-d H:i:s'), __METHOD__);
//        error_log('prepareIndexDataProvider is running!');

        $modelClass = $this->modelClass;
        $model = new $modelClass();

        $query = $modelClass::find();

        if ($model->getTableSchema()->getColumn('is_deleted') !== null) {
            $query->andWhere(['is_deleted' => 0]);
        }

        return new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSizeLimit' => [1, 100],
                'defaultPageSize' => 20,
            ],
            'sort' => [
                'attributes' => array_keys($model->attributes),
                'defaultOrder' => ['id' => SORT_DESC],
            ],
        ]);
    }

    protected function findModel($id)
    {
        $modelClass = $this->modelClass;
        $model = new $modelClass();

        $condition = ['id' => $id];

        if ($model->getTableSchema()->getColumn('is_deleted') !== null) {
            $condition['is_deleted'] = 0;
        }

        if (($found = $modelClass::findOne($condition)) !== null) {
            return $found;
        }

        throw new NotFoundHttpException("Resource not found.");
    }

    public function actions()
    {
        $actions = parent::actions();

        $actions['index']['prepareDataProvider'] = [$this, 'prepareIndexDataProvider'];

        unset($actions['view'], $actions['create'], $actions['update'], $actions['delete']);

//        unset($actions['view']);
//        unset($actions['create']);
//        unset($actions['update']);
//        unset($actions['delete']);

        return $actions;
    }

    public function actionView($id)
    {
        return $this->findModel($id);
    }

    public function actionCreate()
    {
        $modelClass = $this->modelClass;
        $model = new $modelClass();
        $model->scenario = 'create';

        $model->load(Yii::$app->request->bodyParams, '');

        if ($model->save()) {
            Yii::$app->response->statusCode = 201;
            return $model;
        }

        Yii::$app->response->statusCode = 422;
        return $model->errors;
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $model->scenario = 'update';

        $model->load(Yii::$app->request->bodyParams, '');

        if ($model->save()) {
            return $model;
        }

        Yii::$app->response->statusCode = 422;
        return $model->errors;
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        //hasMethod() vs. method_exists(): hasMethod() includes attached methods by behaviors while method_exists() looks for written methods
        if ($model->hasMethod('softDelete')) {
            if ($model->softDelete()) {
                Yii::$app->response->statusCode = 204;
                return null;
            }
            throw new \yii\web\ServerErrorHttpException('Failed to soft delete the resource.');
        } else {
            if ($model->delete() !== false) {
                Yii::$app->response->statusCode = 204;
                return null;
            }
        }

        throw new \yii\web\ServerErrorHttpException('Failed to delete the resource.');
    }

    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['contentNegotiator']['formats'] = [
            'application/json' => \yii\web\Response::FORMAT_JSON,
//            'application/xml' => \yii\web\Response::FORMAT_XML,
        ];

        $behaviors['access'] = [
            'class' => \yii\filters\AccessControl::class,
            'rules' => [
                ['allow' => true, 'roles' => ['?', '@']],
            ],
        ];

        $behaviors['verbs'] = [
            'class' => \yii\filters\VerbFilter::class,
            'actions' => [
                'index'   => ['GET', 'HEAD'],
                'view'    => ['GET', 'HEAD'],
                'create'  => ['POST'],
                'update'  => ['PUT', 'PATCH'],
                'delete'  => ['DELETE'],
            ],
        ];

//        $behaviors['authenticator'] = [
//           'class' => HttpBearerAuth::class,
//           'except' => ['index', 'view'],
//       ];

        return $behaviors;
    }
}
