<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%warehouse}}`.
 */
class m260314_114715_create_warehouse_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%warehouse}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string(255)->notNull(),
            'code' => $this->string(50)->notNull()->unique(),
            'address' => $this->string(),
            'postal_code' => $this->string(10),
            'latitude' => $this->decimal(10,8),
            'longitude' => $this->decimal(11,8),
            'manager_id' => $this->integer()->notNull(),
            'is_active' => $this->boolean()->defaultValue(1),
            'is_deleted' => $this->boolean()->defaultValue(0),
            'deleted_by' => $this->integer(),
            'deleted_at' => $this->datetime(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%warehouse}}');
    }
}
