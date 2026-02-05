<?php

use yii\db\Migration;

class m260125_182347_seed_initial_data extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // Categories
        $this->batchInsert('Category', ['name', 'slug', 'description', 'parent_id', 'level', 'is_active'], [
            ['گوشی‌ها', 'phones', 'تمام گوشی‌های موجود', null, 0, 1],
            ['اندروید', 'android', 'گوشی‌های اندرویدی', 1, 1, 1],
            ['آیفون', 'iphone', 'گوشی‌های اپل', 1, 1, 1],
        ]);

        // Brands
        $this->batchInsert('Brand', ['name', 'slug', 'description', 'is_active'], [
            ['Samsung', 'samsung', 'برند سامسونگ', 1],
            ['Apple', 'apple', 'برند اپل', 1],
            ['Xiaomi', 'xiaomi', 'برند شیائومی', 1],
        ]);

        // Colors
        $this->batchInsert('Color', ['name', 'hex_code', 'is_active'], [
            ['Black', '#000000', 1],
            ['White', '#FFFFFF', 1],
            ['Blue', '#0000FF', 1],
            ['Red', '#FF0000', 1],
        ]);

        // Storage
        $this->batchInsert('Storage', ['value', 'is_active'], [
            ['64GB', 1],
            ['128GB', 1],
            ['256GB', 1],
        ]);

        // Ram
        $this->batchInsert('Ram', ['value', 'is_active'], [
            ['4GB', 1],
            ['6GB', 1],
            ['8GB', 1],
        ]);

        // Products
        $this->batchInsert('Product', ['name', 'slug', 'description', 'short_description', 'status', 'has_variant', 'category_id'], [
            ['Samsung Galaxy S23', 'samsung-galaxy-s23', 'گوشی سامسونگ گلکسی اس ۲۳', 'پرچمدار سامسونگ', 'Published', 1, 2],
            ['iPhone 15', 'iphone-15', 'گوشی اپل آیفون ۱۵', 'جدیدترین آیفون', 'Published', 1, 3],
            ['Xiaomi Redmi Note 12', 'xiaomi-redmi-note-12', 'گوشی شیائومی ردمی نوت ۱۲', 'میان‌رده شیائومی', 'Published', 1, 2],
        ]);

        // Product Variants
        $this->batchInsert('ProductVariant', [
            'product_id', 'sku', 'variant_label', 'status', 'price_reference', 'brand_id', 'color_id', 'storage_id', 'ram_id'
        ], [
            [1, 'S23-BLK-128-8', 'Black 128GB 8GB RAM', 'Active', 12000000, 1, 1, 2, 3],
            [1, 'S23-WHT-256-8', 'White 256GB 8GB RAM', 'Active', 13000000, 1, 2, 3, 3],
            [2, 'IP15-BLK-128-6', 'Black 128GB 6GB RAM', 'Active', 30000000, 2, 1, 2, 2],
            [2, 'IP15-WHT-256-8', 'White 256GB 8GB RAM', 'Active', 35000000, 2, 2, 3, 3],
            [3, 'RN12-BLU-128-6', 'Blue 128GB 6GB RAM', 'Active', 8000000, 3, 3, 2, 2],
            [3, 'RN12-RED-256-8', 'Red 256GB 8GB RAM', 'Active', 9000000, 3, 4, 3, 3],
        ]);

        // Product Images
        $this->batchInsert('ProductImage', ['product_id', 'variant_id', 'image_url', 'alt_text', 'is_primary', 'is_thumbnail'], [
            [1, 1, 'images/s23-black.jpg', 'Samsung Galaxy S23 Black', 1, 0],
            [1, 2, 'images/s23-white.jpg', 'Samsung Galaxy S23 White', 1, 0],
            [2, 3, 'images/iphone15-black.jpg', 'iPhone 15 Black', 1, 0],
            [2, 4, 'images/iphone15-white.jpg', 'iPhone 15 White', 1, 0],
            [3, 5, 'images/redmi12-blue.jpg', 'Redmi Note 12 Blue', 1, 0],
            [3, 6, 'images/redmi12-red.jpg', 'Redmi Note 12 Red', 1, 0],
        ]);

        // Attributes
        $this->batchInsert('Attribute', ['name', 'type', 'display_label', 'is_filterable', 'is_required'], [
            ['Color', 'select', 'رنگ', 1, 1],
            ['Storage', 'select', 'حافظه داخلی', 1, 1],
            ['Ram', 'select', 'حافظه رم', 1, 1],
        ]);

        // Attribute Values
        $this->batchInsert('AttributeValue', ['attribute_id', 'value_text'], [
            [1, 'Black'], [1, 'White'], [1, 'Blue'], [1, 'Red'],
            [2, '64GB'], [2, '128GB'], [2, '256GB'],
            [3, '4GB'], [3, '6GB'], [3, '8GB'],
        ]);

        // ProductVariantAttribute
        $this->batchInsert('ProductVariantAttribute', ['variant_id', 'attribute_value_id'], [
            [1, 1], [1, 2], [1, 6], // S23 Black 128GB 8GB (color, storage, ram)
            [2, 2], [2, 3], [2, 9], // S23 White 256GB 8GB
            [3, 1], [3, 6], [3, 8], // iPhone Black 128GB 6GB
            [4, 2], [4, 7], [4, 9], // iPhone White 256GB 8GB
            [5, 3], [5, 6], [5, 8], // Redmi Blue 128GB 6GB
            [6, 4], [6, 7], [6, 9], // Redmi Red 256GB 8GB
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->delete('ProductVariantAttribute');
        $this->delete('AttributeValue');
        $this->delete('Attribute');
        $this->delete('ProductImage');
        $this->delete('ProductVariant');
        $this->delete('Product');
        $this->delete('Category');
        $this->delete('Brand');
        $this->delete('Color');
        $this->delete('Storage');
        $this->delete('Ram');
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
