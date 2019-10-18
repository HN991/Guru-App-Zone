<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "product".
 *
 * @property int $id
 * @property int $app
 * @property string $name
 * @property string $group
 * @property string $thumb
 * @property string $price
 * @property string $meta
 * @property int $active
 * @property int $created_by
 * @property int $updated_by
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Order[] $orders
 * @property App $app0
 * @property ProductSerial[] $productSerials
 * @property Transaction[] $transactions
 */
class Product extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'product';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['app', 'active', 'created_by', 'updated_by'], 'integer'],
            [['name'], 'required'],
            [['price'], 'number'],
            [['created_at', 'updated_at'], 'safe'],
            [['name'], 'string', 'max' => 100],
            [['group', 'meta'], 'string', 'max' => 255],
            [['thumb'], 'string', 'max' => 250],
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
            'name' => 'Name',
            'group' => 'Group',
            'thumb' => 'Thumb',
            'price' => 'Price',
            'meta' => 'Meta',
            'active' => 'Active',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOrders()
    {
        return $this->hasMany(Order::className(), ['product' => 'id']);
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
    public function getProductSerials()
    {
        return $this->hasMany(ProductSerial::className(), ['product' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTransactions()
    {
        return $this->hasMany(Transaction::className(), ['product' => 'id']);
    }
}
