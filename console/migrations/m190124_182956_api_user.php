<?php

use yii\db\Migration;

/**
 * Class m190124_182956_api_user
 */
class m190124_182956_api_user extends Migration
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

        $this->createTable('api_user', array(
            'id' => $this->primaryKey(11),
            'app' => $this->integer(11),
            'auth' => $this->string(20)->notNull(),
            'auth_reference' => $this->string(256),
            'displayName' => $this->string(250),
            'username' => $this->string(50),
            'email' => $this->string(250),
            'phone' => $this->string(12),
            'password' => $this->string(256),
            'meta' => $this->json(),
            'confirmed' => $this->integer(1)->defaultValue(0),
            'email_verified' => $this->integer(1)->defaultValue(0),
            'phone_verified' => $this->integer(1)->defaultValue(0),
            'hps' => $this->char(64),
            'blocked' => $this->integer(1)->defaultValue(0),
            'created_at' => $this->timestamp(),
            'updated_at' => $this->timestamp()->null(),
        ), $tableOptions);

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        return $this->dropTable('api_user');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190124_182956_api_user cannot be reverted.\n";

        return false;
    }
    */
}
