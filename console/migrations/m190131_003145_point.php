<?php

use yii\db\Migration;

/**
 * Class m190131_003145_point
 */
class m190131_003145_point extends Migration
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

        $this->createTable('point', array(
            'id' => $this->primaryKey(11),
            'app' => $this->integer(11),
            'user' => $this->integer(11),
            'total' => $this->integer(11),
            'updated_at' => $this->timestamp(),
        ), $tableOptions);

        $this->addForeignKey('fkey-point-app','point', 'app', 'app', 'id');
        $this->addForeignKey('fkey-point-user','point', 'user', 'api_user', 'id');


    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        return $this->dropTable('point');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190131_003145_point cannot be reverted.\n";

        return false;
    }
    */
}
