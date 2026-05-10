<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%subtask}}`.
 */
class m260330_093553_create_subtask_table extends Migration
{
    /**
     * {@inheritdoc}
     */



    public function safeUp()
    {
        $this->createTable('subtask', [
            'id' => $this->primaryKey(),
            'detail'=>$this->text()->notNull(),
            'task_id'=>$this->integer()->notNull(),
            'sort_order'=>$this->integer()
        ]);

        $this->addForeignKey('FK_TASK_ID','subtask','task_id','tasks','id','CASCADE','CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%subtask}}');
    }
}
