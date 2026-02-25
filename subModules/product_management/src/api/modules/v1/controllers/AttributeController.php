<?php
namespace ProductManagement\api\modules\v1\controllers;

use ProductManagement\models\Attribute;

class AttributeController extends BaseRestController
{
    public $modelClass = Attribute::class;
}
