<?php
return [
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
        '@subModules' => dirname(__DIR__, 2) . '/subModules',
    ],
    'vendorPath' => dirname(dirname(__DIR__)) . '/vendor',
    'components' => [
        'cache' => [
            'class' => \yii\caching\FileCache::class,
        ],
    ],
    'bootstrap' => [
//        'hesabro\helpers\Bootstrap', 'helpers',
    ],
    'extensions' => [
//        'hesabro/helpers' =>
//        [
//            'name' => 'hesabro/helpers',
//            'version' => '1.0.13',
//            'alias' =>
//                [
//                    '@hesabro/helpers' => '@subModules/hesabro-helpers/src',
//                ],
//        ],
    ],
    'modules' => [
        'helpers' => [
            'class' => 'hesabro\helpers\Module',
        ],
        'sidebar' => [
            'class' => 'hesabro\sidebar\Module',
            'defaultModuleId' => 'app-backend',
            'modulesCallback' => function() {
                return [
                    'app-backend' => 'آزمایشگاه',
                ];
            },
        ],
    ]
];
