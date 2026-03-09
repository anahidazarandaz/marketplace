<?php

namespace ProductManagement;

use yii\base\Module as BaseModule;

class Module extends BaseModule
{
//    public $controllerNamespace = 'ProductManagement\src\api\modules\v1\controllers';
    public $controllerNamespace = 'ProductManagement\controllers';
    public function init()
    {
        parent::init();

        $this->modules = [
            'api' => [
                'class' => 'ProductManagement\src\api\Module',
            ],
        ];
    }
}