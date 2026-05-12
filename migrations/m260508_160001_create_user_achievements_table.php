<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%user_achievements}}`.
 */
class m260508_160001_create_user_achievements_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%user_achievements}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'achievement_id' => $this->integer()->notNull(),
            'earned_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
            'is_seen' => $this->integer()->defaultValue(0),
        ]);

        $this->createIndex('idx-uach-user', '{{%user_achievements}}', 'user_id');
        $this->createIndex('idx-uach-user-ach', '{{%user_achievements}}', ['user_id', 'achievement_id'], true);

        $this->addForeignKey(
            'fk-uach-users',
            '{{%user_achievements}}',
            'user_id',
            '{{%users}}',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-uach-achievements',
            '{{%user_achievements}}',
            'achievement_id',
            '{{%achievements}}',
            'id',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropTable('{{%user_achievements}}');
    }
}
