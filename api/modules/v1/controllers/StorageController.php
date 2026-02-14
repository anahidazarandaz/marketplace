<?php
namespace api\modules\v1\controllers;

use common\models\Storage;

class StorageController extends BaseRestController
{
    public $modelClass = Storage::class;
}
