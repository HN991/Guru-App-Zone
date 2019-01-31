<?php

use yii\db\Migration;

/**
 * Class m190128_190139_product
 */
class m190128_190139_product extends Migration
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

        $this->createTable('product', array(
            'id' => $this->primaryKey(11),
            'app' => $this->integer(11),
            'name' => $this->string(100)->notNull(),
            'thumb' => $this->string(250)->null(),
            'price' => $this->decimal(6,2)->notNull()->defaultValue(0),
            'meta' => $this->string()->null(),
            'active' => $this->integer(1)->defaultValue(1),
            'created_by' => $this->integer(11),
            'updated_by' => $this->integer(11),
            'created_at' => $this->timestamp(),
            'updated_at' => $this->timestamp()->null(),
        ), $tableOptions);


    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        return $this->dropTable('product');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190128_190139_product cannot be reverted.\n";

        return false;
    }
    */
}
