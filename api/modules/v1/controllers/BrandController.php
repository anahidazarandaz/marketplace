<?php

namespace api\modules\v1\controllers;

use common\models\Brand;

class BrandController extends BaseRestController
{
    public $modelClass = Brand::class;
}
