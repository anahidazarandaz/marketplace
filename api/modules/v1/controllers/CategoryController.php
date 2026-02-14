<?php

namespace api\modules\v1\controllers;

use common\models\Category;

class CategoryController extends BaseRestController
{
    public $modelClass = Category::class;
}
