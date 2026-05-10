<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%tasks}}`.
 */
class m260330_092952_create_tasks_table extends Migration
{
    /**
     * {@inheritdoc}
     */

   public function safeUp()
   {
       $this->createTable('tasks', [
           'id' => $this->primaryKey(),
           'title'=>$this->string(200)->notNull(),
           'description'=>$this->text()->notNull(),
           'status'=>$this->smallInteger()->defaultValue(0)->notNull(),
           'priority'=>$this->smallInteger()->defaultValue(0),
           'assignee_id'=>$this->integer()->null(),
           'due_date'=>$this->integer()->null(),
           'created_at'=>$this->integer()->null(),
           'updated_at'=>$this->integer()->null(),
           'sort_order'=>$this->integer()->notNull(),
           'project_id'=>$this->integer()->null(),

       ]);

       $this->addForeignKey('fk_assignee_id','tasks','assignee_id','user','id','SET NULL','CASCADE');
       $this->addForeignKey('fk_p_id', 'tasks', 'project_id', 'projects', 'id', 'CASCADE', 'CASCADE');
       $this->createIndex('status_index','tasks','status');
       $this->createIndex('priority_index','tasks','priority');
       $this->createIndex('sort_order_index','tasks','sort_order');
       $this->createIndex('assignee_id_index','tasks','assignee_id');



   }


    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%tasks}}');
    }
}
