<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%admin}}`.
 */
class m260702_194435_create_admin_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%admin}}', [
            'id' => $this->primaryKey(),
            'username' => $this->string(255)->notNull(),
            'auth_key' => $this->string(32)->notNull(),
            'password_hash' => $this->string(255)->notNull(),
            'password_reset_token' => $this->string(255)->null(),
            'verification_token' => $this->string(255)->null(),
            'email' => $this->string(255)->notNull(),
            'status' => $this->smallInteger()->notNull()->defaultValue(10),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
            'name' => $this->string(255)->null(),
            'phone' => $this->integer()->null(),
        ]);

        // Criando os índices Únicos (Unique Constraints)
        $this->createIndex(
            '{{%idx-admin-username}}',
            '{{%admin}}',
            'username',
            true // Garante o UNIQUE
        );

        $this->createIndex(
            '{{%idx-admin-email}}',
            '{{%admin}}',
            'email',
            true // Garante o UNIQUE
        );

        $this->createIndex(
            '{{%idx-admin-password_reset_token}}',
            '{{%admin}}',
            'password_reset_token',
            true // Garante o UNIQUE
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%admin}}');
    }
}
