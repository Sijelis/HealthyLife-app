<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%user_quest_progress}}`.
 */
class m260508_160143_create_user_quest_progress_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%user_quest_progress}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'quest_id' => $this->integer()->notNull(),
            'current_progress' => $this->integer()->defaultValue(0),
            'is_completed' => $this->integer()->defaultValue(0),
            'completed_at' => $this->dateTime(),
        ]);

        $this->addForeignKey('fk-uqp-users', '{{%user_quest_progress}}', 'user_id', '{{%users}}', 'id', 'CASCADE');
        $this->addForeignKey('fk-uqp-quests', '{{%user_quest_progress}}', 'quest_id', '{{%daily_quests}}', 'id', 'CASCADE');
    }

    public function safeDown()
    {
        $this->dropTable('{{%user_quest_progress}}');
    }
}
