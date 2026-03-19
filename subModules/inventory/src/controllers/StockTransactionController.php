<?php

namespace Inventory\controllers;

use Inventory\models\StockTransaction;
use Inventory\models\StockTransactionSearch;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class StockTransactionController extends Controller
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
        $searchModel = new StockTransactionSearch();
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
        $model = new StockTransaction();

        if ($model->load(Yii::$app->request->post())) {
            $model->created_by = Yii::$app->user->id;
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'تراکنش ثبت شد.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate($id)
    {
        throw new \yii\web\NotFoundHttpException('تراکنش‌های انبار قابلیت ویرایش ندارند.');
    }

    public function actionDelete($id)
    {
        throw new \yii\web\NotFoundHttpException('تراکنش‌های انبار قابل حذف نیستند.');
    }

    protected function findModel($id)
    {
        if (($model = StockTransaction::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested page does not exist.');
    }


}