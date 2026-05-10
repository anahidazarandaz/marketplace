<?php
namespace hesabro\task;

class Module extends \yii\base\Module
{
    public $controllerNamespace = 'hesabro\task\controllers';

    public function init()
    {
        parent::init();

        // ثبت ماژول api به عنوان زیرماژول
        $this->modules = [
            'api' => [
                'class' => 'hesabro\task\api\Module',
            ],
        ];
    }
}