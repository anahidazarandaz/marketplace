<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%tasks}}`.
 */
class m260412_114510_add_column_to_tasks_table extends Migration
{
    /**
     * {@inheritdoc}
     */



    public function safeUp()
    {
        $this->addColumn('tasks','tags_json',$this->json());
        $this->addColumn('tasks','created_by',$this->integer());
        $this->addForeignKey('FK_CREATE_BY','tasks','created_by','users','id','CASCADE','CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('tasks','tags_json');
        $this->dropColumn('tasks','created_by' );
        $this->dropForeignKey('FK_CREATED_BY','tasks');
    }
}
