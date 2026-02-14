<?php
namespace api\modules\v1\controllers;

use common\models\Attribute;

class AttributeController extends BaseRestController
{
    public $modelClass = Attribute::class;
}
