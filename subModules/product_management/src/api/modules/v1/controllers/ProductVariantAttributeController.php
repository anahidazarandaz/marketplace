<?php
namespace ProductManagement\api\modules\v1\controllers;
use ProductManagement\models\ProductVariantAttribute;

class ProductVariantAttributeController extends BaseRestController
{
    public $modelClass = ProductVariantAttribute::class;
}
