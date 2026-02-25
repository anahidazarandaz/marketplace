<?php

namespace ProductManagement\api\modules\v1\controllers;
use ProductManagement\models\Brand;

class BrandController extends BaseRestController
{
    public $modelClass = Brand::class;
}
