<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%water_tracker}}`.
 */
class m260511_115158_create_water_tracker_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%water_tracker}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'date' => $this->date()->notNull(),
            'glasses' => $this->integer()->defaultValue(0),
            'bonus_received' => $this->tinyInteger()->defaultValue(0),
            'created_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey('fk-water-user', '{{%water_tracker}}', 'user_id', '{{%users}}', 'id', 'CASCADE');
        $this->createIndex('idx-water-user-date', '{{%water_tracker}}', ['user_id', 'date'], true);
    }

    public function safeDown()
    {
        $this->dropTable('{{%water_tracker}}');
    }
}
