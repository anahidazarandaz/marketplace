<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%inventory_stock}}`.
 */
class m260314_114736_create_inventory_stock_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%inventory_stock}}', [
            'id' => $this->primaryKey(),
            'warehouse_id' => $this->integer()->notNull(),
            'variant_id' => $this->integer()->notNull(),
            'quantity_on_hand' => $this->integer()->defaultValue(0),
            'quantity_reserved' => $this->integer()->defaultValue(0),
            'reorder_level' => $this->integer()->defaultValue(0),
            'max_stock' => $this->integer(),
            'last_cost_price' => $this->decimal(20,4),
            'updated_at' => $this->datetime()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        $this->createIndex('{{%uq-inventory_stock-warehouse_variant}}', '{{%inventory_stock}}', ['warehouse_id', 'variant_id'], true);
//        $this->createIndex('{{%idx-inventory_stock-warehouse_id}}', '{{%inventory_stock}}', 'warehouse_id');
        $this->createIndex('{{%idx-inventory_stock-variant_id}}', '{{%inventory_stock}}', 'variant_id');

        $this->addForeignKey('{{%fk-inventory_stock-warehouse_id}}', '{{%inventory_stock}}', 'warehouse_id', '{{%warehouse}}', 'id', 'CASCADE');
        $this->addForeignKey('{{%fk-inventory_stock-variant_id}}', '{{%inventory_stock}}', 'variant_id', '{{%product_variant}}', 'id', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('{{%fk-inventory_stock-variant_id}}', '{{%inventory_stock}}');
        $this->dropIndex('{{%idx-inventory_stock-variant_id}}', '{{%inventory_stock}}');

        $this->dropForeignKey('{{%fk-inventory_stock-warehouse_id}}', '{{%inventory_stock}}');
        $this->dropIndex('{{%idx-inventory_stock-warehouse_id}}', '{{%inventory_stock}}');

        $this->dropTable('{{%inventory_stock}}');
    }
}
