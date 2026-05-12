<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%habits}}`.
 */
class m260508_155528_create_habits_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%habits}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull(),
            'description' => $this->text()->null(),
            'user_id' => $this->integer()->null(),
            'is_custom' => $this->integer()->defaultValue(0),
            'xp_reward' => $this->integer()->defaultValue(10),
            'max_times_per_day' => $this->integer()->defaultValue(1),
            'icon' => $this->string(50)->defaultValue('fas-heart'),
            'is_active' => $this->tinyInteger()->defaultValue(1),
            'created_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey('fk-habits-user', '{{%habits}}', 'user_id', '{{%users}}', 'id', 'CASCADE');

        $this->createIndex('idx-habits-user', '{{%habits}}', 'user_id');
        $this->createIndex('idx-habits-active', '{{%habits}}', 'is_active');

        $this->batchInsert('{{%habits}}', [
            'name', 'description', 'xp_reward', 'max_times_per_day', 'icon', 'is_active', 'user_id', 'is_custom'
        ], [
            ['Пить воду', 'Выпивай 8 стаканов воды в день', 5, 8, 'fas-tint', 1, null, 0],
            ['Утренняя зарядка', '10 минут зарядки после пробуждения', 20, 1, 'fas-running', 1, null, 0],
            ['Прогулка', '30 минут на свежем воздухе', 15, 2, 'fas-walking', 1, null, 0],
            ['Здоровый завтрак', 'Полезный завтрак без сахара', 10, 1, 'fas-apple-alt', 1, null, 0],
            ['Медитация', '5 минут осознанности', 15, 1, 'fas-peace', 1, null, 0],
            ['Физическая активность', '20 отжиманий', 10, 3, 'fas-dumbbell', 1, null, 0],
            ['Здоровый сон', 'Лечь спать до 23:00', 15, 1, 'fas-moon', 1, null, 0],
            ['Чтение', '15 минут чтения полезной литературы', 8, 1, 'fas-book', 1, null, 0],
            ['Отказ от сахара', 'Прожить день без сахара', 25, 1, 'fas-cookie-bite', 1, null, 0],
            ['Планирование', 'Составить список дел на день', 10, 1, 'fas-list-check', 1, null, 0],
        ]);
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-habits-user', '{{%habits}}');
        $this->dropTable('{{%habits}}');
    }
}

