<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%stock_movement}}`.
 */
class m260314_114804_create_stock_movement_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%stock_movement}}', [
            'id' => $this->primaryKey(),
            'from_warehouse_id' => $this->integer()->notNull(),
            'to_warehouse_id' => $this->integer()->notNull(),
            'variant_id' => $this->integer()->notNull(),
            'quantity' => $this->integer()->notNull(),
            'status' => "ENUM('pending','in_transit','completed','cancelled') default 'pending'",
//            'status' => $this->enum('pending','in_transit','completed','cancelled')->defaultValue('pending'),
            'requested_by' => $this->integer(),
            'completed_by' => $this->integer(),
            'notes' => $this->text(),
            'created_at' => $this->datetime()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->datetime()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
            'created_by' => $this->integer(),
        ]);

        $this->createIndex('{{%idx-stock_movement-from_warehouse_id}}', '{{%stock_movement}}', 'from_warehouse_id');
        $this->addForeignKey('{{%fk-stock_movement-from_warehouse_id}}', '{{%stock_movement}}', 'from_warehouse_id', '{{%warehouse}}', 'id', 'CASCADE');

        $this->createIndex('{{%idx-stock_movement-to_warehouse_id}}', '{{%stock_movement}}', 'to_warehouse_id');
        $this->addForeignKey('{{%fk-stock_movement-to_warehouse_id}}', '{{%stock_movement}}', 'to_warehouse_id', '{{%warehouse}}', 'id', 'CASCADE');

        $this->createIndex('{{%idx-stock_movement-variant_id}}', '{{%stock_movement}}', 'variant_id');
        $this->addForeignKey('{{%fk-stock_movement-variant_id}}', '{{%stock_movement}}', 'variant_id', '{{%product_variant}}', 'id', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%stock_movement}}');
    }
}
