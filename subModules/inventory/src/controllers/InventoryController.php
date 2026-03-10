<?php
namespace inventory\controllers;

use inventory\models\Inventory;
use yii\filters\Cors;
use yii\rest\ActiveController;

class InventoryController extends ActiveController
{
    public $modelClass = 'inventory\models\Inventory';

    public function actionIndex()
    {
    }


}
