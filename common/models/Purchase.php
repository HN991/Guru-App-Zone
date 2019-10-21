<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "purchase".
 *
 * @property int $id
 * @property int $product
 * @property int $transaction_id
 * @property int $userid
 * @property string $method
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Product $product0
 * @property Transaction $transaction
 * @property User $user
 */
class Purchase extends \yii\db\ActiveRecord
{
    const STATUS_PENDING 		    = 0;
    const STATUS_ACTIVE	 		    = 1;
    const STATUS_DEACTIVATE_PENDING	= 2;
    const STATUS_DEACTIVATED 		= 3;
    const STATUS_PAYMENT_FAILD 		= 4;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'purchase';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['product', 'transaction_id', 'userid'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['method'], 'string', 'max' => 255],
            [['product'], 'exist', 'skipOnError' => true, 'targetClass' => Product::className(), 'targetAttribute' => ['product' => 'id']],
            [['transaction_id'], 'exist', 'skipOnError' => true, 'targetClass' => Transaction::className(), 'targetAttribute' => ['transaction_id' => 'id']],
            [['userid'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['userid' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'product' => 'Product',
            'transaction_id' => 'Transaction ID',
            'userid' => 'Userid',
            'method' => 'Method',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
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
    public function getTransaction()
    {
        return $this->hasOne(Transaction::className(), ['id' => 'transaction_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'userid']);
    }
}
