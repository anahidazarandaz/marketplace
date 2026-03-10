<?php

namespace ProductManagement\controllers;

use ProductManagement\models\AttributeSearch;
use ProductManagement\models\Attribute;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
class AttributeController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class, 'actions' =>
                    [
                        'delete' => ['POST']
                    ]
            ],
            'access' => [
                'class' => AccessControl::class,
                'rules' =>
                    [
                        [
                            'allow' => true,
                            'roles' => ['admin', '@', '?'],
                        ],
                    ],
                ],
            ];
    }

    public function actionIndex()
    {
        $searchModel = new AttributeSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', ['searchModel' => $searchModel, 'dataProvider' => $dataProvider,]);
    }

    public function actionView($id)
    {
        return $this->render('view', ['model' => $this->findModel($id)]);
    }

    protected function findModel($id)
    {
        if (($model = Attribute::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Attribute not found.');
    }

    public function actionCreate()
    {
        $model = new Attribute();
        $model->setScenario('create');

        if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save(false)) {
            Yii::$app->session->setFlash('success', 'Attribute created.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', compact('model'));
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $model->setScenario('update');

        if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save(false)) {
            Yii::$app->session->setFlash('success', 'Attribute updated.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', compact('model'));
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        if ($model->softDelete()) {
            Yii::$app->session->setFlash('success', 'Attribute deleted.');
        } else {
            Yii::$app->session->setFlash('error', 'Could not delete attribute.');
        }
        return $this->redirect(['index']);
    }
}