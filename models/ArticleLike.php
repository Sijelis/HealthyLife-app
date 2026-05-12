<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class ArticleLike extends ActiveRecord
{
    public static function tableName()
    {
        return 'article_likes';
    }

    public static function isLiked($articleId, $userId)
    {
        return self::find()
            ->where(['article_id' => $articleId, 'user_id' => $userId])
            ->exists();
    }

    public static function toggle($articleId, $userId)
    {
        $like = self::find()
            ->where(['article_id' => $articleId, 'user_id' => $userId])
            ->one();

        if ($like) {
            $like->delete();
            Article::updateAllCounters(['likes_count' => -1], ['id' => $articleId]);
            $liked = false;
        } else {
            $like = new self();
            $like->article_id = $articleId;
            $like->user_id = $userId;
            $like->created_at = date('Y-m-d H:i:s');
            $like->save();
            Article::updateAllCounters(['likes_count' => 1], ['id' => $articleId]);
            $liked = true;
        }

        $article = Article::findOne($articleId);

        return [
            'liked' => $liked,
            'count' => $article->likes_count
        ];
    }
}