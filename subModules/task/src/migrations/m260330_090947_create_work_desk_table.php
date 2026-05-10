<?php

use yii\db\Migration;
/**
 * Handles the creation of table `{{%work_desk}}`.
 */
class m260330_090947_create_work_desk_table extends Migration
{
    /**
     * {@inheritdoc}
     */




    public function safeUp()
    {
        $this->createTable('work_desk', [
            'id' => $this->primaryKey(),
            'title'=>$this->string(),
            'description'=>$this->text(),
            'company_id'=>$this->integer()->notNull(),
            'created_at'=>$this->integer()->notNull(),
            'updated_at'=>$this->integer()->null(),
            'soft_deleted'=>$this->boolean()->defaultValue(false)
        ]);

        $this->addForeignKey('FK_COMPANY_ID','work_desk','company_id','companies','id','CASCADE','CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%work_desk}}');
    }
}
