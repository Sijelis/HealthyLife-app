<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%comments}}`.
 */
class m260508_183236_create_comments_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%comments}}', [
            'id' => $this->primaryKey(),
            'article_id' => $this->integer()->notNull(),
            'user_id' => $this->integer()->notNull(),
            'parent_id' => $this->integer()->null(),
            'content' => $this->text()->notNull(),
            'likes' => $this->integer()->defaultValue(0),
            'status' => $this->tinyInteger()->defaultValue(1),
            'created_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->dateTime()->null(),
        ]);

        $this->createIndex('idx-comments-article', '{{%comments}}', 'article_id');
        $this->createIndex('idx-comments-user', '{{%comments}}', 'user_id');
        $this->createIndex('idx-comments-parent', '{{%comments}}', 'parent_id');

        $this->addForeignKey('fk-comments-article', '{{%comments}}', 'article_id', '{{%articles}}', 'id', 'CASCADE');
        $this->addForeignKey('fk-comments-user', '{{%comments}}', 'user_id', '{{%users}}', 'id', 'CASCADE');
        $this->addForeignKey('fk-comments-parent', '{{%comments}}', 'parent_id', '{{%comments}}', 'id', 'CASCADE');
    }

    public function safeDown()
    {
        $this->dropTable('{{%comments}}');
    }
}
