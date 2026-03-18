<?php

namespace Inventory\api\modules\v1\controllers;

use Inventory\models\WarehouseLocation;

class WarehouseLocationController extends BaseRestController
{
    public $modelClass = WarehouseLocation::class;
}
