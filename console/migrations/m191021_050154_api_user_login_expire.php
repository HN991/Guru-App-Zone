<?php

use yii\db\Migration;

/**
 * Class m191021_050154_api_user_login_expire
 */
class m191021_050154_api_user_login_expire extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('api_user', 'lastlogin', $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'));
        $this->addColumn('api_user', 'loginexpire', $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'));
        $this->alterColumn('api_user', 'created_at', $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        return $this->dropColumn('api_user', 'lastlogin') && $this->dropColumn('api_user', 'loginexpire') && $this->alterColumn('api_user', 'created_at', $this->timestamp());
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m191021_050154_api_user_login_expire cannot be reverted.\n";

        return false;
    }
    */
}
