<?php

use yii\db\Migration;

/**
 * Class m190124_184144_api_key
 */
class m190124_184144_api_key extends Migration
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

        $this->createTable('api_key', array(
            'id' => $this->primaryKey(11),
            'userid' => $this->integer(11)->notNull(),
            'token' => $this->string(256)->notNull(),
            'created_at' => $this->timestamp(),
        ), $tableOptions);

        $this->addForeignKey('fdx-api_key-api_user', 'api_key', 'userid', 'api_user', 'id');

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        return $this->dropTable('api_key');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190124_184144_api_key cannot be reverted.\n";

        return false;
    }
    */
}
