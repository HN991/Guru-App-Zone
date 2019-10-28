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
            'only' => ['app', 'user', 'set-user', 'remove-user'],
            'rules' => [
                [
                    'allow' => true,
                    'actions' => ['app'],
                    'roles' => ['?'],
                ],
                [
                    'allow' => true,
                    'actions' => ['user', 'set-user', 'remove-user'],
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
	    $name =  $this->getParam('name');

        $params = ['app' => $app->id];
        if(!empty($type)) $params['type'] = $type;
        if(!empty($name)) $params['name'] = $name;
        $settings = AppSetting::findAll($params);

        return $this->respond(true, '', $settings);
    }

    public function actionUser()
    {
        $settings = [];
        $type =  $this->getParam('type');
	    $name =  $this->getParam('name');
        $app = \Yii::$app->get("app");

        $user = isset(\Yii::$app->authManager) ? \Yii::$app->authManager->userid : (isset(\Yii::$app->user) ? \Yii::$app->user->id : false);
        if (!$user) {
            return $this->respond(false, "User not found.");
        }

        $params = ['userid' => $user, 'app' => $app->id];

        if(!empty($type)) $params['type'] = $type;
        if(!empty($name)) $params['name'] = $name;

        $settings = UserSetting::findAll($params);

        return $this->respond(true, '', $settings);
    }

    public function actionSetUser()
    {
	    $name =  $this->getParam('name');
        $type =  $this->getParam('type');
        $value =  $this->getParam('value');

        $userid = isset(\Yii::$app->authManager) ? \Yii::$app->authManager->userid : (isset(\Yii::$app->user) ? \Yii::$app->user->id : false);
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

    public function actionRemoveUser(){
	    $name = $this->getParam('name');
        $type = $this->getParam('type');

        $userid = isset(\Yii::$app->authManager) ? \Yii::$app->authManager->userid : (isset(\Yii::$app->user) ? \Yii::$app->user->id : false);
        if (!$userid) {
            return $this->respond(false, "User not found.");
        }

        $user = ApiUser::findOne(['id' => $userid]);
        if (!$user) {
            return $this->respond(false, "User not found.");
        }

        $setting = UserSetting::find()->where([
            'name' => $name,
            'type' => $type,
            'userid' => $user->id,
        ])->one();
        if ($setting){
            return $this->respond($setting->delete(), '');
        } else {
            return $this->respond(false, $setting->getErrorSummary(true));
        }
    }

}
