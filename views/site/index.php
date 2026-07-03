<?php

/** @var yii\web\View $this */

use yii\helpers\Html;
use yii\helpers\Url;
use app\components\SmallBody;
use yii\widgets\ListView;

$this->title = 'My Yii Application';
$this->params['meta_description'] = 'A high-performance PHP framework best for developing web applications. Fast, secure, and professional.';
$this->params['meta_keywords'] = 'yii, yii2, php, framework, web application, high-performance';

$this->params['navBackgroundImage'] = Yii::getAlias('@web/images/home-bg.jpg');
$this->params['navH1'] = 'Clean Blog';
$this->params['navSpan'] = 'A Blog Theme by Start Bootstrap';
?>
<!-- Main Content-->
<div class="container px-4 px-lg-5">
    <div class="row gx-4 gx-lg-5 justify-content-center">
        <div class="col-md-10 col-lg-8 col-xl-7">

            <?php
                echo ListView::widget([
                    'dataProvider' => $posts,
                    'itemView' => '_post',
                ])
            ?>

            <!-- Pager-->
            <!--<div class="d-flex justify-content-end mb-4"><a class="btn btn-primary text-uppercase" href="#!">Older Posts →</a></div>-->
        </div>
    </div>
</div>
