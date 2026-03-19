<?php

namespace Inventory\controllers;

use Inventory\models\StockMovement;
use Inventory\models\StockMovementSearch;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class StockMovementController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => ['class' => VerbFilter::class, 'actions' => ['delete' => ['POST']]],
            'access' => ['class' => AccessControl::class, 'rules' => [['allow' => true, 'roles' => ['admin', '@']]]],
        ];
    }

    public function actionIndex()
    {
        $searchModel = new StockMovementSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        return $this->render('view', ['model' => $this->findModel($id)]);
    }

    public function actionCreate()
    {
        $model = new StockMovement();
        $model->status = 'pending';
        $model->requested_by = Yii::$app->user->id;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'درخواست جابجایی ثبت شد.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'وضعیت جابجایی بروزرسانی شد.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $model->status = 'cancelled';
        $model->save();

        Yii::$app->session->setFlash('success', 'جابجایی لغو شد.');
        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = StockMovement::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested page does not exist.');
    }
}