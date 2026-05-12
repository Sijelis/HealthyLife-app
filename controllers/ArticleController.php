<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\UploadedFile;
use yii\filters\AccessControl;
use yii\data\Pagination;
use yii\web\Response;
use app\models\Article;
use app\models\Comment;
use app\models\ArticleLike;
use app\models\User;

class ArticleController extends Controller
{
    public $enableCsrfValidation = false;

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'only' => ['create', 'update', 'delete', 'like', 'add-comment'],
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $query = Article::find()
            ->where(['status' => 1])
            ->orderBy(['created_at' => SORT_DESC]);

        $pagination = new Pagination([
            'totalCount' => $query->count(),
            'pageSize' => 9,
        ]);

        $articles = $query->offset($pagination->offset)
            ->limit($pagination->limit)
            ->all();

        return $this->render('index', [
            'articles' => $articles,
            'pagination' => $pagination,
        ]);
    }

    public function actionView($id)
    {
        $article = Article::findOne($id);
        if (!$article || $article->status != 1) {
            throw new \yii\web\NotFoundHttpException('Статья не найдена');
        }

        $article->addView();

        return $this->render('view', [
            'article' => $article,
        ]);
    }

    public function actionCreate()
    {
        $article = new Article();

        if ($article->load(Yii::$app->request->post())) {
            $article->imageFile = UploadedFile::getInstance($article, 'imageFile');

            if ($article->validate()) {
                if ($article->imageFile) {
                    $filename = time() . '_' . Yii::$app->user->id . '.' . $article->imageFile->extension;
                    $path = Yii::getAlias('@webroot/uploads/articles/');

                    if (!is_dir($path)) {
                        mkdir($path, 0777, true);
                    }

                    $article->imageFile->saveAs($path . $filename);
                    $article->image = $filename;
                }

                $article->save();
                Yii::$app->session->setFlash('success', 'Статья успешно создана!');
                return $this->redirect(['view', 'id' => $article->id]);
            }
        }

        return $this->render('create', [
            'article' => $article,
        ]);
    }

    public function actionUpdate($id)
    {
        $article = Article::findOne($id);

        if (!$article || ($article->user_id != Yii::$app->user->id && !Yii::$app->user->identity->is_admin)) {
            throw new \yii\web\ForbiddenHttpException('Нет доступа');
        }

        $oldImage = $article->image;

        if ($article->load(Yii::$app->request->post())) {
            $article->imageFile = UploadedFile::getInstance($article, 'imageFile');

            if ($article->imageFile) {
                $filename = time() . '_' . Yii::$app->user->id . '.' . $article->imageFile->extension;
                $path = Yii::getAlias('@webroot/uploads/articles/');
                $article->imageFile->saveAs($path . $filename);
                $article->image = $filename;

                if ($oldImage && file_exists($path . $oldImage)) {
                    unlink($path . $oldImage);
                }
            } else {
                $article->image = $oldImage;
            }

            $article->save();
            Yii::$app->session->setFlash('success', 'Статья обновлена!');
            return $this->redirect(['view', 'id' => $article->id]);
        }

        return $this->render('update', [
            'article' => $article,
        ]);
    }

    public function actionDelete($id)
    {
        $article = Article::findOne($id);

        if (!$article || ($article->user_id != Yii::$app->user->id && !Yii::$app->user->identity->is_admin)) {
            throw new \yii\web\ForbiddenHttpException('Нет доступа');
        }

        $article->delete();
        Yii::$app->session->setFlash('success', 'Статья удалена');

        return $this->redirect(['index']);
    }

    public function actionLike()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $articleId = Yii::$app->request->post('article_id');
        $userId = Yii::$app->user->id;

        $result = ArticleLike::toggle($articleId, $userId);

        return $result;
    }

    public function actionAddComment()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $request = Yii::$app->request;
        $articleId = $request->post('article_id');
        $content = trim($request->post('content'));
        $parentId = $request->post('parent_id') ?: null;

        if (!$articleId) {
            return [
                'success' => false,
                'message' => 'ID статьи не передан'
            ];
        }

        if (empty($content)) {
            return [
                'success' => false,
                'message' => 'Комментарий не может быть пустым'
            ];
        }

        $comment = new Comment();
        $comment->article_id = $articleId;
        $comment->user_id = Yii::$app->user->id;
        $comment->content = $content;
        $comment->parent_id = $parentId;
        $comment->status = 1;
        $comment->likes = 0;
        $comment->created_at = date('Y-m-d H:i:s');

        if ($comment->save()) {
            Article::updateAllCounters(['comments_count' => 1], ['id' => $articleId]);

            $user = User::findOne(Yii::$app->user->id);
            $user->addXp(5);

            $commentHtml = $this->renderPartial('_comment', [
                'comment' => $comment,
                'article_id' => $articleId
            ]);

            $commentsCount = Article::findOne($articleId)->comments_count;

            return [
                'success' => true,
                'message' => 'Комментарий добавлен! +5 XP',
                'comment' => $commentHtml,
                'comments_count' => $commentsCount
            ];
        }

        return [
            'success' => false,
            'message' => 'Ошибка при добавлении комментария: ' . json_encode($comment->errors)
        ];
    }

    public function actionMy()
    {
        $query = Article::find()
            ->where(['user_id' => Yii::$app->user->id])
            ->orderBy(['created_at' => SORT_DESC]);

        $pagination = new Pagination([
            'totalCount' => $query->count(),
            'pageSize' => 10,
        ]);

        $articles = $query->offset($pagination->offset)
            ->limit($pagination->limit)
            ->all();

        return $this->render('my', [
            'articles' => $articles,
            'pagination' => $pagination,
        ]);
    }
}