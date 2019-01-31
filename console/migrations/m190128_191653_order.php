<?php

use yii\db\Migration;

/**
 * Class m190128_191653_order
 */
class m190128_191653_order extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            // http://stackoverflow.com/questions/766809/whats-the-difference-between-utf8-general-ci-and-utf8-unicode-ci
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('order', array(
            'id' => $this->primaryKey(11),
            'app' => $this->integer(11),
            'userid' => $this->integer(11),
            'product' => $this->integer(11),
            'total' => $this->decimal(8, 2),
            'payment_method' => $this->char(12),
            'payment_reference' => $this->char(150),
            'payment_status' => $this->integer(2),
            'created_at' => $this->timestamp(),
            'updated_at' => $this->timestamp()->null(),
        ), $tableOptions);

        $this->addForeignKey('fdx-order-api_user', 'order', 'userid', 'api_user', 'id');
        $this->addForeignKey('fdx-order-product', 'order', 'product', 'product', 'id');

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        return $this->dropTable('order');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190128_191653_order cannot be reverted.\n";

        return false;
    }
    */
}
