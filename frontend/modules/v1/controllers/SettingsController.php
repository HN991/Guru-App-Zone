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
        if(empty($type)){
            $settings = AppSetting::findAll([ 'type' => $type]);
        }else{
            $settings = AppSetting::findAll([]);
        }
        return $this->respond(true, '', $settings);
    }

    public function actionUser()
    {
        $settings = [];
        $type =  $this->getParam('type');
        if(empty($type)){
            $settings = UserSetting::findAll(['userid' => \Yii::$app->authManager->userid,  'type' => $type]);
        }else{
            $settings = UserSetting::findAll(['userid' => \Yii::$app->authManager->userid]);
        }

        return $this->respond(true, '', $settings);
    }

    public function actionSetUser()
    {
        $name =  $this->getParam('name');
        $type =  $this->getParam('type');
        $value =  $this->getParam('value');
        $user = \Yii::$app->authManager->userid;

        $setting = UserSetting::findOne([
            'name' => $name,
            'type' => $type,
            'userid' => $user,
        ]);
        if($setting == null){
            $setting = new UserSetting();
            $setting->name = $name;
            $setting->type = $type;
            $setting->userid = $user;
        }
        $setting->value = $value;
        if($setting->save()){
            return $this->respond(true, '');
        }else{
            return $this->respond(false, $setting->getErrorSummary(true));
        }
    }

}
