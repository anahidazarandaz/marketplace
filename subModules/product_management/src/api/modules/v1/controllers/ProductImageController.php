<?php

namespace ProductManagement\api\modules\v1\controllers;
use ProductManagement\models\ProductImage;

class ProductImageController extends BaseRestController
{
    public $modelClass = ProductImage::class;
}
