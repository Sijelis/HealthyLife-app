<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%user_habits}}`.
 */
class m260508_192321_create_user_habits_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%user_habits}}', [
            'id' => $this->primaryKey(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%user_habits}}');
    }
}
