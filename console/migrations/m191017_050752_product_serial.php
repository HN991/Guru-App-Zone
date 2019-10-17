<?php

use yii\db\Migration;

/**
 * Class m191017_050752_product_serial
 */
class m191017_050752_product_serial extends Migration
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

        $this->createTable('product_serial', array(
            'id' => $this->primaryKey(11),
            'product' => $this->integer(11),
            'serial' => $this->string()->notnull(),
            'count' => $this->integer(11)->defaultValue(1),
            'usage' => $this->integer(11)->defaultValue(0),
            'active' => $this->integer(1)->defaultValue(1),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
        ), $tableOptions);

        $this->addForeignKey('fkey-serial-product','product_serial', 'product', 'product', 'id');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        return $this->dropTable('product_serial');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m191017_050752_product_serial cannot be reverted.\n";

        return false;
    }
    */
}
