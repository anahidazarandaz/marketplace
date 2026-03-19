<?php

namespace Inventory\api\modules\v1;
class Module extends \yii\base\Module
{
    public $controllerNamespace = 'Inventory\api\modules\v1\controllers';

    public function init()
    {
        parent::init();
        \Yii::$app->user->enableSession = false;
        \Yii::$app->request->parsers['application/json'] = 'yii\web\JsonParser';
    }
}