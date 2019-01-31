<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "api_key".
 *
 * @property int $id
 * @property int $userid
 * @property string $token
 * @property string $created_at
 *
 * @property ApiUser $user
 */
class ApiKey extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'api_key';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['userid', 'token'], 'required'],
            [['userid'], 'integer'],
            [['created_at'], 'safe'],
            [['token'], 'string', 'max' => 256],
            [['userid'], 'exist', 'skipOnError' => true, 'targetClass' => ApiUser::className(), 'targetAttribute' => ['userid' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'userid' => 'Userid',
            'token' => 'Token',
            'created_at' => 'Created At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(ApiUser::className(), ['id' => 'userid']);
    }
}
