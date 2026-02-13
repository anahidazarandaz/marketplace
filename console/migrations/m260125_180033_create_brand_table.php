<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%brand}}`.
 */
class m260125_180033_create_brand_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%brand}}', [
            'id' => $this->bigPrimaryKey(),
            'name' => $this->string()->notNull(),
            'slug' => $this->string(191)->unique()->notNull(),
            'logo' => $this->string(),
            'description' => $this->text(),
            'is_active' => $this->boolean()->defaultValue(true),
            'created_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
            'created_by' => $this->bigInteger()->null(),
            'updated_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
            'updated_by' => $this->bigInteger()->null(),
            'is_deleted' => $this->boolean()->defaultValue(false),
            'deleted_by' => $this->bigInteger()->null(),
            'deleted_at' => $this->dateTime()->null(),
        ]);

        $this->createIndex('idx_brand_is_deleted', '{{%brand}}', 'is_deleted');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%brand}}');
    }
}
