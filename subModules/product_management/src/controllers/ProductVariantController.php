<?php

namespace ProductManagement\controllers;

use ProductManagement\models\ProductVariantSearch;
use ProductManagement\models\ProductVariant;
use yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class ProductVariantController extends Controller
{
    public function behaviors()
    {
        return ['verbs' => ['class' => VerbFilter::class, 'actions' => ['delete' => ['POST'],],], 'access' => ['class' => AccessControl::class, 'rules' => [['allow' => true, 'roles' => ['admin', '@', '?'],],],],];
    }

    public function actionIndex()
    {
        $searchModel = new ProductVariantSearch();
        $dataProvider = $searchModel->search(yii::$app->request->queryParams);

        return $this->render('index', ['searchModel' => $searchModel, 'dataProvider' => $dataProvider,]);
    }

    public function actionView($id)
    {
        return $this->render('view', ['model' => $this->findModel($id),]);
    }

    protected function findModel($id)
    {
        $model = ProductVariant::find()->where(['id' => $id, 'is_deleted' => 0])->one();
        if ($model !== null) {
            return $model;
        }
//        if ($model = Productvariant::findOne($id) !== null) {
//            return $model;
//        }
        throw new NotFoundHttpException("The requested product variant doesn't exist.");
    }

    public function actionCreate()
    {
        $model = new ProductVariant();
        $model->setScenario('create');

        if ($model->load(yii::$app->request->post()) && $model->validate()) {
            if ($model->save(false)) {
                yii::$app->session->setFlash('success', 'Product Variant created.');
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
                yii::$app->session->setFlash('success', 'Product Variant updated.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('update', ['model' => $model,]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        if ($model->softDelete()) {
            yii::$app->session->setFlash('success', 'Product Variant deleted.');
        } else {
            yii::$app->session->setFlash('error', 'Could not delete product variant.');
        }

        return $this->redirect(['index']);
    }

}