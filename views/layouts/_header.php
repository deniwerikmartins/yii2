<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\helpers\Html;
use yii\helpers\Url;


$bgImage = $this->params['navBackgroundImage'] ?? '';
$h1 = $this->params['navH1'] ?? '';
$span = $this->params['navSpan'] ?? '';

?>

<!-- Navigation-->
<nav class="navbar navbar-expand-lg navbar-light" id="mainNav">
    <div class="container px-4 px-lg-5">
        <a class="navbar-brand" href="<?= Url::base()?>">Start Bootstrap</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
            Menu
            <i class="fas fa-bars"></i>
        </button>
        <div class="collapse navbar-collapse" id="navbarResponsive">
            <ul class="navbar-nav ms-auto py-4 py-lg-0">
                <li class="nav-item"><a class="nav-link px-lg-3 py-3 py-lg-4" href="<?= Url::to(['/super/admin'])?>">Admin</a></li>
                <li class="nav-item"><a class="nav-link px-lg-3 py-3 py-lg-4" href="<?= Url::to(['/site'])?>">Home</a></li>
                <li class="nav-item"><a class="nav-link px-lg-3 py-3 py-lg-4" href="<?= Url::to(['/site/about'])?>">About</a></li>
                <li class="nav-item"><a class="nav-link px-lg-3 py-3 py-lg-4" href="<?= Url::to(['/product'])?>">Product</a></li>
                <li class="nav-item"><a class="nav-link px-lg-3 py-3 py-lg-4" href="<?= Url::to(['/posts'])?>">Posts</a></li>
                <li class="nav-item"><a class="nav-link px-lg-3 py-3 py-lg-4" href="<?= Url::to(['/site/contact'])?>">Contact</a></li>
                <li class="nav-item"><a class="nav-link px-lg-3 py-3 py-lg-4" href="<?= Url::to(['/url-helper'])?>">Url Helper</a></li>
                <li class="nav-item"><a class="nav-link px-lg-3 py-3 py-lg-4" href="<?= Url::to(['/array-helper'])?>">Array Helper</a></li>
                <?php
                if (Yii::$app->user->isGuest):
                    ?>
                    <li class="nav-item"><a class="nav-link px-lg-3 py-3 py-lg-4" href="<?= Url::to(['/site/login'])?>">Login</a></li>
                    <li class="nav-item"><a class="nav-link px-lg-3 py-3 py-lg-4" href="<?= Url::to(['/site/signup'])?>">Signup</a></li>
                <?php
                else:
                    ?>
                    <li class="nav-item dropdown"> <a href="#" class="nav-link dropdown-toggle" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <?= Html::encode(Yii::$app->user->identity->username) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown"> <li>
                                <a class="dropdown-item" href="<?= Url::to(['/post-article']) ?>">Post Articles</a>
                                <a class="dropdown-item" href="<?= Url::to(['/change-password']) ?>">Change Password</a>
                                <a class="dropdown-item" href="<?= Url::to(['/post-article/pjax']) ?>">Pjax</a>
                            </li>
                            <li><hr class="dropdown-divider"></li> <li>
                                <?= Html::beginForm(['/site/logout'], 'post', ['class' => 'px-3 py-1']) ?>
                                <?= Html::submitButton(
                                    'Logout (' . Html::encode(Yii::$app->user->identity->username) . ')',
                                    ['class' => 'btn btn-link dropdown-item p-0 text-start text-decoration-none']
                                ) ?>
                                <?= Html::endForm() ?>
                            </li>
                        </ul>
                    </li>
                <?php
                endif;
                ?>

            </ul>
        </div>
    </div>
</nav>
<!-- Page Header-->
<header class="masthead" style="background-image: url('<?=$bgImage?>')">
    <div class="container position-relative px-4 px-lg-5">
        <div class="row gx-4 gx-lg-5 justify-content-center">
            <div class="col-md-10 col-lg-8 col-xl-7">
                <div class="site-heading">
                    <h1><?=Html::encode($h1)?></h1>
                    <span class="subheading"><?=Html::encode($span)?></span>
                </div>
            </div>
        </div>
    </div>
</header>
