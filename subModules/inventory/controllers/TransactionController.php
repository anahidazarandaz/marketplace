<?php

namespace inventory\controllers;

use inventory\models\Inventory;
use Yii;
use yii\db\Exception;
use yii\rest\ActiveController;
use yii\filters\Cors;
use inventory\models\Transaction;
use inventory\models\Product;
use yii\web\NotFoundHttpException;

class TransactionController extends ActiveController
{
    public $modelClass = Transaction::class;

    public function actions()
    {
        $actions = parent::actions();
        unset($actions['create'], $actions['index']); // handled manually
        return $actions;
    }

    public function actionCreate()
    {
        $data = Yii::$app->request->post();

        $txn = Transaction::createTransaction(
            $data['product_id'],
            $data['type'],
            $data['quantity'],
            $data['warehouse_id']
        );
        return $txn;
    }

    public function actionReserve()
    {
        $data = Yii::$app->request->post();
        $productId = $data['product_id'] ?? null;
        $warehouseId = $data['warehouse_id'] ?? null;
        $quantity = $data['quantity'] ?? null;

        if (!$productId || !$warehouseId || !$quantity) {
            throw new \yii\web\BadRequestHttpException("Missing required fields");
        }

        $txn = Transaction::createTransaction(
            $productId,
            Transaction::TYPE_RESERVE,
            $quantity,
            $warehouseId
        );

        $inventory = Inventory::findOne([
            'product_id' => $productId,
            'warehouse_id' => $warehouseId,
        ]);

        return [
            'inventory' => $inventory,
            'transaction' => $txn,
        ];
    }

    public function actionRelease()
    {
        $data = Yii::$app->request->post();
        $productId = $data['product_id'] ?? null;
        $warehouseId = $data['warehouse_id'] ?? null;
        $quantity = $data['quantity'] ?? null;

        if (!$productId || !$warehouseId || !$quantity) {
            throw new \yii\web\BadRequestHttpException("Missing required fields");
        }

        $txn = Transaction::createTransaction(
            $productId,
            Transaction::TYPE_RELEASE,
            $quantity,
            $warehouseId
        );

        $inventory = Inventory::findOne([
            'product_id' => $productId,
            'warehouse_id' => $warehouseId,
        ]);

        return [
            'inventory' => $inventory,
            'transaction' => $txn,
        ];
    }

    public function actionCommit()
    {
        $data = Yii::$app->request->post();
        $productId = $data['product_id'] ?? null;
        $warehouseId = $data['warehouse_id'] ?? null;
        $quantity = $data['quantity'] ?? null;

        if (!$productId || !$warehouseId || !$quantity) {
            throw new \yii\web\BadRequestHttpException("Missing required fields");
        }

        $txn = Transaction::createTransaction(
            $productId,
            Transaction::TYPE_COMMIT,
            $quantity,
            $warehouseId
        );

        $inventory = Inventory::findOne([
            'product_id' => $productId,
            'warehouse_id' => $warehouseId,
        ]);

        return [
            'inventory' => $inventory,
            'transaction' => $txn,
        ];
    }

    // GET
    public function actionIndex(): array
    {
        $request = Yii::$app->request;

        $query = Transaction::find();

        if ($productId = $request->get('product_id')) {
            $query->andWhere(['transaction.product_id' => $productId]);
        }

        if ($warehouseId = $request->get('warehouse_id')) {
            $query->andWhere(['transaction.warehouse_id'=> $warehouseId]);
        }

        if ($type = $request->get('type')) {
            $query->andWhere(['transaction.type' => $type]);
        }

        $query->orderBy(['transaction.created_at' => SORT_DESC]);

        return $query->all();
    }

    public function actionAdjust()
    {
        $data = Yii::$app->request->post();

        $productId = $data['product_id'] ?? null;
        $warehouseId = $data['warehouse_id'] ?? null;
        $quantity = $data['quantity'] ?? null;

        if (!$productId || !$warehouseId || $quantity === null) {
            throw new \yii\web\BadRequestHttpException("Missing required fields");
        }

        $txn = Transaction::createTransaction(
            $productId,
            Transaction::TYPE_ADJUSTMENT,
            $quantity,
            $warehouseId
        );

        $inventory = Inventory::findOne([
            'product_id' => $productId,
            'warehouse_id' => $warehouseId,
        ]);

        return [
            'inventory' => $inventory,
            'transaction' => $txn,
        ];
    }
}