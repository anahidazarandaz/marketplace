<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%stock_count_item}}`.
 */
class m260314_114824_create_stock_count_item_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%stock_count_item}}', [
            'id' => $this->primaryKey(),
            'stock_count_id' => $this->integer()->notNull(),
            'variant_id' => $this->integer()->notNull(),
            'location_id' => $this->integer(),
            'expected_qty' => $this->integer()->defaultValue(0),
            'counted_qty' => $this->integer()->defaultValue(0),
            'variance_qty' => $this->integer()->defaultValue(0),
            'cost_price' => $this->decimal(20,4),
            'reason' => $this->string(255),
            'created_at' => $this->datetime()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->createIndex('{{%idx-stock_count_item-stock_count_id}}', '{{%stock_count_item}}', 'stock_count_id');
        $this->addForeignKey('{{%fk-stock_count_item-stock_count_id}}', '{{%stock_count_item}}', 'stock_count_id', '{{%stock_count}}', 'id', 'CASCADE');

        $this->createIndex('{{%idx-stock_count_item-variant_id}}', '{{%stock_count_item}}', 'variant_id');
        $this->addForeignKey('{{%fk-stock_count_item-variant_id}}', '{{%stock_count_item}}', 'variant_id', '{{%product_variant}}', 'id', 'CASCADE');

        $this->createIndex('{{%idx-stock_count_item-location_id}}', '{{%stock_count_item}}', 'location_id');
        $this->addForeignKey('{{%fk-stock_count_item-location_id}}', '{{%stock_count_item}}', 'location_id', '{{%warehouse_location}}', 'id', 'SET NULL');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%stock_count_item}}');
    }
}
