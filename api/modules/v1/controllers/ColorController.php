<?php
namespace api\modules\v1\controllers;

use common\models\Color;

class ColorController extends BaseRestController
{
    public $modelClass = Color::class;
}
