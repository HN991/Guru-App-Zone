<?php
/**
 * Created by prabath.
 * Date: 1/27/19
 * Time: 22:42
 */

namespace frontend\modules\v1\controllers;

use common\models\App;
use yii\filters\auth\HttpBasicAuth;
use yii\filters\auth\HttpBearerAuth;
use yii\filters\Cors;
use yii\web\Controller;
use yii\web\UnauthorizedHttpException;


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
            'class' => HttpBearerAuth::className(),
            'except' => ['options'],
        ];

        return $behaviors;
    }

    public function beforeAction($action)
    {

        if (\Yii::$app->getRequest()->getMethod() === 'OPTIONS') {
            parent::beforeAction($action);
            \Yii::$app->getResponse()->getHeaders()->set('Access-Control-Allow-Credentials', 'true');
            \Yii::$app->end();
        }

        if(!\Yii::$app->request->headers->has('app')){
            throw new UnauthorizedHttpException('App header missing');
        }

        if(!$app = App::findOne(['apikey' => \Yii::$app->request->headers->get('app')])){
            throw new UnauthorizedHttpException('Invalid App header');
        }

        /* \Yii::$app->params['production'] = true;
        if(\Yii::$app->request->headers->has('production') && \Yii::$app->request->headers->get('production') == 'false'){
            \Yii::$app->params['production'] = false;
        } */

        \Yii::$app->set('app' , $app);
        return parent::beforeAction($action);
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
        if(\Yii::$app->request->bodyParams && isset(\Yii::$app->request->bodyParams[$key])){
            return \Yii::$app->request->bodyParams[$key];
        }
        return null;
    }

    protected function hasParam($key){
        return (\Yii::$app->request->bodyParams && isset(\Yii::$app->request->bodyParams[$key]));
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
