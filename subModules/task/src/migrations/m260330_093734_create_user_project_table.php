<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%user_project}}`.
 */
class m260330_093734_create_user_project_table extends Migration
{
    /**
     * {@inheritdoc}
     */



    public function safeUp()
    {
        $this->createTable('user_project', [
            'id' => $this->primaryKey(),
            'user_id'=>$this->integer()->notNull(),
            'project_id'=>$this->integer()->notNull(),
            'assigned_at'=>$this->integer()->null(),
            'role'=>$this->smallInteger()->null(),
            'status'=>$this->smallInteger()->null()
        ]);
        $this->addForeignKey('FK_USER_ID','user_project','user_id','user','id','CASCADE','CASCADE');

        $this->addForeignKey('FK_PROJECT_ID','user_project','project_id','projects','id','CASCADE','CASCADE');

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%user_project}}');
    }
}
