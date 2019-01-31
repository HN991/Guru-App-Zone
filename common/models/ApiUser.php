<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "api_user".
 *
 * @property int $id
 * @property int $app
 * @property string $auth
 * @property string $auth_reference
 * @property string $displayName
 * @property string $username
 * @property string $email
 * @property string $phone
 * @property string $password
 * @property array $meta
 * @property int $confirmed
 * @property int $email_verified
 * @property int $phone_verified
 * @property string $hps
 * @property int $blocked
 * @property string $created_at
 * @property string $updated_at
 *
 * @property ApiKey[] $apiKeys
 * @property App $app0
 * @property Order[] $orders
 * @property Point[] $points
 * @property Transaction[] $transactions
 * @property UserSetting[] $userSettings
 */
class ApiUser extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'api_user';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['app', 'confirmed', 'email_verified', 'phone_verified', 'blocked'], 'integer'],
            [['auth'], 'required'],
            [['meta', 'created_at', 'updated_at'], 'safe'],
            [['auth'], 'string', 'max' => 20],
            [['auth_reference', 'password'], 'string', 'max' => 256],
            [['displayName', 'email'], 'string', 'max' => 250],
            [['username'], 'string', 'max' => 50],
            [['phone'], 'string', 'max' => 12],
            [['hps'], 'string', 'max' => 64],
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
            'auth' => 'Auth',
            'auth_reference' => 'Auth Reference',
            'displayName' => 'Display Name',
            'username' => 'Username',
            'email' => 'Email',
            'phone' => 'Phone',
            'password' => 'Password',
            'meta' => 'Meta',
            'confirmed' => 'Confirmed',
            'email_verified' => 'Email Verified',
            'phone_verified' => 'Phone Verified',
            'hps' => 'Hps',
            'blocked' => 'Blocked',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getApiKeys()
    {
        return $this->hasMany(ApiKey::className(), ['userid' => 'id']);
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
    public function getOrders()
    {
        return $this->hasMany(Order::className(), ['userid' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPoints()
    {
        return $this->hasMany(Point::className(), ['user' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTransactions()
    {
        return $this->hasMany(Transaction::className(), ['userid' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUserSettings()
    {
        return $this->hasMany(UserSetting::className(), ['userid' => 'id']);
    }
}
