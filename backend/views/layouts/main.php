<?php

/** @var \yii\web\View $this */
/** @var string $content */

use backend\assets\AppAsset;
use common\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;

AppAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>


    <!-- <div class="preloader">
        <div class="lds-ripple">
            <div class="lds-pos"></div>
            <div class="lds-pos"></div>
        </div>
    </div> -->
    <div id="main-wrapper">
        <div id="vue-handled-sidebar">
        </div>

<!--        --><?php //= $this->render(
//            '@backend/views/layouts/sidebar',
//            [
//                //TODO: Add menu items
//                'menuItems' => [],
//            ]
//        ); ?>
        <div class="page-wrapper-container">
            <div class="page-wrapper">
                <?php if (isset($this->params['breadcrumbs'])): ?>
                    <div class="page-wrapper-content page-breadcrumb bg-white ">
                        <div class="row flex-column flex-md-row">
                            <div class="col-12 col-lg-3 align-self-start align-self-md-center">
                                <nav class="d-flex align-items-center">
                                    <?= Breadcrumbs::widget([
                                        'options' => ['class' => 'breadcrumb mb-0 justify-content-start  p-0 bg-white'],
                                        'homeLink' => [
                                            'label' => '<span class="fal fa-home"></span>',
                                            'url' => Yii::$app->homeUrl,
                                            'encode' => false// Requested feature
                                        ],
                                        'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
                                        'itemTemplate' => "<li class=\"breadcrumb-item\">{link}</li>\n",
                                        'activeItemTemplate' => "<li class=\"breadcrumb-item active\">{link}</li>\n",
                                    ]) ?>
                                </nav>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="page-content container-fluid text-left">
                    <div>
                        <?= Alert::widget() ?>
                    </div>
                    <div> <?= $content ?></div>
                </div>
            </div>
        </div>
    </div>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage();
