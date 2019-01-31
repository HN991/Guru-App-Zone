<?php

use yii\db\Migration;

/**
 * Class m190131_055211_transaction
 */
class m190131_055211_transaction extends Migration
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

        $this->createTable('transaction', array(
            'id' => $this->primaryKey(11),
            'app' => $this->integer(11),
            'userid' => $this->integer(11),
            'product' => $this->integer(11),
            'amount' => $this->decimal(8, 2),
            'method' => $this->char(12),
            'payment_reference' => $this->char(150),
            'payment_status' => $this->integer(4)->defaultValue(0),
            'created_at' => $this->timestamp(),
            'updated_at' => $this->timestamp()->null(),
        ), $tableOptions);

        $this->addForeignKey('fdx-transaction-app', 'transaction', 'app', 'app', 'id');
        $this->addForeignKey('fdx-transaction-api_user', 'transaction', 'userid', 'api_user', 'id');
        $this->addForeignKey('fdx-transaction-product', 'transaction', 'product', 'product', 'id');

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        return $this->dropTable('transaction');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190131_055211_transaction cannot be reverted.\n";

        return false;
    }
    */
}
