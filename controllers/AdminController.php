<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use yii\web\NotFoundHttpException;
use yii\data\Pagination;
use app\models\User;
use app\models\Article;
use app\models\Habit;
use app\models\Achievement;
use app\models\Comment;
use app\models\AdminLog;

class AdminController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->identity->is_admin == 1;
                        }
                    ],
                ],
                'denyCallback' => function ($rule, $action) {
                    throw new \yii\web\ForbiddenHttpException('У вас нет доступа к админ-панели');
                }
            ],
        ];
    }

    /**
     * Главная страница админ-панели
     */
    public function actionIndex()
    {
        $stats = [
            'users_count' => User::find()->count(),
            'articles_count' => Article::find()->count(),
            'habits_count' => Habit::find()->count(),
            'achievements_count' => Achievement::find()->count(),
            'comments_count' => Comment::find()->count(),
            'total_xp' => User::find()->sum('total_xp'),
            'total_habits_completed' => \app\models\UserHabitLog::find()->count(),
            'total_achievements_earned' => \app\models\UserAchievement::find()->count(),
        ];

        $recentUsers = User::find()->orderBy(['create_date' => SORT_DESC])->limit(5)->all();
        $recentLogs = AdminLog::find()->with('user')->orderBy(['created_at' => SORT_DESC])->limit(10)->all();

        return $this->render('index', [
            'stats' => $stats,
            'recentUsers' => $recentUsers,
            'recentLogs' => $recentLogs,
        ]);
    }

    /**
     * Управление пользователями
     */
    public function actionUsers()
    {
        $query = User::find()->orderBy(['id' => SORT_DESC]);

        $pagination = new Pagination([
            'totalCount' => $query->count(),
            'pageSize' => 20,
        ]);

        $users = $query->offset($pagination->offset)
            ->limit($pagination->limit)
            ->all();

        return $this->render('users', [
            'users' => $users,
            'pagination' => $pagination,
        ]);
    }

    /**
     * Редактирование пользователя
     */
    public function actionUserEdit($id)
    {
        $user = User::findOne($id);
        if (!$user) {
            throw new NotFoundHttpException('Пользователь не найден');
        }

        if ($user->load(Yii::$app->request->post()) && $user->save()) {
            AdminLog::log('edit_user', 'Отредактирован пользователь: ' . $user->username);
            Yii::$app->session->setFlash('success', 'Пользователь обновлён');
            return $this->redirect(['users']);
        }

        return $this->render('user-edit', [
            'user' => $user,
        ]);
    }

    /**
     * Удаление пользователя
     */
    public function actionUserDelete($id)
    {
        $user = User::findOne($id);
        if ($user && $user->id != Yii::$app->user->id) {
            $username = $user->username;
            $user->delete();
            AdminLog::log('delete_user', 'Удалён пользователь: ' . $username);
            Yii::$app->session->setFlash('success', 'Пользователь удалён');
        }
        return $this->redirect(['users']);
    }

    /**
     * Управление статьями
     */
    public function actionArticles()
    {
        $query = Article::find()->orderBy(['created_at' => SORT_DESC]);

        $pagination = new Pagination([
            'totalCount' => $query->count(),
            'pageSize' => 20,
        ]);

        $articles = $query->offset($pagination->offset)
            ->limit($pagination->limit)
            ->all();

        return $this->render('articles', [
            'articles' => $articles,
            'pagination' => $pagination,
        ]);
    }

    /**
     * Изменение статуса статьи (публикация/скрытие)
     */
    public function actionArticleToggle($id)
    {
        $article = Article::findOne($id);
        if ($article) {
            $article->status = $article->status == 1 ? 0 : 1;
            $article->save();
            AdminLog::log('toggle_article', 'Изменён статус статьи: ' . $article->name);
            Yii::$app->session->setFlash('success', 'Статус статьи изменён');
        }
        return $this->redirect(['articles']);
    }

    /**
     * Удаление статьи
     */
    public function actionArticleDelete($id)
    {
        $article = Article::findOne($id);
        if ($article) {
            $name = $article->name;
            $article->delete();
            AdminLog::log('delete_article', 'Удалена статья: ' . $name);
            Yii::$app->session->setFlash('success', 'Статья удалена');
        }
        return $this->redirect(['articles']);
    }

    /**
     * Управление привычками
     */
    public function actionHabits()
    {
        $query = Habit::find()->orderBy(['id' => SORT_DESC]);

        $pagination = new Pagination([
            'totalCount' => $query->count(),
            'pageSize' => 20,
        ]);

        $habits = $query->offset($pagination->offset)
            ->limit($pagination->limit)
            ->all();

        return $this->render('habits', [
            'habits' => $habits,
            'pagination' => $pagination,
        ]);
    }

    /**
     * Создание привычки
     */
    public function actionHabitCreate()
    {
        $habit = new Habit();
        $habit->is_active = 1;
        $habit->xp_reward = 10;
        $habit->max_times_per_day = 1;

        if ($habit->load(Yii::$app->request->post()) && $habit->save()) {
            AdminLog::log('create_habit', 'Создана привычка: ' . $habit->name);
            Yii::$app->session->setFlash('success', 'Привычка создана');
            return $this->redirect(['habits']);
        }

        return $this->render('habit-form', [
            'habit' => $habit,
            'isNew' => true,
        ]);
    }

    /**
     * Редактирование привычки
     */
    public function actionHabitEdit($id)
    {
        $habit = Habit::findOne($id);
        if (!$habit) {
            throw new NotFoundHttpException('Привычка не найдена');
        }

        if ($habit->load(Yii::$app->request->post()) && $habit->save()) {
            AdminLog::log('edit_habit', 'Отредактирована привычка: ' . $habit->name);
            Yii::$app->session->setFlash('success', 'Привычка обновлена');
            return $this->redirect(['habits']);
        }

        return $this->render('habit-form', [
            'habit' => $habit,
            'isNew' => false,
        ]);
    }

    /**
     * Удаление привычки
     */
    public function actionHabitDelete($id)
    {
        $habit = Habit::findOne($id);
        if ($habit) {
            $name = $habit->name;
            $habit->delete();
            AdminLog::log('delete_habit', 'Удалена привычка: ' . $name);
            Yii::$app->session->setFlash('success', 'Привычка удалена');
        }
        return $this->redirect(['habits']);
    }

    /**
     * Управление достижениями
     */
    public function actionAchievements()
    {
        $achievements = Achievement::find()->orderBy(['sort_order' => SORT_ASC])->all();

        return $this->render('achievements', [
            'achievements' => $achievements,
        ]);
    }

    /**
     * Создание достижения
     */
    public function actionAchievementCreate()
    {
        $achievement = new Achievement();

        if ($achievement->load(Yii::$app->request->post()) && $achievement->save()) {
            AdminLog::log('create_achievement', 'Создано достижение: ' . $achievement->name);
            Yii::$app->session->setFlash('success', 'Достижение создано');
            return $this->redirect(['achievements']);
        }

        return $this->render('achievement-form', [
            'achievement' => $achievement,
            'isNew' => true,
        ]);
    }

    /**
     * Редактирование достижения
     */
    public function actionAchievementEdit($id)
    {
        $achievement = Achievement::findOne($id);
        if (!$achievement) {
            throw new NotFoundHttpException('Достижение не найдено');
        }

        if ($achievement->load(Yii::$app->request->post()) && $achievement->save()) {
            AdminLog::log('edit_achievement', 'Отредактировано достижение: ' . $achievement->name);
            Yii::$app->session->setFlash('success', 'Достижение обновлено');
            return $this->redirect(['achievements']);
        }

        return $this->render('achievement-form', [
            'achievement' => $achievement,
            'isNew' => false,
        ]);
    }

    /**
     * Удаление достижения
     */
    public function actionAchievementDelete($id)
    {
        $achievement = Achievement::findOne($id);
        if ($achievement) {
            $name = $achievement->name;
            $achievement->delete();
            AdminLog::log('delete_achievement', 'Удалено достижение: ' . $name);
            Yii::$app->session->setFlash('success', 'Достижение удалено');
        }
        return $this->redirect(['achievements']);
    }

    /**
     * Комментарии
     */
    public function actionComments()
    {
        $query = Comment::find()->with('user', 'article')->orderBy(['created_at' => SORT_DESC]);

        $pagination = new Pagination([
            'totalCount' => $query->count(),
            'pageSize' => 30,
        ]);

        $comments = $query->offset($pagination->offset)
            ->limit($pagination->limit)
            ->all();

        return $this->render('comments', [
            'comments' => $comments,
            'pagination' => $pagination,
        ]);
    }

    /**
     * Удаление комментария
     */
    public function actionCommentDelete($id)
    {
        $comment = Comment::findOne($id);
        if ($comment) {
            $comment->delete();
            AdminLog::log('delete_comment', 'Удалён комментарий #' . $id);
            Yii::$app->session->setFlash('success', 'Комментарий удалён');
        }
        return $this->redirect(['comments']);
    }

    /**
     * Логи действий
     */
    public function actionLogs()
    {
        $query = AdminLog::find()->with('user')->orderBy(['created_at' => SORT_DESC]);

        $pagination = new Pagination([
            'totalCount' => $query->count(),
            'pageSize' => 50,
        ]);

        $logs = $query->offset($pagination->offset)
            ->limit($pagination->limit)
            ->all();

        return $this->render('logs', [
            'logs' => $logs,
            'pagination' => $pagination,
        ]);
    }
}