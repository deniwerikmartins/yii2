<?php

use app\models\Categories;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\CategoriesSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Categories';
$this->params['breadcrumbs'][] = $this->title;

// No topo da sua View específica:

/*$this->registerJsFile(
    '@web/js/post-comportamento.js',
    ['depends' => [\app\assets\AppAsset::class]] // <-- Garante a ordem correta de carregamento
);*/
?>
<div class="categories-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Categories', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'title',
            'description:ntext',
            'status',
            'created_at',
            [
                'class' => ActionColumn::class,
                'urlCreator' => function ($action, Categories $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>

    <?php
    // REGISTRANDO O JS ESPECÍFICO DA PÁGINA:
    /*$js = <<<JS
        $('#btn-alerta').on('click', function() {
            alert('Botão clicado usando jQuery injetado corretamente!');
        });
    JS;

    $this->registerJs($js, \yii\web\View::POS_READY);*/
    ?>


</div>
