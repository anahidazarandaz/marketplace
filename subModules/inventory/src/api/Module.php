<?php

namespace Inventory\api;

class Module extends \yii\base\Module
{

    public function init()
    {
        parent::init();

        $this->modules = [
            'v1' => [
                'class' => 'Inventory\api\modules\v1\Module',
            ],
        ];
        \Yii::info('API module initialized - v1 registered', __METHOD__);
    }
}