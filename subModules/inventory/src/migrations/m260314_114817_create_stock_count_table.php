<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%stock_count}}`.
 */
class m260314_114817_create_stock_count_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%stock_count}}', [
            'id' => $this->primaryKey(),
            'warehouse_id' => $this->integer()->notNull(),
            'title' => $this->string(255)->notNull(),
            'status' => "ENUM('draft','ongoing','completed','approved','cancelled') default 'draft'",
            'counted_by' => $this->integer(),
            'approved_by' => $this->integer(),
            'counted_at' => $this->datetime(),
            'approved_at' => $this->datetime(),
            'created_at' => $this->datetime()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->createIndex('{{%idx-stock_count-warehouse_id}}', '{{%stock_count}}', 'warehouse_id');
        $this->addForeignKey('{{%fk-stock_count-warehouse_id}}', '{{%stock_count}}', 'warehouse_id', '{{%warehouse}}', 'id', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%stock_count}}');
    }
}
