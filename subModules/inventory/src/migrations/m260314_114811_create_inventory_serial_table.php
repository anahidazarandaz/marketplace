<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%inventory_serial}}`.
 */
class m260314_114811_create_inventory_serial_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%inventory_serial}}', [
            'id' => $this->primaryKey(),
            'warehouse_id' => $this->integer()->notNull(),
            'variant_id' => $this->integer()->notNull(),
            'serial_number' => $this->string(100)->notNull()->unique(),
            'purchase_cost' => $this->decimal(20,4),
            'purchase_date' => $this->date(),
            'warranty_expiry' => $this->date(),
            'status' => "ENUM('in_stock','sold','reserved','returned','damaged') default 'in_stock'",
            'sale_reference_id' => $this->integer(),
            'location_id' => $this->integer(),
            'created_at' => $this->datetime()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->datetime()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
            'is_deleted' => $this->boolean()->defaultValue(0),
        ]);

        $this->createIndex('{{%uq-inventory_serial-number}}', '{{%inventory_serial}}', 'serial_number', true);

        $this->createIndex('{{%idx-inventory_serial-warehouse_id}}', '{{%inventory_serial}}', 'warehouse_id');
        $this->addForeignKey('{{%fk-inventory_serial-warehouse_id}}', '{{%inventory_serial}}', 'warehouse_id', '{{%warehouse}}', 'id', 'CASCADE');

        $this->createIndex('{{%idx-inventory_serial-variant_id}}', '{{%inventory_serial}}', 'variant_id');
        $this->addForeignKey('{{%fk-inventory_serial-variant_id}}', '{{%inventory_serial}}', 'variant_id', '{{%product_variant}}', 'id', 'CASCADE');

        $this->createIndex('{{%idx-inventory_serial-location_id}}', '{{%inventory_serial}}', 'location_id');
        $this->addForeignKey('{{%fk-inventory_serial-location_id}}', '{{%inventory_serial}}', 'location_id', '{{%warehouse_location}}', 'id', 'SET NULL');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%inventory_serial}}');
    }
}
