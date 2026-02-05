<?php

//$db = [
//    'class' => 'yii\db\Connection',
//    'dsn' => 'mysql:host=127.0.0.1;port=3307;dbname=yii2advanced',
//    'username' => 'yii2advanced',
//    'password' => '123456',
//    'charset' => 'utf8',
//];

$db = [
    'class' => 'yii\db\Connection',
    'dsn' => 'mysql:host=127.0.0.1;dbname=yii2advanced',
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8',
];

return [
    'id' => 'basic-console',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'controllerNamespace' => 'console\controllers',
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm' => '@vendor/npm-asset',
        '@tests' => '@app/tests',
        '@console' => dirname(__DIR__) . '/console',
    ],
    'components' => [
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'log' => [
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'db' => $db,
    ],
    'params' => $params ?? [],
    'controllerMap' => [
        'migrate' => [
            'class' => 'yii\console\controllers\MigrateController',
            'migrationPath' => [
                '@console/migrations',
            ],
        ],
    ],
];
