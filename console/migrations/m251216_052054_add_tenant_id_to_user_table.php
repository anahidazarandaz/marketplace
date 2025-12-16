<?php

use yii\db\Migration;

class m251216_052054_add_tenant_id_to_user_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%user}}', 'tenant_id', $this->integer());

        $this->addForeignKey(
            'fk-user-tenant_id',
            '{{%user}}',
            'tenant_id',
            '{{%tenant}}',
            'id',
            'CASCADE',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(
            'fk-user-tenant_id',
            '{{%user}}'
        );
        $this->dropColumn('{{%user}}', 'tenant_id');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m251216_052054_add_tenant_id_to_user_table cannot be reverted.\n";

        return false;
    }
    */
}
