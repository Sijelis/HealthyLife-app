<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%article_likes}}`.
 */
class m260508_183335_create_article_likes_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%article_likes}}', [
            'id' => $this->primaryKey(),
            'article_id' => $this->integer()->notNull(),
            'user_id' => $this->integer()->notNull(),
            'created_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->createIndex('idx-article-likes-unique', '{{%article_likes}}', ['article_id', 'user_id'], true);

        $this->addForeignKey('fk-article-likes-article', '{{%article_likes}}', 'article_id', '{{%articles}}', 'id', 'CASCADE');
        $this->addForeignKey('fk-article-likes-user', '{{%article_likes}}', 'user_id', '{{%users}}', 'id', 'CASCADE');

        $this->addColumn('{{%articles}}', 'likes_count', $this->integer()->defaultValue(0));
        $this->addColumn('{{%articles}}', 'comments_count', $this->integer()->defaultValue(0));
        $this->addColumn('{{%articles}}', 'views_count', $this->integer()->defaultValue(0));
        $this->addColumn('{{%articles}}', 'status', $this->tinyInteger()->defaultValue(1)); // 1=опубликована, 0=черновик
        $this->addColumn('{{%articles}}', 'created_at', $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'));
        $this->addColumn('{{%articles}}', 'updated_at', $this->dateTime()->null());
    }

    public function safeDown()
    {
        $this->dropTable('{{%article_likes}}');

        $this->dropColumn('{{%articles}}', 'likes_count');
        $this->dropColumn('{{%articles}}', 'comments_count');
        $this->dropColumn('{{%articles}}', 'views_count');
        $this->dropColumn('{{%articles}}', 'status');
        $this->dropColumn('{{%articles}}', 'created_at');
        $this->dropColumn('{{%articles}}', 'updated_at');
    }
}
