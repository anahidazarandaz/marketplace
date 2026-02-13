<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%tenant}}`.
 */
class m251216_050947_create_tenant_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%tenant}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(191)->notNull()->unique(),
            'db_name' => $this->string(191)->notNull()->unique(),
            'db_username' => $this->string(191)->notNull(),
            'db_password' => $this->string(255)->notNull(),
            'description' => $this->text(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ], 'ENGINE=InnoDB');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%tenant}}');
    }
}
