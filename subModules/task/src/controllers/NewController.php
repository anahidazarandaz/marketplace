<?php

namespace hesabro\task\controllers;
use  hesabro\task\models\Project;
use yii\web\NotFoundHttpException;


class NewController extends \yii\web\Controller
{
    public function actionIndex()
    {
        $projects=Project::find()->where(['deleted_at'=>null])->all();
        return $this->render('index',['projects'=>$projects]);
     }

     public function actionSet($id){
        \Yii::$app->session->set('project_id',$id);
        return $this->redirect('../show');

     }

    public function actionProject(){
        $session_project_id=\Yii::$app->session->get('project_id');
        if(empty($session_project_id)){
            return $this->redirect("../new");
        }

        $project=Project::findOne($session_project_id);
        return $this->render('detail',['model'=>$project]);
    }

    public function actionDetail($id){

        $project=Project::findOne($id);
        if(!$project){
            throw new \yii\web\NotFoundHttpException();
        }
        return $this->render('detail',['model'=>$project]);
    }



    public function actionUpdate($id){
        $model=Project::findOne($id);

        if(!$model){
            throw new \yii\web\NotFoundHttpException();
        }
        \Yii::$app->session->set('project_id',$id);
        if($this->request->isPost && $model->load($this->request->post()) && $model->save()){
            return $this->redirect('../new/project');
        }

        return $this->render('update', [
            'model' => $model
        ]);
    }


    public function actionDelete($id){
        $model=Project::findOne($id);
        if(!$model){
            throw new \yii\web\NotFoundHttpException("پروژه مورد نظر پیدا نشد");
        }
        $model->deleted_at=time();
        if($model->save(false)){
            return $this->redirect('./index');
        }
        return $this->redirect('detail?id'+$id);
    }


    public function actionCreate(){
        $model=new Project();
        $model->create_at=time();
        $model->owner_id=\Yii::$app->user->identity->id;
        if($this->request->isPost && $model->load($this->request->post()) && $model->save()){
            return $this->redirect( "../new");
        }
        return $this->render('create',['model'=>$model]);
    }

    public function actionUpdateProject(){
        $projects=Project::find()->where(['deleted_at'=>null])->all();
        return $this->render('update_list',['projects'=>$projects]);
    }


}
