<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%product_variant}}`.
 */
class m260125_180432_create_product_variant_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%product_variant}}', [
            'id' => $this->bigPrimaryKey(),
            'product_id' => $this->bigInteger()->notNull(),
            'sku' => $this->string(191)->unique()->notNull(),
            'variant_label' => $this->string()->notNull(),
            'status' => "ENUM('Active','Inactive') DEFAULT 'Active'",
            'price_reference' => $this->decimal(20,4)->notNull(),
            'weight' => $this->decimal(10,2)->defaultValue(0),
            'brand_id' => $this->bigInteger()->null(),
            'color_id' => $this->bigInteger()->null(),
            'storage_id' => $this->bigInteger()->null(),
            'ram_id' => $this->bigInteger()->null(),
            'created_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
            'created_by' => $this->bigInteger()->null(),
            'updated_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
            'updated_by' => $this->bigInteger()->null(),
            'is_deleted' => $this->boolean()->defaultValue(false),
            'deleted_by' => $this->bigInteger()->null(),
            'deleted_at' => $this->dateTime()->null(),
        ]);

        // Foreign Keys
        $this->addForeignKey('fk_variant_product', '{{%product_variant}}', 'product_id', '{{%product}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk_variant_brand', '{{%product_variant}}', 'brand_id', '{{%brand}}', 'id', 'SET NULL', 'CASCADE');
        $this->addForeignKey('fk_variant_color', '{{%product_variant}}', 'color_id', '{{%color}}', 'id', 'SET NULL', 'CASCADE');
        $this->addForeignKey('fk_variant_storage', '{{%product_variant}}', 'storage_id', '{{%storage}}', 'id', 'SET NULL', 'CASCADE');
        $this->addForeignKey('fk_variant_ram', '{{%product_variant}}', 'ram_id', '{{%ram}}', 'id', 'SET NULL', 'CASCADE');

        // Indexes
        $this->createIndex('idx_variant_product_id', '{{%product_variant}}', 'product_id');
        $this->createIndex('idx_variant_brand_id', '{{%product_variant}}', 'brand_id');
        $this->createIndex('idx_variant_color_id', '{{%product_variant}}', 'color_id');
        $this->createIndex('idx_variant_storage_id', '{{%product_variant}}', 'storage_id');
        $this->createIndex('idx_variant_ram_id', '{{%product_variant}}', 'ram_id');
        $this->createIndex('idx_variant_is_deleted', '{{%product_variant}}', 'is_deleted');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk_variant_product', '{{%product_variant}}');
        $this->dropForeignKey('fk_variant_brand', '{{%product_variant}}');
        $this->dropForeignKey('fk_variant_color', '{{%product_variant}}');
        $this->dropForeignKey('fk_variant_storage', '{{%product_variant}}');
        $this->dropForeignKey('fk_variant_ram', '{{%product_variant}}');

        $this->dropTable('{{%product_variant}}');
    }
}
