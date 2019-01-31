<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "app_setting".
 *
 * @property int $id
 * @property int $app
 * @property string $name
 * @property string $type
 * @property string $value
 * @property string $created_at
 * @property string $updated_at
 */
class AppSetting extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'app_setting';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['app'], 'integer'],
            [['name'], 'required'],
            [['created_at', 'updated_at'], 'safe'],
            [['name'], 'string', 'max' => 100],
            [['type'], 'string', 'max' => 12],
            [['value'], 'string', 'max' => 250],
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
            'name' => 'Name',
            'type' => 'Type',
            'value' => 'Value',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }
}
