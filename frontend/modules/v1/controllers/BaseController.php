<?php
/**
 * Created by prabath.
 * Date: 1/27/19
 * Time: 22:42
 */

namespace frontend\modules\v1\controllers;

use yii\filters\auth\HttpBasicAuth;
use yii\filters\Cors;
use yii\web\Controller;


class BaseController extends Controller
{

    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['corsFilter'] = [
            'class' => Cors::className(),
            'cors' => [
                'Origin' => ['*'],
                'Access-Control-Request-Method' => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'HEAD', 'OPTIONS'],
                'Access-Control-Request-Headers' => ['*'],
            ],
        ];

        $behaviors['authenticator'] = [
            'class' => HttpBasicAuth::className(),
            'except' => ['options'],
        ];

        return $behaviors;
    }

    /**
     *
     * @param array       $params
     *
     * @return boolean
     */
    protected function validateParams($params){
        if(!\Yii::$app->request->bodyParams || count(\Yii::$app->request->bodyParams)< count($params)){
            return false;
        }

        foreach ($params as $param){
            if(!isset(\Yii::$app->request->bodyParams[$param])){
                return false;
            }
        }
    }


    protected function getParam($key){
        if(\Yii::$app->request->bodyParams && \Yii::$app->request->bodyParams[$key]){
            return \Yii::$app->request->bodyParams[$key];
        }
        return null;
    }

    protected function hasParam($key){
        return (\Yii::$app->request->bodyParams && \Yii::$app->request->bodyParams[$key]);
    }

    /**
     *
     * @param boolean     $status
     * @param string      $message
     * @param array       $data
     *
     * @return array
     */
    protected function respond($status, $message = '', $data = null, $debug = null){
        $resp = [
            'status' => $status,
            'msg' => $message,
            'data' => $data
        ];
        if(YII_DEBUG){
            $resp['debug'] = $debug;
        }
        return $resp;
    }


}