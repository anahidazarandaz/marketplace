<?php
namespace ProductManagement\api\modules\v1\controllers;
use ProductManagement\models\Ram;

class RamController extends BaseRestController
{
    public $modelClass = Ram::class;
}
