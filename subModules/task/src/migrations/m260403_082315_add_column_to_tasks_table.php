<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%tasks}}`.
 */
class m260403_082315_add_column_to_tasks_table extends Migration
{
    /**
     * {@inheritdoc}
     */



    public function safeUp()
    {
        $this->addColumn('tasks','done',$this->integer());
        $this->addColumn('subtask','done',$this->integer());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('tasks','done');
        $this->dropColumn('subtask','done');
    }
}
