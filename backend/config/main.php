<?php
$params = array_merge(
    require __DIR__ . '/../../common/config/params.php',
    require __DIR__ . '/../../common/config/params-local.php',
    require __DIR__ . '/params.php',
    require __DIR__ . '/params-local.php'
);

return [
    'id' => 'app-backend',
    'basePath' => dirname(__DIR__),
    'controllerNamespace' => 'backend\controllers',
    'bootstrap' => [
        'gii',
        'log', \common\components\TenantDatabaseBootstrap::class],
    'modules' => [
        'api' => [
            'class' => 'ProductManagement\api\Module',
        ],
        'product_management' => [
            'class' => 'ProductManagement\Module',
        ],
        'gii' => YII_ENV_DEV ? [
            'class' => 'yii\gii\Module',
            'allowedIPs' => ['127.0.0.1', '::1', 'localhost'],
        ] : [],
    ],
//    'as moduleAccess' => [
//        'class' => \common\filters\ModuleAccessFilter::class,
//    ],
    'components' => [
        'request' => [
            'csrfParam' => '_csrf-backend',
        ],
        'user' => [
            'identityClass' => 'common\models\User',
            'enableAutoLogin' => true,
            'identityCookie' => ['name' => '_identity-backend', 'httpOnly' => true],
        ],
        'session' => [
            // this is the name of the session cookie used for login on the backend
            'name' => 'advanced-backend',
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => \yii\log\FileTarget::class,
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
//            'enableStrictParsing' => true,
            'rules' => [
                [
                    'class' => yii\rest\UrlRule::class,
                    'controller' => [
                        'api/v1/product',
                        'api/v1/category',
                        'api/v1/brand',
                        'api/v1/product-variant',
                        'api/v1/product-image',
                        'api/v1/attribute',
                        'api/v1/attribute-value',
                        'api/v1/product-variant-attribute',
                        'api/v1/color',
                        'api/v1/storage',
                        'api/v1/ram',
                    ],
                    'pluralize'  => false,
                    'tokens' => [
                      '{id}' => '<id:\\d+>', //it tells yii that id must be integer
                    ],
                ],
            ],
        ],
    ],
    'params' => $params,
];
