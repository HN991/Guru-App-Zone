<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "user_setting".
 *
 * @property int $id
 * @property int $userid
 * @property string $name
 * @property string $type
 * @property string $value
 * @property string $created_at
 * @property string $updated_at
 *
 * @property ApiUser $user
 */
class UserSetting extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'user_setting';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['userid'], 'integer'],
            [['name'], 'required'],
            [['created_at', 'updated_at'], 'safe'],
            [['name'], 'string', 'max' => 100],
            [['type'], 'string', 'max' => 12],
            [['value'], 'string', 'max' => 250],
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
            'name' => 'Name',
            'type' => 'Type',
            'value' => 'Value',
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
}
