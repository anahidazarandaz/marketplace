<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%subtask}}`.
 */
class m260410_194742_add_column_to_subtasks_table extends Migration
{
    /**
     * {@inheritdoc}
     */


    public function safeUp()
    {
        $this->addColumn('subtask','deleted_at',$this->integer()->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('subtask','deleted_at');
    }
}
