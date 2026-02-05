<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%product_image}}`.
 */
class m260125_180540_create_product_image_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%ProductImage}}', [
            'id' => $this->bigPrimaryKey(),
            'product_id' => $this->bigInteger()->null(),
            'variant_id' => $this->bigInteger()->null(),
            'image_url' => $this->string(255)->notNull(),
            'alt_text' => $this->string(255),
            'sort_order' => $this->integer()->defaultValue(0),
            'is_primary' => $this->boolean()->defaultValue(false),
            'is_thumbnail' => $this->boolean()->defaultValue(false),
            'created_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
            'is_deleted' => $this->boolean()->defaultValue(false),
            'deleted_by' => $this->bigInteger()->null(),
            'deleted_at' => $this->dateTime()->null(),
        ]);

        $this->createIndex('idx_product_id', '{{%ProductImage}}', 'product_id');
        $this->createIndex('idx_variant_id', '{{%ProductImage}}', 'variant_id');
        $this->createIndex('idx_is_deleted', '{{%ProductImage}}', 'is_deleted');

        $this->addForeignKey('fk_product_image_product', '{{%ProductImage}}', 'product_id', '{{%Product}}', 'id', 'CASCADE', 'SET NULL');
        $this->addForeignKey('fk_product_image_variant', '{{%ProductImage}}', 'variant_id', '{{%ProductVariant}}', 'id', 'CASCADE', 'SET NULL');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk_product_image_product', '{{%ProductImage}}');
        $this->dropForeignKey('fk_product_image_variant', '{{%ProductImage}}');

        $this->dropTable('{{%ProductImage}}');
    }
}
