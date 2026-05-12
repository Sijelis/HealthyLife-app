<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%users}}`.
 */
class m260505_171158_create_users_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%users}}', [
            'id' => $this->primaryKey(),
            'username' => $this->string()->notNull()->unique(),
            'password' => $this->string()->notNull(),
            'email' => $this->string()->notNull(),
            'create_date' => $this->date()->defaultExpression('CURRENT_DATE'),
            'is_admin' => $this->integer()->defaultValue(0),
            'last_login' => $this->dateTime(null),
            'level' => $this->integer()->defaultValue(1),
            'current_xp' => $this->integer()->defaultValue(0),
            'total_xp' => $this->integer()->defaultValue(0),
            'streak_days' => $this->integer()->defaultValue(0),
            'last_streak_day' => $this->date()->null(),
            'avatar' => $this->string(255)->defaultValue('web/images/default.jpg'),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%users}}');
    }
}
