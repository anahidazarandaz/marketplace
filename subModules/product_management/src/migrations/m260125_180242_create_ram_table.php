<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%ram}}`.
 */
class m260125_180242_create_ram_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%ram}}', [
            'id' => $this->bigPrimaryKey(),
            'value' => $this->string(50)->notNull(),
            'is_active' => $this->boolean()->defaultValue(true),
            'created_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%ram}}');
    }
}
