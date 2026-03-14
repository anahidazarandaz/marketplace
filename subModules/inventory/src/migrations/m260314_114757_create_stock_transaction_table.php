<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%stock_transaction}}`.
 */
class m260314_114757_create_stock_transaction_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%stock_transaction}}', [
            'id' => $this->primaryKey(),
            'warehouse_id' => $this->integer()->notNull(),
            'variant_id' => $this->integer()->notNull(),
            'quantity' => $this->integer()->notNull(),
            'type' => "ENUM('purchase_in','sale_out','transfer_in','transfer_out','adjustment','return','reserve','release') NOT NULL",
            'reference_type' => $this->string(50),
            'reference_id' => $this->integer(),
            'source_location_id' => $this->integer(),
            'dest_location_id' => $this->integer(),
            'unit_cost' => $this->decimal(20,4),
            'description' => $this->text(),
            'batch_number' => $this->string(50),
            'created_at' => $this->datetime()->defaultExpression('CURRENT_TIMESTAMP'),
            'created_by' => $this->integer(),
        ]);

        $this->createIndex('{{%idx-stock_transaction-warehouse_id}}', '{{%stock_transaction}}', 'warehouse_id');
        $this->addForeignKey('{{%fk-stock_transaction-warehouse_id}}', '{{%stock_transaction}}', 'warehouse_id', '{{%warehouse}}', 'id', 'CASCADE');

        $this->createIndex('{{%idx-stock_transaction-variant_id}}', '{{%stock_transaction}}', 'variant_id');
        $this->addForeignKey('{{%fk-stock_transaction-variant_id}}', '{{%stock_transaction}}', 'variant_id', '{{%product_variant}}', 'id', 'CASCADE');

        $this->createIndex('{{%idx-stock_transaction-source_location_id}}', '{{%stock_transaction}}', 'source_location_id');
        $this->addForeignKey('{{%fk-stock_transaction-source_location_id}}', '{{%stock_transaction}}', 'source_location_id', '{{%warehouse_location}}', 'id', 'SET NULL');

        $this->createIndex('{{%idx-stock_transaction-dest_location_id}}', '{{%stock_transaction}}', 'dest_location_id');
        $this->addForeignKey('{{%fk-stock_transaction-dest_location_id}}', '{{%stock_transaction}}', 'dest_location_id', '{{%warehouse_location}}', 'id', 'SET NULL');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%stock_transaction}}');
    }
}
