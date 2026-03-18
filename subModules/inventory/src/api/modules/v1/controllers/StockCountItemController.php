<?php

namespace Inventory\api\modules\v1\controllers;

use Inventory\models\StockCountItem;

class StockCountItemController extends BaseRestController
{
    public $modelClass = StockCountItem::class;
}
