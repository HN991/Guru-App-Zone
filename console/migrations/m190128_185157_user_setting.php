<?php

use yii\db\Migration;

/**
 * Class m190128_185157_user_setting
 */
class m190128_185157_user_setting extends Migration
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

        $this->createTable('user_setting', array(
            'id' => $this->primaryKey(11),
            'userid' => $this->integer(11),
            'app' => $this->integer(11),
            'name' => $this->string(100)->notNull(),
            'type' => $this->string(12)->null(),
            'value' => $this->string(250)->null(),
            'created_at' => $this->timestamp(),
            'updated_at' => $this->timestamp()->null(),
        ), $tableOptions);

        $this->addForeignKey('fdx-setting-api_user', 'user_setting', 'userid', 'api_user', 'id');

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        return $this->dropTable('user_setting');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190128_185157_user_setting cannot be reverted.\n";

        return false;
    }
    */
}
