<?php
namespace ProductManagement\api\modules\v1\controllers;
use ProductManagement\models\ProductVariant;

class ProductVariantController extends BaseRestController
{
    public $modelClass = ProductVariant::class;
}
