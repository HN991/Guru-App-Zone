<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "product_serial".
 *
 * @property int $id
 * @property int $product
 * @property string $serial
 * @property int $count
 * @property int $usage
 * @property int $active
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Product $product0
 */
class ProductSerial extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'product_serial';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['product', 'count', 'usage', 'active'], 'integer'],
            [['serial'], 'required'],
            [['created_at', 'updated_at'], 'safe'],
            [['serial'], 'string', 'max' => 255],
            [['product'], 'exist', 'skipOnError' => true, 'targetClass' => Product::className(), 'targetAttribute' => ['product' => 'id']],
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
            'serial' => 'Serial',
            'count' => 'Count',
            'usage' => 'Usage',
            'active' => 'Active',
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
}
