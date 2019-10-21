<?php

namespace frontend\modules\v1\controllers;


use common\models\ApiKey;
use common\models\ApiUser;
use yii\filters\AccessControl;

class AuthController extends BaseController
{


    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['access'] = [
            'class' => AccessControl::className(),
            'only' => ['login-phone', 'logout'],
            'rules' => [
                [
                    'allow' => true,
                    'actions' => ['login-phone', 'verify-phone'],
                    'roles' => ['?'],
                ],
                [
                    'allow' => true,
                    'actions' => ['logout'],
                    'roles' => ['@'],
                ],
            ],
        ];

        $behaviors['authenticator']['except'][] = 'login-phone';
        $behaviors['authenticator']['except'][] = 'verify-phone';


        return $behaviors;
    }

    public function actionLoginPhone(){

        $app = \Yii::$app->get("app");
        $phone =  $this->getParam('phone');
        if(!$user = ApiUser::findOne(['phone' => $phone, 'app' => $app->id ])){
            $user = new ApiUser();
            $user->auth =  'phone';
            $user->phone =  $phone;
            $user->app =  $app->id;
            $user->confirmed = 0;
            if($user->save(false) && \Yii::$app->guru->authMobile($phone)){
                return $this->respond(true,"We sent you a sms with the OTP");
            }
        }else{
            //resend token
            if(\Yii::$app->guru->authMobile($phone)){
                return $this->respond(true,"We sent you a sms with the OTP");
            }
        }
        // $otpg = $this->OtpGenerator($user->id, $user->phone);
        // $otp = $otpg->now();
        // return $this->respond(true,"We sent you an sms with OTP ($otp) code.");

        return $this->respond(false,"Sorry, something went wrong. Please try again", $phone);
    }

    public function actionVerifyPhone(){
	    $app = \Yii::$app->get("app");
        $phone =  $this->getParam('phone');
        $otp =  $this->getParam('otp');
        $user = ApiUser::findOne(['phone' => $phone, 'app' => $app->id ]);
        if($user->save(false)){
            try{
                $hps = \Yii::$app->guru->verifyMobile($phone, $otp);
                if($user->confirmed == 0){
                    $user->confirmed = 1;
                }
                $user->hps = $hps;
                $user->phone_verified = 1;
                $user->lastlogin = date('Y-m-d h:i:s');
                $user->loginexpire = date('Y-m-d h:i:s', strtotime("+1 week"));
                $user->save(false);
                //generate key
                $apikey = new ApiKey();
                $apikey->userid = $user->id;
                $apikey->token = md5(time(). 'rnnDstr#((012' . $user->id);
                if($apikey->save(true)){
                    return $this->respond(true, '', $apikey->token);
                }else{
                    return $this->respond(false,"Sorry, something went wrong. Please try again", null, $apikey->getErrors());
                }
            }catch (\Exception $ex){
                return $this->respond(false,$ex->getMessage());

            }
        }else{
            return $this->respond(false,"Sorry, something went wrong. Please try again");
        }
    }

    public function actionVerifyToken()
    {
	    $app = \Yii::$app->get("app");
        $token = $this->getParam('token');
        $valid = ApiKey::findOne(['token' => $token ]);
        if($valid){
            return $this->respond(true, $token);
        }else{
            return $this->respond(false, "Token not valid.");
        }

    }

    public function actionValidateToken()
    {
	    $app = \Yii::$app->get("app");
        $token = $this->getParam('token');
        $valid = ApiKey::findOne(['token' => $token]);
        if($valid){
            $user = ApiUser::find()->where(['id'=>$valid->userid, 'app' => $app->id])->andWhere(['>', 'loginexpire', date('Y:m:d h:i:s', strtotime('+1 hour')) ]);
            //var_dump($user->createCommand()->getRawSql()); exit;
            $user = $user->one();
            if ($user){
                return $this->respond(true, $token);
            }
            return $this->respond(false, "Token not valid.");
        }else{
            return $this->respond(false, "Token not valid.");
        }

    }

    public function actionLogout()
    {

    }


//    private function OtpGenerator($id, $phone){
//        $hash = base64_encode(md5($id . $phone));
//        return TOTP::create($hash, 30);
//    }
}
