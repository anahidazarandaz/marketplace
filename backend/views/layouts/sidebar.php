<?php

use hesabro\sidebar\widgets\LayoutWidget;
use yii\helpers\Url;

$currentParams = Yii::$app->getRequest()->getQueryParams();
$currentParams[0] = '/' . Yii::$app->controller->getRoute();
$route = array_replace_recursive($currentParams, []);
$moduleId = Yii::$app->controller->module?->id;
$moduleRoute = str_starts_with($moduleId, 'app-') ? '' : "/$moduleId/";
$quickActionItems = [];
$profileMenuItems = [];
$modules = [
    [
        'key' => 'app-backend',
        'id' => 'app-backend',
        'icon' => 'mobit.svg',
        'label' => 'آزمایشگاه',
        'url' => Url::to('/site/index', true), 
        'active' => Yii::$app->controller->module->id == 'app-backend',
        'hasAccess' => true,
    ],
];

$currentRouteWithQuery = Yii::$app->controller->route;
$queryString = Yii::$app->request->getQueryString();
if ($queryString) {
    $currentRouteWithQuery .= '?' . $queryString;
}

$sidebarInitialData = [
    'logoPath' => 'logo_mobit.svg',
    'appName' => 'Lab',
    'appDesc' => 'آزمایشگاه PHP آواپرداز',
    'indexUrl' => Yii::$app->urlManager->createAbsoluteUrl(['/']),
    'sidebarTreeApiUrl' => Url::to(['/site/sidebar-tree'], true),
    'profileMenuItems' => $profileMenuItems,
    'colors' => [
        'primary' => '34, 64, 122',
        'white' => '255, 255, 255',
        'background' => '224, 237, 255',
        'secondary' => '57, 106, 204',
        'error' => '184, 66, 66',
    ],
    'modules' => $modules,
    'currentRoute' => $currentRouteWithQuery,
    'baseUrl' => Yii::$app->request->hostInfo . Yii::$app->request->baseUrl,
    'sidebarTreeApiUrl' => Url::toRoute('/sidebar/sidebar-menu/list', true),
    'sidebarMenuActionsApiUrl' => Url::toRoute('/sidebar/sidebar-menu/action', true),
    'fullName' => !Yii::$app->user->isGuest && Yii::$app->user->identity ? Yii::$app->user->identity->username : '',
    'mobile' => !Yii::$app->user->isGuest && Yii::$app->user->identity ? Yii::$app->user->identity->username : '',
    'quickActionItems' => $quickActionItems,
    'leftbarItems' => [],
    'chatTokenUrl' => Url::to(['/site/chat-token'], true),
    'logoutUrl' => Url::to(['/site/logout'], true),
    'version' => '1.0.0',
];

$this->registerJs(
    "window.VUE_SIDEBAR_INITIAL_DATA = " . json_encode($sidebarInitialData) . ";",
    \yii\web\View::POS_HEAD
);
?>

<?= LayoutWidget::widget([
    'logoPath' => 'logo_mobit.svg',
    'appName' => 'Lab',
    'appDesc' => 'آزمایشگاه PHP آواپرداز',
    'profileMenuItems' => $profileMenuItems,
    'primaryColor' => '34, 64, 122',
    'whiteColor' => '255, 255, 255',
    'backgroundColor' => '224, 237, 255',
    'secondaryColor' => '57, 106, 204',
    'errorColor' => '184, 66, 66',
    'modules' => $modules,
    'menuItems' => $menuItems ?? [],
    'headerItemsView' => $headerItems ?? null,
    'indexUrl' => Yii::$app->urlManager->createAbsoluteUrl(['/']),
]) ?>



