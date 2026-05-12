<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%admin_logs}}`.
 */
class m260512_112219_create_admin_logs_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%admin_logs}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'action' => $this->string(100)->notNull(),
            'description' => $this->text(),
            'ip_address' => $this->string(45),
            'created_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey('fk-admin-logs-user', '{{%admin_logs}}', 'user_id', '{{%users}}', 'id', 'CASCADE');
    }

    public function safeDown()
    {
        $this->dropTable('{{%admin_logs}}');
    }
}
