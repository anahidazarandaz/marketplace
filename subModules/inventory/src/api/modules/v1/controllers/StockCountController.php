<?php

namespace Inventory\api\modules\v1\controllers;

use Inventory\models\StockCount;

class StockCountController extends BaseRestController
{
    public $modelClass = StockCount::class;
}
