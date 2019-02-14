<?php

namespace frontend\modules\v1\controllers;

use common\models\AppSetting;
use common\models\UserSetting;
use yii\filters\AccessControl;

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
        $type =  $this->getParam('type');
        if(!empty($type)){
            $settings = AppSetting::findAll([ 'type' => $type]);
        }else{
            $settings = AppSetting::find()->all();
        }
        return $this->respond(true, '', $settings);
    }

    public function actionUser()
    {
        $settings = [];
        $type =  $this->getParam('type');

        $user = \Yii::$app->authManager->userid;
	if (!$user) $user = \Yii::$app->user->id;
	if (!$user) {
	    return $this->respond(false, "User not found.");
	}

        if(!empty($type)){
            $settings = UserSetting::findAll(['userid' => $user,  'type' => $type]);
        }else{
            $settings = UserSetting::findAll(['userid' => $user]);
        }

        return $this->respond(true, '', $settings);
    }

    public function actionSetUser()
    {
        $name =  $this->getParam('name');
        $type =  $this->getParam('type');
        $value =  $this->getParam('value');

        $user = \Yii::$app->authManager->userid;
	if (!$user) $user = \Yii::$app->user->id;
	if (!$user) {
	    return $this->respond(false, "User not found.");
	}

        $setting = UserSetting::findOne([
            'name' => $name,
            'type' => $type,
            'userid' => $user,
        ]);
        if(!$setting){
            $setting = new UserSetting();
        }
        $setting->name = $name;
        $setting->type = $type;
        $setting->userid = $user;
        $setting->value = $value;

	$r = $setting->save(false);
        if($r){
            return $this->respond(true, 'success');
        }else{
            return $this->respond(false, $setting->getErrorSummary(true));
        }
    }

}
