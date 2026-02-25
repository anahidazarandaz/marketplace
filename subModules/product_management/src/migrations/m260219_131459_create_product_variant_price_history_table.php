<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%product_variant_price_history}}`.
 */
class m260219_131459_create_product_variant_price_history_table extends Migration
{
    /**
     * {@inheritdoc}
     */

    public function safeUp()
    {
        $this->createTable('{{%product_variant_price_history}}', [
            'id' => $this->bigPrimaryKey(),
            'variant_id' => $this->bigInteger()->notNull(),
            'old_price' => $this->decimal(20, 4)->notNull(),
            'new_price' => $this->decimal(20, 4)->notNull(),
            'change_reason' => $this->string(255),
            'changed_by' => $this->bigInteger(),
            'created_at' => $this->dateTime()->notNull(),
        ]);

        $this->createIndex(
            'idx-price-history-variant_id',
            '{{%product_variant_price_history}}',
            'variant_id'
        );

        $this->addForeignKey(
            'fk-price-history-variant',
            '{{%product_variant_price_history}}',
            'variant_id',
            '{{%product_variant}}',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */

    public function safeDown()
    {
        $this->dropTable('{{%product_variant_price_history}}');
    }
}

