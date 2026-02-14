<?php
namespace api\modules\v1\controllers;

use common\models\Product;

class ProductController extends BaseRestController
{
    public $modelClass = Product::class;
}
