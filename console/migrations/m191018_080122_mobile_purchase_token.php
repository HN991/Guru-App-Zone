<?php

use yii\db\Migration;

/**
 * Class m191018_080122_mobile_purchase_token
 */
class m191018_080122_mobile_purchase_token extends Migration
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

        $this->createTable('mobile_purchase_token', array(
            'id' => $this->primaryKey(11),
            'phone' => $this->string(12),
            'hps' => $this->char(64),
            'phone_verified' => $this->integer(1)->defaultValue(0),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
        ), $tableOptions);

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        return $this->dropTable('mobile_purchase_token');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m191018_080122_mobile_purchase_token cannot be reverted.\n";

        return false;
    }
    */
}
