<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%warehouse_location}}`.
 */
class m260314_114728_create_warehouse_location_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%warehouse_location}}', [
            'id' => $this->primaryKey(),
            'warehouse_id' => $this->integer()->notNull(),
            'parent_id' => $this->integer(),
            'code' => $this->string(50)->notNull(),
            'name' => $this->string(255)->notNull(),
            'type' => "ENUM('zone','aisle','shelf','bin') DEFAULT 'bin'",
            'is_active' => $this->boolean()->defaultValue(1),
            'created_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->createIndex('{{%idx-warehouse_location-warehouse_id}}', '{{%warehouse_location}}', 'warehouse_id');
        $this->addForeignKey('{{%fk-warehouse_location-warehouse_id}}', '{{%warehouse_location}}', 'warehouse_id', '{{%warehouse}}', 'id', 'CASCADE');

        $this->createIndex('{{%idx-warehouse_location-parent_id}}', '{{%warehouse_location}}', 'parent_id');
        $this->addForeignKey('{{%fk-warehouse_location-parent_id}}', '{{%warehouse_location}}', 'parent_id', '{{%warehouse_location}}', 'id', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('{{%fk-warehouse_location-parent_id}}', '{{%warehouse_location}}');
        $this->dropIndex('{{%idx-warehouse_location-parent_id}}', '{{%warehouse_location}}');

        $this->dropForeignKey('{{%fk-warehouse_location-warehouse_id}}', '{{%warehouse_location}}');
        $this->dropIndex('{{%idx-warehouse_location-warehouse_id}}', '{{%warehouse_location}}');

        $this->dropTable('{{%warehouse_location}}');
    }
}
