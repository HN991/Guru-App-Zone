<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "mobile_purchase_token".
 *
 * @property int $id
 * @property string $phone
 * @property string $hps
 * @property int $phone_verified
 * @property string $created_at
 */
class MobilePurchaseToken extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'mobile_purchase_token';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['phone_verified'], 'integer'],
            [['created_at'], 'safe'],
            [['phone'], 'string', 'max' => 12],
            [['hps'], 'string', 'max' => 64],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'phone' => 'Phone',
            'hps' => 'Hps',
            'phone_verified' => 'Phone Verified',
            'created_at' => 'Created At',
        ];
    }
}
