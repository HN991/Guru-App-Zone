<?php

use yii\db\Migration;

/**
 * Class m191018_050536_product_group
 */
class m191018_050536_product_group extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('product', 'group', $this->string()->after('name'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        return $this->dropColumn('product', 'group');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m191018_050536_product_group cannot be reverted.\n";

        return false;
    }
    */
}
