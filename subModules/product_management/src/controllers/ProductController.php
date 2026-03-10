<?php
namespace ProductManagement\controllers;

use ProductManagement\models\ProductSearch;
use ProductManagement\models\Product;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\db\ActiveRecord;

class ProductController extends Controller
{
    public function behaviors()
    {
        return ['verbs' => ['class' => VerbFilter::class, 'actions' => ['delete' => ['POST'],],], 'access' => ['class' => AccessControl::class, 'rules' => [['allow' => true, 'roles' => ['admin', '?', '@'],],],],];
    }

    public function actionIndex()
    {
        $searchModel = new ProductSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', ['searchModel' => $searchModel, 'dataProvider' => $dataProvider,]);
    }

    public function actionView($id)
    {
        return $this->render('view', ['model' => $this->findModel($id),]);
    }

    protected function findModel($id)
    {
        $model = Product::find()->where(['id' => $id, 'is_deleted' => 0])->one();
        if ($model !== null) {
            return $model;
        }
        throw new NotFoundHttpException("The requested product doesn't exist.");
    }

    public function actionCreate()
    {
        $model = new Product();
        $model->setScenario('create');

        if ($model->load(yii::$app->request->post()) && $model->validate()) {
            if ($model->save(false)) {
                yii::$app->session->setFlash('success', 'Product created.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('create', ['model' => $model,]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $model->setScenario('update');

        if ($model->load(yii::$app->request->post()) && $model->validate()) {
            if ($model->save(false)) {
                yii::$app->session->setFlash('success', 'Product updated');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('update', ['model' => $model,]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        if ($model->softDelete()) {
            yii::$app->session->setFlash('success', 'Product deleted.');
        } else {
            yii::$app->session->setFlash('error', 'Could not delete product');
        }

        return $this->redirect(['index']);
    }
}