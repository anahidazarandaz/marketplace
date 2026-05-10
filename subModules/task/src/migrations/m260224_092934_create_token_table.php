<?php

use yii\db\Migration;


/**
 * Handles the creation of table `{{%token}}`.
 */
class m260224_092934_create_token_table extends Migration
{
    /**
     * {@inheritdoc}
     */


    public function safeUp()
    {
        $this->createTable('{{%token}}', [
            'id' => $this->primaryKey(),
            'access_token'=>$this->string()->notNull()->unique(),
            'user_id'=>$this->integer()->notNull(),
            'expires_at'=>$this->integer()->notNull(),
            'last_login_at'=>$this->integer()
        ]);

        $this->addForeignKey('FK_user_token','token','user_id','user','id','CASCADE','CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%token}}');
    }
}
