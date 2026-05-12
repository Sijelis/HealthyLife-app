<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%achievements}}`.
 */
class m260508_155911_create_achievements_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%achievements}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull(),
            'description' => $this->string()->notNull(),
            'icon' => $this->string(50)->defaultValue('fas-medal'),
            'xp_reward' => $this->integer()->defaultValue(50),
            'requirement_type' => $this->string(30)->notNull(), // streak, total_habits, level, habit_count, login_days
            'requirement_value' => $this->integer()->notNull(),
            'requirement_habit_id' => $this->integer()->null(), // для habit_count
            'sort_order' => $this->integer()->defaultValue(0),
        ]);

        $this->createIndex('idx-achievements-type', '{{%achievements}}', 'requirement_type');

        $this->addForeignKey(
            'fk-achievements-habit',
            '{{%achievements}}',
            'requirement_habit_id',
            '{{%habits}}',
            'id',
            'SET NULL'
        );

        $this->batchInsert('{{%achievements}}', ['name', 'description', 'icon', 'xp_reward', 'requirement_type', 'requirement_value', 'sort_order'], [
            ['Новичок', 'Выполняй привычки 3 дня подряд', 'fas-seedling', 50, 'streak', 3, 1],
            ['Упорный', 'Выполняй привычки 7 дней подряд', 'fas-fire', 100, 'streak', 7, 2],
            ['Железная воля', 'Выполняй привычки 30 дней подряд', 'fas-dragon', 200, 'streak', 30, 3],
            ['Легенда', 'Выполняй привычки 100 дней подряд', 'fas-crown', 500, 'streak', 100, 4],

            ['Новичок ЗОЖ', 'Достигни 5 уровня', 'fas-star', 50, 'level', 5, 10],
            ['Энтузиаст', 'Достигни 10 уровня', 'fas-star-of-life', 100, 'level', 10, 11],
            ['Эксперт', 'Достигни 25 уровня', 'fas-trophy', 200, 'level', 25, 12],
            ['Мастер', 'Достигни 50 уровня', 'fas-crown', 500, 'level', 50, 13],

            ['Первые шаги', 'Выполни 10 привычек за всё время', 'fas-shoe-prints', 30, 'total_habits', 10, 20],
            ['Активный', 'Выполни 100 привычек за всё время', 'fas-bicycle', 80, 'total_habits', 100, 21],
            ['Марафонец', 'Выполни 500 привычек за всё время', 'fas-running', 150, 'total_habits', 500, 22],
            ['Чемпион', 'Выполни 1000 привычек за всё время', 'fas-medal', 300, 'total_habits', 1000, 23],

            ['Постоянный', 'Заходи на сайт 7 дней', 'fas-calendar-week', 30, 'login_days', 7, 30],
            ['Ветеран', 'Заходи на сайт 30 дней', 'fas-calendar-alt', 80, 'login_days', 30, 31],
            ['Преданный', 'Заходи на сайт 100 дней', 'fas-calendar-check', 150, 'login_days', 100, 32],
        ]);

        $habits = (new \yii\db\Query())->select(['id', 'name'])->from('{{%habits}}')->all();
        foreach ($habits as $habit) {
            $habitName = $habit['name'];
            $this->insert('{{%achievements}}', [
                'name' => "Мастер {$habitName}",
                'description' => "Выполни привычку '{$habitName}' 50 раз",
                'icon' => 'fas-tasks',
                'xp_reward' => 100,
                'requirement_type' => 'habit_count',
                'requirement_value' => 50,
                'requirement_habit_id' => $habit['id'],
                'sort_order' => 40,
            ]);
        }
    }

    public function safeDown()
    {
        $this->dropTable('{{%achievements}}');
    }
}