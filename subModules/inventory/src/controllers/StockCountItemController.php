<?php
namespace Inventory\controllers;

use Inventory\models\StockCountItem;
use Inventory\models\StockCountItemSearch;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class StockCountItemController extends Controller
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
        $searchModel = new StockCountItemSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    public function actionCreate()
    {
        $model = new StockCountItem();

        $stockCountId = Yii::$app->request->get('stock_count_id');
        if ($stockCountId) {
            $model->stock_count_id = $stockCountId;
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'آیتم شمارش ثبت شد.');
            return $this->redirect(['view', 'id' => $model->id]);
        }
//        else {
//            $errors = $model->errors;
//            Yii::$app->session->setFlash('error', 'خطا در ذخیره: ' . json_encode($errors));
//        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'آیتم شمارش بروزرسانی شد.');
            return $this->redirect(['view', 'id' => $model->id]);
        }
        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'آیتم شمارش حذف شد.');
        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = StockCountItem::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested page does not exist.');
    }
}