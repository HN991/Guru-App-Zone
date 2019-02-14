<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "transaction".
 *
 * @property int $id
 * @property int $app
 * @property int $userid
 * @property int $product
 * @property string $amount
 * @property string $method
 * @property string $payment_reference
 * @property int $payment_status
 * @property string $created_at
 * @property string $updated_at
 *
 * @property ApiUser $user
 * @property App $app0
 * @property Product $product0
 */
class Transaction extends \yii\db\ActiveRecord
{

    const STATUS_PENDING 		= 0;
    const STATUS_ACTIVE	 		= 1;
    const STATUS_DEACTIVATE_PENDING	= 2;
    const STATUS_DEACTIVATED 		= 3;
    const STATUS_PAYMENT_FAILD 		= 4;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'transaction';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['app', 'userid', 'product', 'payment_status'], 'integer'],
            [['amount'], 'number'],
            [['created_at', 'updated_at'], 'safe'],
            [['method'], 'string', 'max' => 12],
            [['payment_reference'], 'string', 'max' => 150],
            [['userid'], 'exist', 'skipOnError' => true, 'targetClass' => ApiUser::className(), 'targetAttribute' => ['userid' => 'id']],
            [['app'], 'exist', 'skipOnError' => true, 'targetClass' => App::className(), 'targetAttribute' => ['app' => 'id']],
            [['product'], 'exist', 'skipOnError' => true, 'targetClass' => Product::className(), 'targetAttribute' => ['product' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'app' => 'App',
            'userid' => 'Userid',
            'product' => 'Product',
            'amount' => 'Amount',
            'method' => 'Method',
            'payment_reference' => 'Payment Reference',
            'payment_status' => 'Payment Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(ApiUser::className(), ['id' => 'userid']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getApp0()
    {
        return $this->hasOne(App::className(), ['id' => 'app']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProduct0()
    {
        return $this->hasOne(Product::className(), ['id' => 'product']);
    }
}
