<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%discount_item}}`.
 */
class m260219_131526_create_discount_item_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%discount_item}}', [
            'id' => $this->bigPrimaryKey(),
            'discount_id' => $this->bigInteger()->notNull(),
            'variant_id' => $this->bigInteger(),
            'product_id' => $this->bigInteger(),
            'category_id' => $this->bigInteger(),
            'brand_id' => $this->bigInteger(),
            'created_at' => $this->dateTime()->notNull(),
        ]);

        $this->createIndex('idx-discount-item-discount_id', '{{%discount_item}}', 'discount_id');
        $this->createIndex('idx-discount-item-variant_id', '{{%discount_item}}', 'variant_id');
        $this->createIndex('idx-discount-item-product_id', '{{%discount_item}}', 'product_id');
        $this->createIndex('idx-discount-item-category_id', '{{%discount_item}}', 'category_id');
        $this->createIndex('idx-discount-item-brand_id', '{{%discount_item}}', 'brand_id');

        $this->addForeignKey(
            'fk-discount-item-discount',
            '{{%discount_item}}',
            'discount_id',
            '{{%discount}}',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-discount-item-variant',
            '{{%discount_item}}',
            'variant_id',
            '{{%product_variant}}',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-discount-item-product',
            '{{%discount_item}}',
            'product_id',
            '{{%product}}',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-discount-item-category',
            '{{%discount_item}}',
            'category_id',
            '{{%category}}',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-discount-item-brand',
            '{{%discount_item}}',
            'brand_id',
            '{{%brand}}',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%discount_item}}');
    }
}
