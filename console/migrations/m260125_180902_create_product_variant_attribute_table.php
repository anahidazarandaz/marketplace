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
        $this->createTable('{{%ProductVariantAttribute}}', [
            'id' => $this->bigPrimaryKey(),
            'variant_id' => $this->bigInteger()->notNull(),
            'attribute_value_id' => $this->bigInteger()->notNull(),
        ]);

        $this->createIndex('idx_variant_id', '{{%ProductVariantAttribute}}', 'variant_id');
        $this->createIndex('idx_attribute_value_id', '{{%ProductVariantAttribute}}', 'attribute_value_id');

        $this->addForeignKey('fk_pva_variant', '{{%ProductVariantAttribute}}', 'variant_id', '{{%ProductVariant}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk_pva_attribute_value', '{{%ProductVariantAttribute}}', 'attribute_value_id', '{{%AttributeValue}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk_pva_variant', '{{%ProductVariantAttribute}}');
        $this->dropForeignKey('fk_pva_attribute_value', '{{%ProductVariantAttribute}}');

        $this->dropTable('{{%ProductVariantAttribute}}');
    }
}
