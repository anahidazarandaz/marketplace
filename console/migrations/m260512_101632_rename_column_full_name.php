<?php

use yii\db\Migration;

class m260512_101632_rename_column_full_name extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m260512_101632_rename_column_full_name cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m260512_101632_rename_column_full_name cannot be reverted.\n";

        return false;
    }
    */
}
