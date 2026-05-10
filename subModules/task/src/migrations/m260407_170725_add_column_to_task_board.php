<?php

use yii\db\Migration;


class m260407_170725_add_column_to_task_board extends Migration
{
    /**
     * {@inheritdoc}
     */


    public function safeUp()
    {
        $this->addColumn('task_board','project_id',$this->integer()->notNull()->defaultValue(3));
        $this->addForeignKey('FK_TASK_BOARDS_PROJECT_ID','task_board','project_id','projects','id','CASCADE','CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('task_board','project_id');
        $this->dropForeignKey('FK_TASK_BOARD_PROJECT_ID','task_board');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m260407_170725_add_column_to_task_board cannot be reverted.\n";

        return false;
    }
    */
}
