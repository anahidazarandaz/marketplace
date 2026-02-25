<?php
namespace ProductManagement\api\modules\v1\controllers;
use ProductManagement\models\Product;

class ProductController extends BaseRestController
{
    public $modelClass = Product::class;
}
