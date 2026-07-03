<?php

namespace app\controllers;

use yii\web\Controller;

class UrlHelperController extends Controller
{
    public function actionIndex()
    {
        return $this->render('index');
    }

    public function actionSecond()
    {
        echo 'you are here';
    }
}
