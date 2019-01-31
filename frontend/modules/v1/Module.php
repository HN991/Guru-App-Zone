<?php

namespace frontend\modules\v1;

use yii\web\Response;

/**
 * v1 module definition class
 */
class Module extends \yii\base\Module
{
    /**
     * {@inheritdoc}
     */
    public $controllerNamespace = 'frontend\modules\v1\controllers';

    /**
     * {@inheritdoc}
     */
    public function init()
    {
        parent::init();

        \Yii::$app->user->enableSession = false;
        \Yii::$app->response->format    = Response::FORMAT_JSON;
        \Yii::$app->response->charset   = 'UTF-8';
    }
}
