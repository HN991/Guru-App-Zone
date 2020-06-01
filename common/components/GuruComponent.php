<?php
/**
 * Created by prabath.
 * Date: 1/31/19
 * Time: 06:09
 */

namespace common\components;


use Behat\Gherkin\Loader\YamlFileLoader;
use common\models\Transaction;
use GuzzleHttp\Client;

class GuruComponent
{


    public function sendSms($number, $message){
        return $this->sendPaymentGatewayRequest('sendsms', [
            'account' => $number,
            'sms' => $message
        ]);
    }

    public function authMobile($number){
        $response = $this->sendPaymentGatewayRequest('mobile/authorize', [
            'account' => $number,
        ]);
        $json = json_decode($response->getBody()->getContents(), true);
        return ($json['statusCode'] == 1000);
    }


    public function verifyMobile($number, $token){
        $response = $this->sendPaymentGatewayRequest('mobile/verify', [
            'account' => $number,
            'token' => $token,
        ]);
        $json = json_decode($response->getBody()->getContents(), true);
        if($json['statusCode'] == 1000){
            return $json['reference'];
        }else if($json['statusCode'] == 5421){
            throw  new \Exception('Incorrect OTP code. Please try again.');
        }else if($json['statusCode'] == 5421){
            throw  new \Exception('Incorrect OTP code. Please try again.');
        }else{
            throw  new \Exception('Sorry, something went wrong. Please try again.');
        }
    }

    /**
     * @param Transaction $transaction
     * @return bool
     */
    public function charge($transaction){
        $response = $this->sendPaymentGatewayRequest('mobile/pay', [
            'reference' => $transaction->payment_reference,
            'amount' => $transaction->amount,
            'type'  => 'ONE_TIME',
            'txid' => $transaction->id,
            'product' => $transaction->product
        ]);
        $json = json_decode($response->getBody()->getContents(), true);
        return ($json['statusCode'] == 1000);
    }


    private function sendPaymentGatewayRequest($path, $data){

        $url = \Yii::$app->params['guru.payment_url'] . $path;
        $client = new Client([
            'verify' => false
        ]);
        $res = $client->request('POST', $url, [
            'auth' => [\Yii::$app->params['guru.key'] , \Yii::$app->params['guru.secret']],
            'Content-Type' => 'application/json',
            'json' => $data]);
        if($res->getStatusCode()==200){
            return $res;
        }else{
            throw new \Exception('Server responded with '. $res->getStatusCode() . ' error');
        }
    }
}