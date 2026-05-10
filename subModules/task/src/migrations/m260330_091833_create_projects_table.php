<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%projects}}`.
 */
class m260330_091833_create_projects_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('projects', [
            'id' => $this->primaryKey(),
            'title'=>$this->string()->notNull(),
            'description'=>$this->text(),
            'owner_id'=>$this->integer(),
            'work_desk_id'=>$this->integer(),
            'create_at'=>$this->integer(),
            'updated_at'=>$this->integer()
        ]);
        $this->addForeignKey('FK_OWNERS_ID','projects','owner_id','user','id','CASCADE','CASCADE');
        $this->addForeignKey('FK_WORK_DESK','projects','work_desk_id','work_desk','id','CASCADE','CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%projects}}');
    }
}
