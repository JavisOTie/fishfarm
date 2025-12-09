<?php

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';

$config = [
    'id' => 'basic',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],

    'components' => [

        'view' => [
            'theme' => [
                'pathMap' => [
                    '@app/views' => '@vendor/hail812/yii2-adminlte3/src/views'
                ],
            ],
        ],

        'request' => [
            'cookieValidationKey' => 'DFwQjXyzT28KsZ83WXN6JKQiiGuKg2j5',
        ],

        'authManager' => [
        'class' => 'yii\rbac\DbManager', // use database for RBAC
        'defaultRoles' => ['guest'],   
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],

        'user' => [
            'identityClass' => 'app\models\Users',
            'enableAutoLogin' => true,
            'loginUrl' => ['site/login'],
        ],

        'errorHandler' => [
            'errorAction' => 'site/error',
        ],

        'mailer' => [
            'class' => \yii\symfonymailer\Mailer::class,
            'viewPath' => '@app/mail',
            'useFileTransport' => true,
        ],

        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],

        'db' => $db,

        // Asset manager configuration
        'assetManager' => [
            'bundles' => [
                'kartik\base\BootstrapAsset' => [
                    'bsDependencyEnabled' => false,
                ],
                'kartik\icons\FontAwesomeAsset' => [
                    'css' => [],
                ],
            ],
        ],

        // ⭐ ENABLE PRETTY URLs (Clean URLs)
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,   // hides index.php
            'enableStrictParsing' => false,
            'rules' => [
                // No custom rules added as per your request
            ],
        ],
    ],

    'modules' => [
        // Kartik GridView
        'gridview' => [
            'class' => '\kartik\grid\Module',
            'bsVersion' => '5.x',
            'downloadAction' => 'gridview/export/download',
            'i18n' => [
                'class' => 'yii\i18n\PhpMessageSource',
                'basePath' => '@kvgrid/messages',
                'forceTranslation' => true
            ]
        ],

        // Kartik Icons
        'icons' => [
            'class' => 'kartik\icons\Module',
        ],

        // Custom module placeholder
        'accounts' => [
            'class' => '',
        ],
    ],

    'params' => $params,
];

if (YII_ENV_DEV) {
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = [
        'class' => 'yii\debug\Module',
    ];

    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => 'yii\gii\Module',
    ];
}

return $config;
