<?php

namespace inventory;


use Yii;
use yii\base\Module as BaseModule;
use yii\console\Application as ConsoleApplication;

class Module extends BaseModule
{
    public $controllerNamespace = 'inventory\controllers';
    public $defaultRoute = 'inventory';
    public $controllerMap = [
        'product-web' => 'inventory\controllers\ProductWebController',
    ];
    public function init()
    {
        parent::init();
        
        // Ensure alias is set for both Web and Console if not already set globally
        if (!Yii::getAlias('@inventory', false)) {
            Yii::setAlias('@inventory', __DIR__);
        }

        $this->controllerNamespace = 'inventory\controllers';
    }
}