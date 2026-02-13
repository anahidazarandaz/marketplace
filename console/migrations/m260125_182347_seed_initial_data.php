<?php

use yii\db\Migration;

class m260125_182347_seed_initial_data extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $now = date('Y-m-d H:i:s');

        // Categories
        $this->insert('category', [
            'name' => 'گوشی‌ها',
            'slug' => 'phones',
            'description' => 'تمام گوشی‌های موجود',
            'parent_id' => null,
            'level' => 0,
            'is_active' => 1,
            'sort_order' => 0,
            'meta_title' => null,
            'meta_description' => null,
            'created_at' => $now,
            'created_by' => null,
            'updated_at' => $now,
            'updated_by' => null,
            'is_deleted' => 0,
            'deleted_by' => null,
            'deleted_at' => null,
        ]);

        $parentId = $this->db->getLastInsertID();

        $this->batchInsert('category', [
            'name', 'slug', 'description', 'parent_id', 'level', 'is_active', 'sort_order',
            'meta_title', 'meta_description', 'created_at', 'created_by', 'updated_at', 'updated_by',
            'is_deleted', 'deleted_by', 'deleted_at'
        ], [
            ['اندروید', 'android', 'گوشی‌های اندرویدی', $parentId, 1, 1, 0, null, null, $now, null, $now, null, 0, null, null],
            ['آیفون', 'iphone', 'گوشی‌های اپل', $parentId, 1, 1, 0, null, null, $now, null, $now, null, 0, null, null],
        ]);

        // Brands
        $this->batchInsert('brand', [
            'name', 'slug', 'description', 'is_active', 'created_at', 'created_by', 'updated_at', 'updated_by',
            'is_deleted', 'deleted_by', 'deleted_at'
        ], [
            ['Samsung', 'samsung', 'برند سامسونگ', 1, $now, null, $now, null, 0, null, null],
            ['Apple', 'apple', 'برند اپل', 1, $now, null, $now, null, 0, null, null],
            ['Xiaomi', 'xiaomi', 'برند شیائومی', 1, $now, null, $now, null, 0, null, null],
        ]);

        // Colors
        $this->batchInsert('color', [
            'name', 'hex_code', 'is_active', 'created_at', 'updated_at'
        ], [
            ['Black', '#000000', 1, $now, $now],
            ['White', '#FFFFFF', 1, $now, $now],
            ['Blue', '#0000FF', 1, $now, $now],
            ['Red', '#FF0000', 1, $now, $now],
        ]);

        // Storage
        $this->batchInsert('storage', ['value', 'is_active', 'created_at', 'updated_at'], [
            ['64GB', 1, $now, $now],
            ['128GB', 1, $now, $now],
            ['256GB', 1, $now, $now],
        ]);

        // Ram
        $this->batchInsert('ram', ['value', 'is_active', 'created_at', 'updated_at'], [
            ['4GB', 1, $now, $now],
            ['6GB', 1, $now, $now],
            ['8GB', 1, $now, $now],
        ]);

        // Products
        $this->batchInsert('product', [
            'name', 'slug', 'description', 'short_description', 'status', 'has_variant', 'category_id',
            'meta_title', 'meta_description', 'created_at', 'created_by', 'updated_at', 'updated_by',
            'is_deleted', 'deleted_by', 'deleted_at'
        ], [
            ['Samsung Galaxy S23', 'samsung-galaxy-s23', 'گوشی سامسونگ گلکسی اس ۲۳', 'پرچمدار سامسونگ', 'Published', 1, 2, null, null, $now, null, $now, null, 0, null, null],
            ['iPhone 15', 'iphone-15', 'گوشی اپل آیفون ۱۵', 'جدیدترین آیفون', 'Published', 1, 3, null, null, $now, null, $now, null, 0, null, null],
            ['Xiaomi Redmi Note 12', 'xiaomi-redmi-note-12', 'گوشی شیائومی ردمی نوت ۱۲', 'میان‌رده شیائومی', 'Published', 1, 2, null, null, $now, null, $now, null, 0, null, null],
        ]);

        // Product Variants
        $this->batchInsert('product_variant', [
            'product_id', 'sku', 'variant_label', 'status', 'price_reference', 'brand_id', 'color_id', 'storage_id', 'ram_id',
            'created_at', 'created_by', 'updated_at', 'updated_by', 'is_deleted', 'deleted_by', 'deleted_at'
        ], [
            [1, 'S23-BLK-128-8', 'Black 128GB 8GB RAM', 'Active', 12000000, 1, 1, 2, 3, $now, null, $now, null, 0, null, null],
            [1, 'S23-WHT-256-8', 'White 256GB 8GB RAM', 'Active', 13000000, 1, 2, 3, 3, $now, null, $now, null, 0, null, null],
            [2, 'IP15-BLK-128-6', 'Black 128GB 6GB RAM', 'Active', 30000000, 2, 1, 2, 2, $now, null, $now, null, 0, null, null],
            [2, 'IP15-WHT-256-8', 'White 256GB 8GB RAM', 'Active', 35000000, 2, 2, 3, 3, $now, null, $now, null, 0, null, null],
            [3, 'RN12-BLU-128-6', 'Blue 128GB 6GB RAM', 'Active', 8000000, 3, 3, 2, 2, $now, null, $now, null, 0, null, null],
            [3, 'RN12-RED-256-8', 'Red 256GB 8GB RAM', 'Active', 9000000, 3, 4, 3, 3, $now, null, $now, null, 0, null, null],
        ]);

        // Product Images
        $this->batchInsert('product_image', [
            'product_id', 'variant_id', 'image_url', 'alt_text', 'sort_order', 'is_primary', 'is_thumbnail',
            'created_at', 'is_deleted', 'deleted_by', 'deleted_at'
        ], [
            [1, 1, 'images/s23-black.jpg', 'Samsung Galaxy S23 Black', 0, 1, 0, $now, 0, null, null],
            [1, 2, 'images/s23-white.jpg', 'Samsung Galaxy S23 White', 0, 1, 0, $now, 0, null, null],
            [2, 3, 'images/iphone15-black.jpg', 'iPhone 15 Black', 0, 1, 0, $now, 0, null, null],
            [2, 4, 'images/iphone15-white.jpg', 'iPhone 15 White', 0, 1, 0, $now, 0, null, null],
            [3, 5, 'images/redmi12-blue.jpg', 'Redmi Note 12 Blue', 0, 1, 0, $now, 0, null, null],
            [3, 6, 'images/redmi12-red.jpg', 'Redmi Note 12 Red', 0, 1, 0, $now, 0, null, null],
        ]);

        // Attributes
        $this->batchInsert('attribute', [
            'name', 'type', 'display_label', 'is_filterable', 'is_required', 'created_at', 'updated_at'
        ], [
            ['Color', 'select', 'رنگ', 1, 1, $now, $now],
            ['Storage', 'select', 'حافظه داخلی', 1, 1, $now, $now],
            ['Ram', 'select', 'حافظه رم', 1, 1, $now, $now],
        ]);

        // Attribute Values
        $this->batchInsert('attribute_value', [
            'attribute_id', 'value_text', 'created_at', 'updated_at'
        ], [
            [1, 'Black', $now, $now], [1, 'White', $now, $now], [1, 'Blue', $now, $now], [1, 'Red', $now, $now],
            [2, '64GB', $now, $now], [2, '128GB', $now, $now], [2, '256GB', $now, $now],
            [3, '4GB', $now, $now], [3, '6GB', $now, $now], [3, '8GB', $now, $now],
        ]);

        // ProductVariantAttribute
        $this->batchInsert('product_variant_attribute', ['variant_id', 'attribute_value_id'], [
            [1, 1], [1, 2], [1, 6],
            [2, 2], [2, 3], [2, 9],
            [3, 1], [3, 6], [3, 8],
            [4, 2], [4, 7], [4, 9],
            [5, 3], [5, 6], [5, 8],
            [6, 4], [6, 7], [6, 9],
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->delete('product_variant_attribute');
        $this->delete('attribute_value');
        $this->delete('attribute');
        $this->delete('product_image');
        $this->delete('product_variant');
        $this->delete('product');
        $this->delete('category');
        $this->delete('brand');
        $this->delete('color');
        $this->delete('storage');
        $this->delete('ram');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m260125_182347_seed_initial_data cannot be reverted.\n";

        return false;
    }
    */

}
