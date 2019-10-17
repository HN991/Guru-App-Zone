<?php

namespace frontend\modules\v1\controllers;

use common\models\AppSetting;
use common\models\UserSetting;
use yii\filters\AccessControl;
use common\models\ApiUser;

class SettingsController extends BaseController
{

    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['access'] = [
            'class' => AccessControl::className(),
            'only' => ['app', 'user', 'set-user'],
            'rules' => [
                [
                    'allow' => true,
                    'actions' => ['app'],
                    'roles' => ['?'],
                ],
                [
                    'allow' => true,
                    'actions' => ['user', 'set-user'],
                    'roles' => ['@'],
                ],
            ],
        ];

        $behaviors['authenticator']['except'][] = 'app';

        return $behaviors;
    }

    public function actionApp()
    {
        $settings = [];
	    $app = \Yii::$app->get("app");
        $type =  $this->getParam('type');
        if(!empty($type)){
            $settings = AppSetting::findAll([ 'type' => $type, 'app' => $app->id]);
        }else{
            $settings = AppSetting::findAll([ 'app' => $app->id ]);
        }
        return $this->respond(true, '', $settings);
    }

    public function actionUser()
    {
        $settings = [];
        $type =  $this->getParam('type');
        $app = \Yii::$app->get("app");

        $user = isset(\Yii::$app->authManager) ? \Yii::$app->authManager->userid : (isset(\Yii::$app->user) ? \Yii::$app->user->id : false);
        if (!$user) {
            return $this->respond(false, "User not found.");
        }

        if(!empty($type)){
            $settings = UserSetting::findAll(['userid' => $user,  'type' => $type, 'app' => $app->id]);
        }else{
            $settings = UserSetting::findAll(['userid' => $user, 'app' => $app->id]);
        }

        return $this->respond(true, '', $settings);
    }

    public function actionSetUser()
    {
	    $name =  $this->getParam('name');
        $type =  $this->getParam('type');
        $value =  $this->getParam('value');

        $userid = isset(\Yii::$app->authManager) ? \Yii::$app->authManager->userid : (isset(\Yii::$app->user) ? \Yii::$app->user->id : false);

        //$userid = \Yii::$app->authManager->userid;
        //if (!$userid) $userid = \Yii::$app->user->id;
        if (!$userid) {
            return $this->respond(false, "User not found.");
        }

        $user = ApiUser::findOne(['id' => $userid]);
        if (!$user) {
            return $this->respond(false, "User not found.");
        }

        $setting = UserSetting::findOne([
            'name' => $name,
            'type' => $type,
            'userid' => $user->id,
        ]);
        if(!$setting){
            $setting = new UserSetting();
        }
        $setting->userid = $user->id;
        $setting->app = $user->app;
        $setting->name = $name;
        $setting->type = $type;
        $setting->value = $value;

	    $r = $setting->save(false);
        if($r){
            return $this->respond(true, 'success');
        }else{
            return $this->respond(false, $setting->getErrorSummary(true));
        }
    }

}
