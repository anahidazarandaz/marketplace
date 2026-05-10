<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%workdesks_members}}`.
 */
class m260330_175837_create_workdesks_members_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('workdesks_members', [
            'id' => $this->primaryKey(),
            'work_desk_id'=>$this->integer()->notNull(),
            'user_id'=>$this->integer()->notNull(),
            'added_at'=>$this->integer()->notNull(),
            'status'=>$this->smallInteger()->notNull(),

        ]);
        $this->addForeignKey('FK_WORK_DESKS_ID','workdesks_members','work_desk_id','work_desk','id','CASCADE','CASCADE');
        $this->addForeignKey('FK_WORK_DESK_USER_ID','workdesks_members','user_id','user','id','CASCADE','CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%workdesks_members}}');
    }
}
