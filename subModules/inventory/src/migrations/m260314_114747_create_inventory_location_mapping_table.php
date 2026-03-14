<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%inventory_location_mapping}}`.
 */
class m260314_114747_create_inventory_location_mapping_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%inventory_location_mapping}}', [
            'id' => $this->primaryKey(),
            'warehouse_id' => $this->integer()->notNull(),
            'variant_id' => $this->integer()->notNull(),
            'location_id' => $this->integer()->notNull(),
            'quantity' => $this->integer()->defaultValue(0),
        ]);

        $this->createIndex('{{%uq-inv_map-wh-var-loc}}', '{{%inventory_location_mapping}}', ['warehouse_id', 'variant_id', 'location_id'], true);

        $this->addForeignKey('{{%fk-inv_map-warehouse}}', '{{%inventory_location_mapping}}', 'warehouse_id', '{{%warehouse}}', 'id', 'CASCADE');
        $this->addForeignKey('{{%fk-inv_map-variant}}', '{{%inventory_location_mapping}}', 'variant_id', '{{%product_variant}}', 'id', 'CASCADE');
        $this->addForeignKey('{{%fk-inv_map-location}}', '{{%inventory_location_mapping}}', 'location_id', '{{%warehouse_location}}', 'id', 'RESTRICT');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%inventory_location_mapping}}');
    }
}
