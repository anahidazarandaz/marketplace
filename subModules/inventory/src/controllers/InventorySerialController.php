<?php

namespace Inventory\controllers;

use Inventory\models\InventorySerial;
use Inventory\models\InventorySerialSearch;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class InventorySerialController extends Controller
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
        $searchModel = new InventorySerialSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        $model = $this->findModel($id);

        if ($model->is_deleted) {
            Yii::$app->session->setFlash('error', 'امکان ویرایش آیتم‌های حذف شده وجود ندارد.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('view', ['model' => $model]);
    }

    public function actionCreate()
    {
        $model = new InventorySerial();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'شماره سریال ثبت شد.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->is_deleted) {
            Yii::$app->session->setFlash('error', 'امکان ویرایش آیتم‌های حذف شده وجود ندارد.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        if ($model->load(Yii::$app->request->post()))
        {
            try {
                if ($model->save()) {
                    Yii::$app->session->setFlash('success', 'اطلاعات سریال بروزرسانی شد.');
                    return $this->redirect(['view', 'id' => $model->id]);
                }
            } catch (\Exception $e) {
                Yii::$app->session->setFlash('error', 'خطایی رخ داد: ' . $e->getMessage());
            }
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $model->is_deleted = true;
        if ($model->save(false)) {
            Yii::$app->session->setFlash('success', 'سریال حذف شد.');
        } else {
            Yii::$app->session->setFlash('error', 'خطا در حذف.');
        }
        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = InventorySerial::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested page does not exist.');
    }
}