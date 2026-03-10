<?php

namespace inventory\controllers;

use yii\rest\ActiveController;
use yii\web\Response;

class ProductController extends ActiveController
{
    public $modelClass = 'inventory\models\Product';

    public function actions()
    {
        $actions = parent::actions();

        // disable defualt create
        unset($actions['create']);
        return $actions;
    }

    public function actionCreate()
    {
        $product = new \inventory\models\Product();
        $product->load(\Yii::$app->request->post(), '');

        if (!$product->save()) {
            \Yii::$app->response->statusCode = 422;
            return $product->errors;
        }

        // create new inventory row in db
        $inventory = new \inventory\models\Inventory([
            'product_id' => $product->id,
            'warehouse_id' => 1,
            'total_quantity' => 0,
            'reserved_quantity' => 0,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        if (!$inventory->save()) {
            // if inventory fails rollsback
            \Yii::$app->response->statusCode = 500;
            return ['error' => 'Failed to create inventory row'];
        }

        return $product;
    }
}