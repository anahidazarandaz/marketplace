<?php

namespace Inventory\api\modules\v1\controllers;

use Inventory\models\StockMovement;

class StockMovementController extends BaseRestController
{
    public $modelClass = StockMovement::class;
}
