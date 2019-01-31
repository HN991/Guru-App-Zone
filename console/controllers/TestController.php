<?php

namespace console\controllers;

use yii\console\Controller;


/**
 * Created by prabath.
 * Date: 1/31/19
 * Time: 06:19
 */
class TestController extends Controller
{


    function actionIndex(){
       // \Yii::$app->guru->authMobile(775831176);
        echo \Yii::$app->guru->verifyMobile(775831176,2562);
    }
}