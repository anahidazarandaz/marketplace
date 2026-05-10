<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%task_board}}`.
 */
class m260406_133335_create_task_board_table extends Migration
{
    /**
     * {@inheritdoc}
     */


    public function safeUp()
    {
        $this->createTable('task_board', [
            'id' => $this->primaryKey(),
            'name'=>$this->string()->notNull(),
            'is_deleted'=>$this->integer()
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%task_board}}');
    }
}
