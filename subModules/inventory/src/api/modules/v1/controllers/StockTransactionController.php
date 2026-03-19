<?php

namespace Inventory\api\modules\v1\controllers;

use Inventory\models\StockTransaction;

class StockTransactionController extends BaseRestController
{
    public $modelClass = StockTransaction::class;
}
