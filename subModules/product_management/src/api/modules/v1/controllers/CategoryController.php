<?php

namespace ProductManagement\api\modules\v1\controllers;

use ProductManagement\models\Category;

class CategoryController extends BaseRestController
{
    public $modelClass = Category::class;
}
