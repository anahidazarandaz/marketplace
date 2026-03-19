<?php

namespace Inventory\controllers;

use Inventory\models\WarehouseLocation;
use Inventory\models\WarehouseLocationSearch;
use Inventory\models\Warehouse;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class WarehouseLocationController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => ['class' => VerbFilter::class, 'actions' => ['delete' => ['POST']]],
            'access' => ['class' => AccessControl::class, 'rules' => [['allow' => true, 'roles' => ['admin', '@']]]],
        ];
    }

    public function actionIndex($warehouse_id)
    {
        $warehouse = Warehouse::findOne($warehouse_id);
        if (!$warehouse) {
            throw new NotFoundHttpException('انبار یافت نشد.');
        }

        $searchModel = new WarehouseLocationSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $warehouse_id);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'warehouse' => $warehouse,
        ]);
    }

    public function actionView($id)
    {
        return $this->render('view', ['model' => $this->findModel($id)]);
    }

    public function actionCreate($warehouse_id)
    {
        $model = new WarehouseLocation();
        $model->warehouse_id = $warehouse_id;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'مکان انبار ایجاد شد.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'مکان انبار بروزرسانی شد.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $warehouseId = $model->warehouse_id;

        $model->delete();
        Yii::$app->session->setFlash('success', 'مکان انبار حذف شد.');
        return $this->redirect(['index', 'warehouse_id' => $warehouseId]);
    }

    protected function findModel($id)
    {
        if (($model = WarehouseLocation::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested page does not exist.');
    }
}