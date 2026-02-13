<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%product_variant_attribute}}`.
 */
class m260125_180902_create_product_variant_attribute_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%product_variant_attribute}}', [
            'id' => $this->bigPrimaryKey(),
            'variant_id' => $this->bigInteger()->notNull(),
            'attribute_value_id' => $this->bigInteger()->notNull(),
        ]);

        $this->createIndex('idx_variant_id', '{{%product_variant_attribute}}', 'variant_id');
        $this->createIndex('idx_attribute_value_id', '{{%product_variant_attribute}}', 'attribute_value_id');

        $this->addForeignKey('fk_pva_variant', '{{%product_variant_attribute}}', 'variant_id', '{{%ProductVariant}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk_pva_attribute_value', '{{%product_variant_attribute}}', 'attribute_value_id', '{{%AttributeValue}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk_pva_variant', '{{%product_variant_attribute}}');
        $this->dropForeignKey('fk_pva_attribute_value', '{{%product_variant_attribute}}');

        $this->dropTable('{{%product_variant_attribute}}');
    }
}
