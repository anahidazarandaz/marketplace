<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%attribute_value}}`.
 */
class m260125_180746_create_attribute_value_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%attribute_value}}', [
            'id' => $this->bigPrimaryKey(),
            'attribute_id' => $this->bigInteger()->notNull(),
            'value_text' => $this->string(255)->null(),
            'value_numeric' => $this->decimal(20,4)->null(),
            'created_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        $this->createIndex('idx_attribute_id', '{{%attribute_value}}', 'attribute_id');
        $this->addForeignKey('fk_attribute_value_attribute', '{{%attribute_value}}', 'attribute_id', '{{%Attribute}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk_attribute_value_attribute', '{{%attribute_value}}');
        $this->dropTable('{{%attribute_value}}');
    }
}
