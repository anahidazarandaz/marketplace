<?php

namespace Inventory\api\modules\v1\controllers;

use Inventory\models\InventorySerial;

class InventorySerialController extends BaseRestController
{
    public $modelClass = InventorySerial::class;
}
