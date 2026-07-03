<?php

namespace app\controllers;

use yii\web\Controller;

class TestController extends Controller
{
    public function actionServer()
    {
        echo 'testing Controller';
    }

    public function actionTesting()
    {
        $number = 12345;
        $name = 'mifrophone';
        $array = ['mic', 'system', 'video'];

        //return $this->render('testing', compact(['number', 'name', 'array']));
        return $this->render('testing', ['number' => $number, 'name' => $name, 'array' => $array]);
    }
}
