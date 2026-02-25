<?php

use yii\db\Migration;

class m260219_132736_seed_discount_and_price_history extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $now = date('Y-m-d H:i:s');

        $this->batchInsert('product_variant_price_history', [
            'variant_id', 'old_price', 'new_price', 'change_reason', 'changed_by', 'created_at'
        ], [
            [1, 12000000, 12000000, 'Initial price', null, $now],
            [2, 13000000, 13000000, 'Initial price', null, $now],
            [3, 30000000, 30000000, 'Initial price', null, $now],
            [4, 35000000, 35000000, 'Initial price', null, $now],
            [5, 8000000, 8000000, 'Initial price', null, $now],
            [6, 9000000, 9000000, 'Initial price', null, $now],
        ]);

        $this->batchInsert('discount', [
            'title', 'type', 'value', 'starts_at', 'ends_at', 'is_active', 'priority',
            'created_at', 'created_by', 'updated_at', 'updated_by'
        ], [
            ['Samsung Winter Sale', 'percentage', 10, $now, null, 1, 1, $now, null, $now, null],
            ['Apple Special Discount', 'fixed', 2000000, $now, null, 1, 1, $now, null, $now, null],
            ['Xiaomi Campaign', 'percentage', 5, $now, null, 1, 1, $now, null, $now, null],
        ]);

        $this->batchInsert('discount_item', [
            'discount_id', 'variant_id', 'product_id', 'category_id', 'brand_id', 'created_at'
        ], [
            [1, null, null, null, 1, $now],
            [2, null, null, null, 2, $now],
            [3, null, null, null, 3, $now],
        ]);
    }

    /**
     * {@inheritdoc}
     */

    public function safeDown()
    {
        $this->delete('discount_item');
        $this->delete('discount');
        $this->delete('product_variant_price_history');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m260219_132736_seed_discount_and_price_history cannot be reverted.\n";

        return false;
    }
    */
}

