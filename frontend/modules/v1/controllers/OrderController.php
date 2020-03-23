<?php

namespace frontend\modules\v1\controllers;

use yii\filters\AccessControl;

use common\models\ApiUser;
use common\models\Order;
use common\models\OrderItem;
use common\models\Product;
use common\models\Purchase;
use common\models\Transaction;
use common\models\ProductSerial;
use common\models\SerialUsage;
use common\models\MobilePurchaseToken;

use Exception;

class OrderController extends BaseController
{

    const validator_dialog = "/^07(7|6)\d{7}$/gi";
    const validator_mobitel= "/^07(0|1)\d{7}$/gi}";

    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['access'] = [
            'class' => AccessControl::className(),
            'only' => ['order', 'update-payment', 'buy', 'purchases'],
            'rules' => [
                [
                    'allow' => true,
                    'actions' => ['order', 'update-payment', 'buy', 'purchases', 'serial-activate'],
                    'roles' => ['?'],
                ],
                [
                    'allow' => true,
                    'actions' => ['order', 'update-payment', 'buy', 'purchases', 'serial-activate'],
                    'roles' => ['@'],
                ],
            ],
        ];

        $behaviors['authenticator']['except'][] = 'app';

        return $behaviors;
    }

    /* public function actionOrder()
    {
        if(!$cart = $this->getParam('cart')){
            return $this->respond(false, 'Cart not found.');
        }

        if(count($cart) == 0){
            return $this->respond(false, 'Cart is empty.');
        }

        $tx = \Yii::$app->db->beginTransaction();
        try{

            $order = new Order();
            $order->userid = \Yii::$app->user->id;
            if(!$order->save()){
                throw new Exception("Sorry, something went wrong. Please try again", 0, $order->getErrors());
            }
            $total = 0;
            foreach ($cart as $item){

                if($product = Product::findOne($cart->prodcut)) {
                    $orderitem = new OrderItem();
                    $orderitem->orderid = $order->id;
                    $orderitem->productid = $item['prodcut'];
                    $orderitem->quantity = $item['quantity'];
                    $orderitem->sub_total = ($item['quantity'] * $product->price);
                    $total += $orderitem->sub_total;
                    if(!$orderitem->save()){
                        throw new Exception("Sorry, something went wrong. Please try again", 0, $orderitem->getErrors());
                    }
                }
            }

            $order->total = $total;
            if(!$order->save()){
                throw new Exception("Sorry, something went wrong. Please try again", 0, $order->getErrors());
            }

            $tx->commit();
            return $this->respond(true, "Order Placed successfully. Ref: {$order->id}", [
                'id' => $order->id,
                'total' => $order->total
            ]);
        }catch (Exception $ex){
            $tx->rollBack();
            return $this->respond(false, $ex->getMessage(), null, $ex->getTrace());
        }
    } */

    public function actionUpdatePayment()
    {
    }

    public function actionBuy(){
        if(!$productid = $this->getParam('product')){
            return $this->respond(false, 'Product ID should be specified.');
        }
        
        if(!$product = Product::findOne($productid)){
            return $this->respond(false, 'Product not found.');
        }

        $userid = isset(\Yii::$app->authManager) ? \Yii::$app->authManager->userid : (isset(\Yii::$app->user) ? \Yii::$app->user->id : false);
        if (!$userid) $userid = \Yii::$app->user->id;
        if (!$userid) {
            return $this->respond(false, "User not found.");
        }
        $user = ApiUser::findOne($userid);
        if(!$user){
            return $this->respond(false, "User not found.");
        }
        
        $hps = $user->hps;

        $phone = $this->getParam('phone');
        if (!empty($phone) && strlen($phone) == 10) $phone = substr($phone, -9);

        $otp = $this->getParam('otp');
        /* if($phone && (substr($user->phone, -9) == $phone) && $user->phone_verified == 1) {     // using same mobile when he registerd.
            // Users same hps
            $hps = $user->hps;

        } else  */if($phone) {    // Uses of custom mobile number
            $phone = substr($user->phone, -9 == $phone);

            $mPurchase = MobilePurchaseToken::findOne(['phone' => $phone]);

            if(!$mPurchase || ($mPurchase && !$otp && $mPurchase->phone_verified == 0)){    // Send otp
                if (\Yii::$app->guru->authMobile($phone)){
                    $mPurchase = new MobilePurchaseToken();
                    $mPurchase->phone = $phone;
                    $mPurchase->save(false);
                    return $this->respond(true,"We sent you a sms with the OTP", 'OTP');
                } else 
                    return $this->respond(false, "Error sending OTP. Please try again.");

            } else if ($mPurchase && $mPurchase->phone_verified == 1){ // ok cool. We can use this mobile to do the perchase
                $hps = $mPurchase->hps;
    
            } else if ($mPurchase && $otp && $mPurchase->phone_verified == 0){    // Verify Mobile otp
                try {
                    $hps = \Yii::$app->guru->verifyMobile($phone, $otp);
                    if ($hps){
                        $user->hps = $mPurchase->hps = $hps;    // Updating hps to user
                        $mPurchase->phone_verified = 1;
                        $mPurchase->save(false);
                        
                        $user->save(false);
                    } else {
                        return $this->respond(false, "Invalid OTP");
                    }
                } catch (\Throwable $th) {
                    return $this->respond(false, "Invalid OTP");
                }
                
            } else { // any other error
                return $this->respond(false, "Error sending OTP. Please try again.");
            }

        } else if(empty($user->phone) || $user->phone_verified == 0 || !$phone){
            return $this->respond(false, 'Phone no not verified. Please verify before payments.');
        } else {
            $phone = substr($user->phone, -9);
        }

        if ($user->app !== $product->app){
            return $this->respond(false, "Not a valid product for the app.");
        }

        $ret = new \stdClass();
        $ret->product = $product->id;
        $ret->name = $product->name;
        $ret->price = $product->price;

        $purchase = Purchase::find()
        ->where([
            'app' => $user->app,
            'userid' => $user->id,
            'product' => $product->id,
            'method' => 'phone',
        ])
        ->one();
        if ($purchase && $purchase->status == Purchase::STATUS_ACTIVE){
            $ret->activation = $purchase->id;
            return $this->respond(true, "Already Activated", $ret);
        }
        
        $transaction = new Transaction();
        $transaction->app = $user->app;
        $transaction->userid = $user->id;
        $transaction->product = $product->id;
        $transaction->amount = $product->price;
        $transaction->method = 'phone';
        $transaction->payment_reference = $hps;
        $transaction->payment_status = Transaction::STATUS_PENDING;
        if(!$transaction->save(false)){
            return $this->respond(false, 'Something went wrong. Please try again.', $transaction->getErrors());
        }

        $purchase = new Purchase();
        $purchase->app = $user->app;
        $purchase->product = $product->id;
        $purchase->userid = $user->id;
        $purchase->method = 'phone';
        $purchase->status = Purchase::STATUS_PENDING;
        $purchase->updated_at = date('Y:m:d h:i:s');
        $purchase->transaction_id = $transaction->id;
        $purchase->save(false);
        if(!$purchase->save(false)){
            return $this->respond(false, 'Something went wrong. Please try again.', $purchase->getErrors());
        }
        $ret->activation = $purchase->id;


        try{
            $ignore_list = \Yii::$app->params['payment_ignore'];
            if (in_array(substr($phone, -9), $ignore_list)){
                $purchase->status = Purchase::STATUS_ACTIVE;
                $purchase->save(false);
                $transaction->payment_status = Transaction::STATUS_ACTIVE;
                $transaction->save(false);
                return $this->respond(true, "Success for test numbers.", $ret);
            }
            if(\Yii::$app->guru->charge($transaction)){
                $purchase->status = Purchase::STATUS_ACTIVE;
                $purchase->save(false);
                $transaction->payment_status = Transaction::STATUS_ACTIVE;
                $transaction->save(false);
                return $this->respond(true, '', $ret);
            } else {
                return $this->respond(false);
            }
        } catch (Exception $ex){
            return $this->respond(false, $ex->getMessage());
        }

    }

    public function actionSerialActivate()
    {
        $product_id = $this->getParam('product');
        $serial_str = $this->getParam('serial');
        
        $user = ApiUser::findOne(\Yii::$app->user->id);

        $params = ['app' => $user->app, 'id' => $product_id ];
        //$params['active'] = isset(\Yii::$app->production) && \Yii::$app->production == false ? 1 : 0;
        $params['active'] = 1;

        $product = Product::find()->where($params)->one();
        if ($product){

            $params = ['product' => $product_id, 'serial' => $serial_str];
            //$params['active'] = isset(\Yii::$app->production) && \Yii::$app->production == false ? 1 : 0;
            $params['active'] = 1;

            $serial = ProductSerial::find()->where($params)->one();
            if ($serial){
                if ($serial->count > $serial->usage){

                    $oldPurchase = Purchase::find()
                    ->select('purchase.*')
                    ->where([
                        'purchase.app' => $user->app,
                        'purchase.userid' => $user->id,
                        'purchase.product' => $product->id,
                        'purchase.method' => 'serial',
                        'serial_usage.id' => $serial->id,
                        //'status' => Purchase::STATUS_ACTIVE,
                    ])
                    ->innerJoin('serial_usage', 'serial_usage.purchase_id = purchase.id and serial_usage.userid = purchase.userid ')
                    ->one();

                    if ($oldPurchase && $oldPurchase->status == Transaction::STATUS_ACTIVE){
                        return $this->respond(true, 'Already activated', ['product' => $product_id, 'serial' => $serial_str, 'activation' => $oldPurchase->id]);
                    }

                    $transaction = new Transaction();
                    $transaction->app = $user->app;
                    $transaction->userid = $user->id;
                    $transaction->product = $product->id;
                    $transaction->amount = $product->price;
                    $transaction->method = 'serial';
                    $transaction->payment_reference = $user->hps;
                    $transaction->payment_status = Transaction::STATUS_ACTIVE;
                    if(!$transaction->save(false)){
                        return $this->respond(false, 'Something went wrong. Please try again.', $transaction->getErrors());
                    }
                    if (!$oldPurchase){
                        $purchase = new Purchase();
                        $purchase->app = $user->app;
                        $purchase->product = $product->id;
                        $purchase->userid = $user->id;
                        $purchase->method = 'serial';
                        $purchase->updated_at = date('Y:m:d h:i:s');
                    } else {
                        $purchase = $oldPurchase;
                    }
                    $purchase->transaction_id = $transaction->id;
                    $purchase->status = Purchase::STATUS_ACTIVE;
                    if(!$purchase->save(false)){
                        return $this->respond(false, 'Something went wrong. Please try again.', $purchase->getErrors());
                    }

                    $serial->usage = $serial->usage + 1;
                    $serial->save(false);
                    
                    $usage = new SerialUsage();
                    $usage->serial_id = $serial->id;
                    $usage->purchase_id = $transaction->id;
                    $usage->userid = $user->id;
                    $usage->save(false);

                    return $this->respond(true, '', ['product' => $product_id, 'serial' => $serial_str, 'activation' => $purchase->id]);
                } else 
                return $this->respond(false, 'Serial usage limit exceeded');
            } else 
            return $this->respond(false, 'Serial not found');
        } else
        return $this->respond(false, 'Product not found');
    }

    public function actionPurchases(){
        $userid = \Yii::$app->user->id;
        if (!$userid) {
            return $this->respond(false, "User not found.");
        }
        $user = ApiUser::findOne($userid);

        $transactions = Purchase::find()->where([
            'userid' => $user,
            'app' => $user->app,
        ])->andWhere([
            'or',
            ['status' => Purchase::STATUS_ACTIVE],
            ['status' => Purchase::STATUS_DEACTIVATED],
        ])->all();
        return $this->respond(true, '', $transactions);
    }
}