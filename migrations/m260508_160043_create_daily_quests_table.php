<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%daily_quests}}`.
 */
class m260508_160043_create_daily_quests_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%daily_quests}}', [
            'id' => $this->primaryKey(),
            'date' => $this->date()->notNull(),
            'description' => $this->string()->notNull(),
            'goal_count' => $this->integer()->defaultValue(3),
            'reward_xp' => $this->integer()->defaultValue(50),
            'reward_coins' => $this->integer()->defaultValue(20),
        ]);

        $this->createIndex('idx-daily-quests-date', '{{%daily_quests}}', 'date');
    }

    public function safeDown()
    {
        $this->dropTable('{{%daily_quests}}');
    }
}
