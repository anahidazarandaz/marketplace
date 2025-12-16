<?php

use yii\db\Migration;

class m251216_062637_seed_admin_user extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $username = 'admin';
        $email = 'admin@example.com';
        $password = 'admin123'; // change immediately after first login

        // Prevent duplicate admin creation
        $exists = (new \yii\db\Query())
            ->from('{{%user}}')
            ->where(['username' => $username])
            ->exists();

        if ($exists) {
            echo "Admin user already exists.\n";
            return;
        }

        $this->insert('{{%user}}', [
            'username'      => $username,
            'email'         => $email,
            'password_hash' => Yii::$app->security->generatePasswordHash($password),
            'auth_key'      => Yii::$app->security->generateRandomString(),
            'status'        => 10, // active
            'created_at'    => time(),
            'updated_at'    => time(),
            'role'          => 'admin',
        ]);

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->delete('{{%user}}', ['username' => 'admin']);
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m251216_062637_seed_admin_user cannot be reverted.\n";

        return false;
    }
    */
}
