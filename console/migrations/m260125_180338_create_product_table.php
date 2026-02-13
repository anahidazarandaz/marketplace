<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%product}}`.
 */
class m260125_180338_create_product_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%product}}', [
            'id' => $this->bigPrimaryKey(),
            'name' => $this->string()->notNull(),
            'slug' => $this->string(191)->unique()->notNull(),
            'description' => $this->text(),
            'short_description' => $this->text(),
            'status' => "ENUM('Draft','Published','Archived') DEFAULT 'Draft'",
            'has_variant' => $this->boolean()->defaultValue(false),
            'category_id' => $this->bigInteger()->null(),
            'meta_title' => $this->string(),
            'meta_description' => $this->text(),
            'created_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
            'created_by' => $this->bigInteger()->null(),
            'updated_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
            'updated_by' => $this->bigInteger()->null(),
            'is_deleted' => $this->boolean()->defaultValue(false),
            'deleted_by' => $this->bigInteger()->null(),
            'deleted_at' => $this->dateTime()->null(),
        ], $tableOptions);

        $this->addForeignKey('fk_product_category', '{{%product}}', 'category_id', '{{%category}}', 'id', 'SET NULL', 'CASCADE');

        $this->createIndex('idx_product_category_id', '{{%product}}', 'category_id');
        $this->createIndex('idx_product_is_deleted', '{{%product}}', 'is_deleted');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk_product_category', '{{%product}}');
        $this->dropTable('{{%product}}');
    }
}
