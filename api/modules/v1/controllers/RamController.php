<?php
namespace api\modules\v1\controllers;

use common\models\Ram;

class RamController extends BaseRestController
{
    public $modelClass = Ram::class;
}
