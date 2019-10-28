<?php

use yii\db\Migration;

/**
 * Class m191028_075651_user_settings_long_values
 */
class m191028_075651_user_settings_long_values extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('user_setting', 'value', $this->text()->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        return true;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m191028_075651_user_settings_long_values cannot be reverted.\n";

        return false;
    }
    */
}
