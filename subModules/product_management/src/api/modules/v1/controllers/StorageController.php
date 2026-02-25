<?php
namespace ProductManagement\api\modules\v1\controllers;
use ProductManagement\models\Storage;

class StorageController extends BaseRestController
{
    public $modelClass = Storage::class;
}
