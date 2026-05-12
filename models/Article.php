<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class Article extends ActiveRecord
{
    public $imageFile;

    public static function tableName()
    {
        return 'articles';
    }

    public function rules()
    {
        return [
            [['category'], 'string', 'max' => 50],
            [['name', 'content'], 'required'],
            [['description', 'content'], 'string'],
            [['name'], 'string', 'max' => 255],
            [['image'], 'string', 'max' => 255],
            [['user_id', 'likes_count', 'comments_count', 'views_count', 'status'], 'integer'],
            [['imageFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg', 'maxSize' => 5242880, 'checkExtensionByMimeType' => false], // Добавлен checkExtensionByMimeType
        ];
    }

    public function attributeLabels()
    {
        return [
            'name' => 'Название статьи',
            'description' => 'Краткое описание',
            'content' => 'Содержание',
            'image' => 'Изображение',
            'imageFile' => 'Изображение',
            'status' => 'Статус',
        ];
    }

    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }

    public function getComments()
    {
        return $this->hasMany(Comment::className(), ['article_id' => 'id'])
            ->where(['parent_id' => null])
            ->orderBy(['created_at' => SORT_DESC]);
    }

    public function getAllComments()
    {
        return $this->hasMany(Comment::className(), ['article_id' => 'id']);
    }

    public function getLikes()
    {
        return $this->hasMany(ArticleLike::className(), ['article_id' => 'id']);
    }

    public function isLikedByUser($userId = null)
    {
        if (!$userId) {
            $userId = Yii::$app->user->id;
        }
        if (!$userId) {
            return false;
        }
        return ArticleLike::isLiked($this->id, $userId);
    }

    public function addView()
    {
        $this->views_count++;
        return $this->save(false, ['views_count']);
    }

    public function getShortContent($length = 200)
    {
        $content = strip_tags($this->content);
        if (mb_strlen($content) > $length) {
            $content = mb_substr($content, 0, $length) . '...';
        }
        return $content;
    }

    public function getImageUrl()
    {
        if ($this->image && file_exists(Yii::getAlias('@webroot/uploads/articles/') . $this->image)) {
            return '/uploads/articles/' . $this->image;
        }
        return '/uploads/articles/default.jpg';
    }

    public function getStatusLabel()
    {
        return $this->status == 1 ? '<span class="badge bg-success">Опубликовано</span>' : '<span class="badge bg-secondary">Черновик</span>';
    }

    public function beforeSave($insert)
    {
        if ($this->isNewRecord) {
            $this->user_id = Yii::$app->user->id;
            $this->created_at = date('Y-m-d H:i:s');
        }
        $this->updated_at = date('Y-m-d H:i:s');
        return parent::beforeSave($insert);
    }

}