<?php

use yii\db\Migration;

/**
 * Class m191021_064121_purchase
 */
class m191021_064121_purchase extends Migration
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

        $this->createTable('purchase', array(
            'id' => $this->primaryKey(11),
            'app' => $this->integer(11),
            'product' => $this->integer(11),
            'transaction_id' => $this->integer(11)->null(),
            'userid' => $this->integer(11),
            'method' => $this->string(),
            'status' => $this->integer(4)->defaultValue(0),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->null(),
        ), $tableOptions);

        $this->addForeignKey('fkey-purchase-app', 'purchase', 'app', 'app', 'id');
        $this->addForeignKey('fkey-purchase-product','purchase', 'product', 'product', 'id');
        $this->addForeignKey('fkey-purchase-userid','purchase', 'userid', 'api_user', 'id');
        $this->addForeignKey('fkey-purchase-transaction','purchase', 'transaction_id', 'transaction', 'id');

        $this->renameColumn('serial_usage', 'transaction_id', 'purchase_id');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->renameColumn('serial_usage', 'purchase_id', 'transaction_id');
        return $this->dropTable('purchase');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m191021_064121_purchase cannot be reverted.\n";

        return false;
    }
    */
}
