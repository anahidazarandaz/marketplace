<?php
namespace api\modules\v1\controllers;

use yii;
use yii\rest\ActiveController;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;
use common\models\Product;

class ProductController extends ActiveController
{
    public $modelClass = Product::class;

    public $serializer = [
        'class' => 'yii\rest\Serializer',
        'collectionEnvelope' => 'items',
    ];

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
                [
                    'allow' => true,
                    'roles' => ['?', '@'],
                ],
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

//       $behaviors['authenticator'] = [
//           'class' => HttpBearerAuth::class,
//           'except' => ['test', 'index', 'view'],
//       ];

        return $behaviors;
    }

    public function actions()
    {
        $actions = parent::actions();

        $actions['index']['prepareDataProvider'] = [$this, 'prepareIndexDataProvider'];

        unset($actions['view']);
        unset($actions['create']);
        unset($actions['update']);
        unset($actions['delete']);

        return $actions;
    }

    public function prepareIndexDataProvider()
    {
//        Yii::info('prepareIndexDataProvider called at: ' . date('Y-m-d H:i:s'), __METHOD__);
//        error_log('prepareIndexDataProvider is running!');

        $query = Product::find()->where(['is_deleted' => 0]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSizeLimit' => [1, 100],
                'defaultPageSize' => 20,
            ],
            'sort' => [
                'attributes' => [
                    'id',
                    'name',
                    'slug',
                    'status',
                    'created_at',
                ],
                'defaultOrder' => ['id' => SORT_DESC],
            ],
        ]);

        return $dataProvider;
    }

    protected function findModel($id)
    {
        $model = Product::findOne(['id' => $id, 'is_deleted' => 0]);
//        $model = Product::find()->where(['id' => $id, 'is_deleted' => false])->one();

        if ($model !== null) {
            return $model;
        }

        throw new NotFoundHttpException("Product with ID $id not found.");
    }

    public function actionView($id)
    {
        $model = $this->findModel($id);
        return $model;
    }

    public function actionCreate()
    {
        $model = new Product();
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

        if ($model->softDelete()) {
            Yii::$app->response->statusCode = 204;
            return null;
        }

        throw new \yii\web\ServerErrorHttpException('Failed to delete product.');
    }
}