<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use app\models\User;
use app\models\Achievement;
use app\models\UserAchievement;

class AchievementController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'only' => ['index', 'view'],
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    /**
     * Страница всех достижений
     */
    public function actionIndex()
    {
        $userId = Yii::$app->user->id;

        $allAchievements = Achievement::find()
            ->orderBy(['sort_order' => SORT_ASC])
            ->all();

        $earnedIds = UserAchievement::find()
            ->where(['user_id' => $userId])
            ->select('achievement_id')
            ->column();

        $progress = $this->calculateProgress($userId);

        return $this->render('index', [
            'allAchievements' => $allAchievements,
            'earnedIds' => $earnedIds,
            'progress' => $progress,
        ]);
    }


    private function calculateProgress($userId)
    {
        $user = User::findOne($userId);

        $totalHabits = (new \yii\db\Query())
            ->from('user_habit_logs')
            ->where(['user_id' => $userId])
            ->count();

        $loginDays = (new \yii\db\Query())
            ->from('user_login_logs')
            ->where(['user_id' => $userId])
            ->select('COUNT(DISTINCT DATE(login_date))')
            ->scalar();

        $habitCounts = (new \yii\db\Query())
            ->select(['habit_id', 'COUNT(*) as cnt'])
            ->from('user_habit_logs')
            ->where(['user_id' => $userId])
            ->groupBy('habit_id')
            ->all();

        $habitCountsMap = [];
        foreach ($habitCounts as $hc) {
            $habitCountsMap[$hc['habit_id']] = $hc['cnt'];
        }

        return [
            'streak' => $user->streak_days ?? 0,
            'level' => $user->level ?? 1,
            'total_habits' => $totalHabits,
            'login_days' => $loginDays ?: 1,
            'habit_counts' => $habitCountsMap,
        ];
    }
}