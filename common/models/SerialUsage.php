<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "serial_usage".
 *
 * @property int $id
 * @property int $serial_id
 * @property int $user
 * @property string $created_at
 */
class SerialUsage extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'serial_usage';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['serial_id', 'user'], 'integer'],
            [['user'], 'required'],
            [['created_at'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'serial_id' => 'Serial ID',
            'user' => 'User',
            'created_at' => 'Created At',
        ];
    }
}
