<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%user_login_logs}}`.
 */
class m260508_172351_create_user_login_logs_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%user_login_logs}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'login_date' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
            'ip_address' => $this->string(45),
        ]);

        $this->createIndex('idx-login-logs-user', '{{%user_login_logs}}', 'user_id');
        $this->createIndex('idx-login-logs-date', '{{%user_login_logs}}', 'login_date');

        $this->addForeignKey(
            'fk-login-logs-users',
            '{{%user_login_logs}}',
            'user_id',
            '{{%users}}',
            'id',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropTable('{{%user_login_logs}}');
    }
}
