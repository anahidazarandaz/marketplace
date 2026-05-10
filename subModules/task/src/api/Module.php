<?php
namespace hesabro\task\api;

class Module extends \yii\base\Module
{
    public function init()
    {
        parent::init();
        $this->modules = [
            'v1' => [
                'class' => 'hesabro\task\api\modules\v1\Module',
            ],
        ];
    }
}