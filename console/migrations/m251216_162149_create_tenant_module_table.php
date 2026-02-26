<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%tenant_module}}`.
 */
class m251216_162149_create_tenant_module_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%tenant_module}}', [
            'id' => $this->primaryKey(),
            'tenant_id' => $this->integer()->notNull(),
            'module_id' => $this->string(255)->notNull(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ]);

        // Create indexes
        $this->createIndex(
            'idx-tenant_module-tenant_id',
            '{{%tenant_module}}',
            'tenant_id'
        );

        $this->createIndex(
            'idx-tenant_module-module_id',
            '{{%tenant_module}}',
            'module_id'
        );

        // Create unique index for tenant_id and module_id combination
        $this->createIndex(
            'idx-tenant_module-unique',
            '{{%tenant_module}}',
            ['tenant_id', 'module_id'],
            true
        );

        // Add foreign key constraint
        $this->addForeignKey(
            'fk-tenant_module-tenant_id',
            '{{%tenant_module}}',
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
        // Drop foreign key constraint
        $this->dropForeignKey(
            'fk-tenant_module-tenant_id',
            '{{%tenant_module}}'
        );

        // Drop indexes
        $this->dropIndex(
            'idx-tenant_module-unique',
            '{{%tenant_module}}'
        );

        $this->dropIndex(
            'idx-tenant_module-module_id',
            '{{%tenant_module}}'
        );

        $this->dropIndex(
            'idx-tenant_module-tenant_id',
            '{{%tenant_module}}'
        );

        $this->dropTable('{{%tenant_module}}');
    }
}
