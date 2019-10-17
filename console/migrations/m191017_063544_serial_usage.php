<?php

use yii\db\Migration;

/**
 * Class m191017_063544_serial_usage
 */
class m191017_063544_serial_usage extends Migration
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

        $this->createTable('serial_usage', array(
            'id' => $this->primaryKey(11),
            'serial_id' => $this->integer(11),
            'userid' => $this->integer(11)->notnull(),
            'transaction_id' => $this->integer(11),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
        ), $tableOptions);

        //$this->addForeignKey('fkey-serial-product-usage','serial_usage', 'product_serial', 'serial_id', 'id');

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        return $this->dropTable('serial_usage');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m191017_063544_serial_usage cannot be reverted.\n";

        return false;
    }
    */
}
