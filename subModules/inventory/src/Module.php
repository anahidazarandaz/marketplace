<?php

namespace inventory;

use Yii;
use yii\base\Module as BaseModule;

class Module extends BaseModule
{
    public $controllerNamespace = 'Inventory\controllers';
    public $defaultRoute = 'Inventory';
    public $variantModelClass = 'ProductManagement\models\ProductVariant';
    public function init()
    {
        parent::init();

        $this->modules = [
            'api' => [
                'class' => 'Inventory\src\api\Module',
            ],
        ];
    }
}


