<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%discount}}`.
 */
class m260219_131517_create_discount_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%discount}}', [
            'id' => $this->bigPrimaryKey(),
            'title' => $this->string(255)->notNull(),
            'type' => "ENUM('percentage','fixed') NOT NULL",
            'value' => $this->decimal(20, 4)->notNull(),
            'starts_at' => $this->dateTime(),
            'ends_at' => $this->dateTime(),
            'is_active' => $this->boolean()->notNull()->defaultValue(true),
            'priority' => $this->integer()->notNull()->defaultValue(0),
            'created_at' => $this->dateTime()->notNull(),
            'created_by' => $this->bigInteger(),
            'updated_at' => $this->dateTime(),
            'updated_by' => $this->bigInteger(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%discount}}');
    }
}
