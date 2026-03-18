<?php

namespace Inventory\api\modules\v1\controllers;

use Inventory\models\Warehouse;

class WarehouseController extends BaseRestController
{
    public $modelClass = Warehouse::class;
}
