<?php

use yii\db\Migration;

/**
 * Class m190131_003124_app
 */
class m190131_003124_app extends Migration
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

        $this->createTable('app', array(
            'id' => $this->primaryKey(11),
            'name' => $this->string(100)->notNull(),
            'owner' => $this->integer(11),
            'owner_name' => $this->string(250)->null(),
            'owner_email' => $this->string(250)->null(),
            'apikey' => $this->string(250)->null(),
            'active' => $this->integer(1)->defaultValue(1),
            'created_by' => $this->integer(11),
            'updated_by' => $this->integer(11),
            'created_at' => $this->timestamp(),
            'updated_at' => $this->timestamp()->null(),
        ), $tableOptions);

        $this->addForeignKey('fkey-owner-app','app', 'id', 'user', 'id');
        $this->addForeignKey('fkey-api_user-app','api_user', 'app', 'app', 'id');
        $this->addForeignKey('fkey-app_setting-app','app_setting', 'app', 'app', 'id');
        $this->addForeignKey('fkey-user_setting-app','user_setting', 'app', 'app', 'id');
        $this->addForeignKey('fkey-product-app','product', 'app', 'app', 'id');
        $this->addForeignKey('fkey-order-app','order', 'app', 'app', 'id');


    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        return $this->dropTable('app');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190131_003124_app cannot be reverted.\n";

        return false;
    }
    */
}
