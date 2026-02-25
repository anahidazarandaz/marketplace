<?php
namespace app\backend\controllers;

use app\backend\models\CategorySearch;
use common\models\Category;
use yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class CategoryController extends Controller
{
    public function behaviors(){
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['admin'],
                    ],
//                    [
//                        'allow' => true,
//                        'actions' => ['index', 'view'],
//                        'roles' => ['?', '@'] // ? = guest, @ = logged-in
//                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $searchModel = new CategorySearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id){
        return $this->render('view', ['model' => $this->findModel($id)]);
    }

    public function actionCreate(){
        $model = new Category();
        $model->setScenario('create');

        // you could write it like this because save() itself run the validation.
        // if ($model->load(Yii::$app->request->post()) && $model->save()) {}
        // means validate() + save(false) == save()

        if ($model->load(Yii::$app->request->post()) && $model->validate()){
            if ($model->save(false)) {
                Yii::$app->session->setFlash('success', 'Category created.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('create', ['model'=>$model]);
    }

    public function actionUpdate($id){
        $model = $this->findModel($id);
        $model->setScenario('update');

        if ($model->load(Yii::$app->request->post()) && $model->validate()){
            if ($model->save(false)) {
                yii::$app->session->setFlash('success', 'Category updated.');
                return $this->redirect(['view', 'id' => $id]);
            }
        }

        return $this->render('update', ['model'=>$model]);
    }

    public function actionDelete($id){
        $model = $this->findModel($id);

        if ($model->softDelete()){
            yii::$app->session->setFlash('success', 'Category deleted.');
        } else{
            yii::$app->session->setFlash('error', 'Could not delete Category.');
        }

        return $this->redirect(['index']);
    }

    protected function findModel($id){
        $model = Category::findOne($id);
        if ($model !== null){
            return $model;
        }
        throw new NotFoundHttpException("The requested category doesn't exist.");
    }

}