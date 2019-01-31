<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "point".
 *
 * @property int $id
 * @property int $app
 * @property int $user
 * @property int $total
 * @property string $updated_at
 *
 * @property App $app0
 * @property ApiUser $user0
 */
class Point extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'point';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['app', 'user', 'total'], 'integer'],
            [['updated_at'], 'safe'],
            [['app'], 'exist', 'skipOnError' => true, 'targetClass' => App::className(), 'targetAttribute' => ['app' => 'id']],
            [['user'], 'exist', 'skipOnError' => true, 'targetClass' => ApiUser::className(), 'targetAttribute' => ['user' => 'id']],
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
            'user' => 'User',
            'total' => 'Total',
            'updated_at' => 'Updated At',
        ];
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
    public function getUser0()
    {
        return $this->hasOne(ApiUser::className(), ['id' => 'user']);
    }
}
