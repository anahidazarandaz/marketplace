<?php

namespace api\modules\v1\controllers;

use common\models\ProductImage;

class ProductImageController extends BaseRestController
{
    public $modelClass = ProductImage::class;
}
