<?php

namespace hesabro\task\api\modules\v1\controllers;

use yii;

use hesabro\task\api\modules\v1\controllers\BaseApiController;

class ApiController extends BaseApiController
{


    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['authenticator'] = [
            'class' => yii\filters\auth\HttpBearerAuth::class
        ];

        return $behaviors;

    }

}