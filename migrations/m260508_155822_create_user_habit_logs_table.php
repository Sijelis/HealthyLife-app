<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%user_habit_logs}}`.
 */
class m260508_155822_create_user_habit_logs_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%user_habit_logs}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'habit_id' => $this->integer()->notNull(),
            'completed_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
            'date_only' => $this->date()->notNull(),
            'xp_earned' => $this->integer(),
        ]);

        $this->createIndex('idx-user-habit-logs-user-date', '{{%user_habit_logs}}', ['user_id', 'date_only']);
        $this->createIndex('idx-user-habit-logs-user-habit', '{{%user_habit_logs}}', ['user_id', 'habit_id']);

        $this->addForeignKey('fk-uhlogs-users', '{{%user_habit_logs}}', 'user_id', '{{%users}}', 'id', 'CASCADE');
        $this->addForeignKey('fk-uhlogs-habits', '{{%user_habit_logs}}', 'habit_id', '{{%habits}}', 'id', 'CASCADE');
    }

    public function safeDown()
    {
        $this->dropTable('{{%user_habit_logs}}');
    }
}