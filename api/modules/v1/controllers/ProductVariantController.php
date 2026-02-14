<?php
namespace api\modules\v1\controllers;

use common\models\ProductVariant;

class ProductVariantController extends BaseRestController
{
    public $modelClass = ProductVariant::class;
}
