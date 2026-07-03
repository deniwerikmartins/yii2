<?php

use yii\db\Migration; // Classe base de migração do Yii2.

/**
 * Handles the creation of table `{{%user}}`.
 * 
 * As migrações no Yii2 servem como controle de versão para o seu banco de dados.
 * Elas garantem que a estrutura do banco possa ser replicada facilmente em qualquer ambiente.
 */
class m260701_215358_create_user_table extends Migration
{
    /**
     * safeUp() executa a migração dentro de uma transação de banco de dados (se suportado).
     * Se qualquer query falhar, toda a migração é revertida (rollback) automaticamente.
     * Use safeUp() em vez de up() para garantir a integridade dos dados e estrutura.
     */
    public function safeUp()
    {
        $tableOptions = null;
        // $this->db representa a conexão ativa. Podemos inspecionar o driver (ex: mysql, pgsql, sqlite).
        if ($this->db->driverName === 'mysql') {
            // Ajustado para refletir o seu novo banco de dados em utf8mb4
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        // createTable() cria uma nova tabela.
        // O Yii2 usa a notação de chaves duplas e porcentagem {{%nome_tabela}} para referenciar tabelas.
        // O '%' indica ao Yii2 para aplicar automaticamente o prefixo de tabela definido nas configurações de conexão do DB.
        $this->createTable('{{%user}}', [
            // O Yii2 oferece um construtor de esquema independente de banco de dados (Schema Builder).
            // Métodos como primaryKey(), string(), integer() geram a sintaxe SQL correta para o banco ativo (MySQL, Postgres, etc).
            'id' => $this->primaryKey(),
            'username' => $this->string()->notNull()->unique(),
            'auth_key' => $this->string(32)->notNull(),
            'password_hash' => $this->string()->notNull(),
            'password_reset_token' => $this->string()->unique(),
            'email' => $this->string()->notNull()->unique(),

            'status' => $this->smallInteger()->notNull()->defaultValue(10),
            'created_at' => $this->integer()->notNull(), // Timestamps são salvos comumente como inteiros Unix no Yii2.
            'updated_at' => $this->integer()->notNull(),
        ], $tableOptions);
    }

    /**
     * safeDown() é o inverso de safeUp(). Deve conter os comandos para desfazer o que safeUp() fez.
     * É executado quando rodamos: php yii migrate/down
     */
    public function safeDown()
    {
        // Exclui a tabela do banco de dados de forma segura sob transação.
        $this->dropTable('{{%user}}');
    }
}
