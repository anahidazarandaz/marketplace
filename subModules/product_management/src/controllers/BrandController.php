<?php

namespace ProductManagement\controllers;

use ProductManagement\models\BrandSearch;
use ProductManagement\models\Brand;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class BrandController extends Controller
{
    public function behaviors()
    {
        return ['verbs' => ['class' => VerbFilter::class, 'actions' => ['delete' => ['POST']]], 'access' => ['class' => AccessControl::class, 'rules' => [['allow' => true, 'roles' => ['admin', '@', '?']]]],];
    }

    public function actionIndex()
    {
        $searchModel = new BrandSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        return $this->render('index', compact('searchModel', 'dataProvider'));
    }

    public function actionView($id)
    {
        return $this->render('view', ['model' => $this->findModel($id)]);
    }

    protected function findModel($id)
    {
        if (($model = Brand::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Brand not found.');
    }

    public function actionCreate()
    {
        $model = new Brand();
        $model->setScenario('create');

        if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save(false)) {
            Yii::$app->session->setFlash('success', 'Brand created.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', compact('model'));
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $model->setScenario('update');

        if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save(false)) {
            Yii::$app->session->setFlash('success', 'Brand updated.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', compact('model'));
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        if ($model->softDelete()) {
            Yii::$app->session->setFlash('success', 'Brand deleted.');
        } else {
            Yii::$app->session->setFlash('error', 'Could not delete brand.');
        }
        return $this->redirect(['index']);
    }
}