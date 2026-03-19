<?php

namespace Inventory\api\modules\v1\controllers;

use Inventory\models\InventoryStock;

class InventoryStockController extends BaseRestController
{
    public $modelClass = InventoryStock::class;
}
