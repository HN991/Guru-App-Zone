<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "order".
 *
 * @property int $id
 * @property int $app
 * @property int $userid
 * @property int $product
 * @property string $total
 * @property string $payment_method
 * @property string $payment_reference
 * @property int $payment_status
 * @property string $created_at
 * @property string $updated_at
 *
 * @property ApiUser $user
 * @property Product $product0
 * @property App $app0
 */
class Order extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'order';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['app', 'userid', 'product', 'payment_status'], 'integer'],
            [['total'], 'number'],
            [['created_at', 'updated_at'], 'safe'],
            [['payment_method'], 'string', 'max' => 12],
            [['payment_reference'], 'string', 'max' => 150],
            [['userid'], 'exist', 'skipOnError' => true, 'targetClass' => ApiUser::className(), 'targetAttribute' => ['userid' => 'id']],
            [['product'], 'exist', 'skipOnError' => true, 'targetClass' => Product::className(), 'targetAttribute' => ['product' => 'id']],
            [['app'], 'exist', 'skipOnError' => true, 'targetClass' => App::className(), 'targetAttribute' => ['app' => 'id']],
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
            'total' => 'Total',
            'payment_method' => 'Payment Method',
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
    public function getProduct0()
    {
        return $this->hasOne(Product::className(), ['id' => 'product']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getApp0()
    {
        return $this->hasOne(App::className(), ['id' => 'app']);
    }
}
