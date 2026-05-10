<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%tasks}}`.
 */
class m260406_133853_add_column_to_tasks_table extends Migration
{
    /**
     * {@inheritdoc}
     */



    public function safeUp()
    {
        $this->addColumn('tasks','board_id',$this->integer()->notNull()->defaultValue(1));
        $this->addForeignKey('FK_BOARD_ID','tasks','board_id','task_board','id');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('tasks','board_id');
        $this->dropForeignKey('FK_BOARD_ID','tasks');
    }
}
