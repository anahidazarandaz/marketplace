<?php
namespace ProductManagement\api\modules\v1\controllers;
use ProductManagement\models\Color;

class ColorController extends BaseRestController
{
    public $modelClass = Color::class;
}
