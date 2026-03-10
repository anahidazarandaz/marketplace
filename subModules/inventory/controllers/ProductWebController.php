<?php
namespace inventory\controllers;

use yii;
use yii\web\Controller;
use inventory\models\Product;
use inventory\models\Transaction;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

class ProductWebController extends Controller
{
    public $viewPath;

    public function init()
    {
        parent::init();
        // Point to product folder (not products)
        $this->viewPath = dirname(__DIR__) . '/views/product';
    }

    public function beforeAction($action)
    {
        // force HTML output for all actions
        \Yii::$app->response->format = \yii\web\Response::FORMAT_HTML;
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Product::find(),
            'pagination' => ['pageSize' => 20],
        ]);
        return $this->render('index', ['dataProvider' => $dataProvider]);
    }
    public function actionView($id)
    {
        $model = $this->findModel($id);

        // Get inventory for this product
        $inventory = \inventory\models\Inventory::findOne(['product_id' => $id]);

        // If you want to always have an inventory object (optional)
        if (!$inventory) {
            $inventory = new \inventory\models\Inventory();
            $inventory->product_id = $id;
            $inventory->total_quantity = 0;
            $inventory->reserved_quantity = 0;
            $inventory->save(false);
        }

        return $this->render('view', [
            'model' => $model,
            'inventory' => $inventory,
        ]);
    }

    public function actionCreate()
    {
        $model = new Product();
        if ($model->load(\Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }
        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        if ($model->load(\Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }
        return $this->render('update', ['model' => $model]);
    }

    protected function findModel($id)
    {
        if (($model = Product::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Product not found.');
    }
    public function actionTransaction($product_id)
    {
        $product = $this->findModel($product_id);

        // Create data provider for transactions of this product
        $query = $product->getTransactions()->orderBy(['created_at' => SORT_DESC]);
        $dataProvider = new \yii\data\ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 10],
        ]);

        // Render transaction.php inside product-web folder
        return $this->render('transaction', [
            'dataProvider' => $dataProvider,
            'product' => $product,
        ]);
    }

}