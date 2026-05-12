<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use app\models\User;
use app\models\UserHabitLog;
use app\models\UserAchievement;
use yii\data\Pagination;

class LeaderboardController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'only' => ['index', 'today', 'week'],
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
        $userId = Yii::$app->user->id;

        $usersData = User::find()
            ->select([
                'users.*',
                '(SELECT COUNT(*) FROM user_habit_logs WHERE user_habit_logs.user_id = users.id) as total_habits',
                '(SELECT COUNT(*) FROM user_achievements WHERE user_achievements.user_id = users.id) as total_achievements'
            ])
            ->where(['>', 'users.total_xp', 0])
            ->orderBy(['users.total_xp' => SORT_DESC, 'users.level' => SORT_DESC]);

        $pagination = new Pagination([
            'totalCount' => $usersData->count(),
            'pageSize' => 20,
            'pageSizeParam' => false,
        ]);

        $users = $usersData->offset($pagination->offset)
            ->limit($pagination->limit)
            ->asArray()
            ->all();

        $userObjects = [];
        foreach ($users as $userData) {
            $user = User::findOne($userData['id']);
            $user->total_habits = $userData['total_habits'];
            $user->total_achievements = $userData['total_achievements'];
            $userObjects[] = $user;
        }

        $userRank = User::find()
                ->where(['>', 'total_xp', Yii::$app->user->identity->total_xp])
                ->count() + 1;

        $topUsersData = User::find()
            ->orderBy(['total_xp' => SORT_DESC])
            ->limit(3)
            ->all();

        foreach ($topUsersData as $user) {
            $user->total_habits = UserHabitLog::find()->where(['user_id' => $user->id])->count();
            $user->total_achievements = UserAchievement::find()->where(['user_id' => $user->id])->count();
        }

        return $this->render('index', [
            'users' => $userObjects,
            'pagination' => $pagination,
            'userRank' => $userRank,
            'topUsers' => $topUsersData,
            'activeTab' => 'all',
        ]);
    }

    public function actionToday()
    {
        $userId = Yii::$app->user->id;
        $today = date('Y-m-d');

        $subQuery = UserHabitLog::find()
            ->select(['user_id', 'SUM(xp_earned) as today_xp'])
            ->where(['date_only' => $today])
            ->groupBy('user_id');

        $usersData = User::find()
            ->select([
                'users.*',
                'COALESCE(t.today_xp, 0) as today_xp',
                '(SELECT COUNT(*) FROM user_habit_logs WHERE user_habit_logs.user_id = users.id) as total_habits',
                '(SELECT COUNT(*) FROM user_achievements WHERE user_achievements.user_id = users.id) as total_achievements'
            ])
            ->leftJoin(['t' => $subQuery], 't.user_id = users.id')
            ->where(['>', 'users.total_xp', 0])
            ->orderBy(['today_xp' => SORT_DESC, 'users.level' => SORT_DESC]);

        $pagination = new Pagination([
            'totalCount' => $usersData->count(),
            'pageSize' => 20,
            'pageSizeParam' => false,
        ]);

        $users = $usersData->offset($pagination->offset)
            ->limit($pagination->limit)
            ->asArray()
            ->all();

        $userObjects = [];
        foreach ($users as $userData) {
            $user = User::findOne($userData['id']);
            $user->today_xp = (int)$userData['today_xp'];
            $user->total_habits = (int)$userData['total_habits'];
            $user->total_achievements = (int)$userData['total_achievements'];
            $userObjects[] = $user;
        }

        $userTodayXp = UserHabitLog::find()
            ->where(['user_id' => $userId, 'date_only' => $today])
            ->sum('xp_earned') ?: 0;

        $userRank = UserHabitLog::find()
                ->select(['user_id', 'SUM(xp_earned) as today_xp'])
                ->where(['date_only' => $today])
                ->groupBy('user_id')
                ->having(['>', 'SUM(xp_earned)', $userTodayXp])
                ->count() + 1;

        $topUsersData = User::find()
            ->select([
                'users.*',
                'COALESCE(SUM(uhl.xp_earned), 0) as today_xp'
            ])
            ->leftJoin('user_habit_logs uhl', 'uhl.user_id = users.id AND uhl.date_only = :today', [':today' => $today])
            ->groupBy('users.id')
            ->orderBy(['today_xp' => SORT_DESC])
            ->limit(3)
            ->all();

        foreach ($topUsersData as $user) {
            $user->total_habits = UserHabitLog::find()->where(['user_id' => $user->id])->count();
            $user->total_achievements = UserAchievement::find()->where(['user_id' => $user->id])->count();
            $user->today_xp = (int)($user->today_xp ?? 0);
        }

        return $this->render('index', [
            'users' => $userObjects,
            'pagination' => $pagination,
            'userRank' => $userRank,
            'topUsers' => $topUsersData,
            'activeTab' => 'today',
            'userTodayXp' => $userTodayXp,
        ]);
    }

    public function actionWeek()
    {
        $userId = Yii::$app->user->id;
        $weekAgo = date('Y-m-d', strtotime('-7 days'));

        $subQuery = UserHabitLog::find()
            ->select(['user_id', 'SUM(xp_earned) as week_xp'])
            ->where(['>=', 'date_only', $weekAgo])
            ->groupBy('user_id');

        $usersData = User::find()
            ->select([
                'users.*',
                'COALESCE(w.week_xp, 0) as week_xp',
                '(SELECT COUNT(*) FROM user_habit_logs WHERE user_habit_logs.user_id = users.id) as total_habits',
                '(SELECT COUNT(*) FROM user_achievements WHERE user_achievements.user_id = users.id) as total_achievements'
            ])
            ->leftJoin(['w' => $subQuery], 'w.user_id = users.id')
            ->where(['>', 'users.total_xp', 0])
            ->orderBy(['week_xp' => SORT_DESC, 'users.level' => SORT_DESC]);

        $pagination = new Pagination([
            'totalCount' => $usersData->count(),
            'pageSize' => 20,
            'pageSizeParam' => false,
        ]);

        $users = $usersData->offset($pagination->offset)
            ->limit($pagination->limit)
            ->asArray()
            ->all();

        $userObjects = [];
        foreach ($users as $userData) {
            $user = User::findOne($userData['id']);
            $user->week_xp = (int)$userData['week_xp'];
            $user->total_habits = (int)$userData['total_habits'];
            $user->total_achievements = (int)$userData['total_achievements'];
            $userObjects[] = $user;
        }

        $userWeekXp = UserHabitLog::find()
            ->where(['user_id' => $userId])
            ->andWhere(['>=', 'date_only', $weekAgo])
            ->sum('xp_earned') ?: 0;

        $userRank = UserHabitLog::find()
                ->select(['user_id', 'SUM(xp_earned) as week_xp'])
                ->where(['>=', 'date_only', $weekAgo])
                ->groupBy('user_id')
                ->having(['>', 'SUM(xp_earned)', $userWeekXp])
                ->count() + 1;

        $topUsersData = User::find()
            ->select([
                'users.*',
                'COALESCE(SUM(uhl.xp_earned), 0) as week_xp'
            ])
            ->leftJoin('user_habit_logs uhl', 'uhl.user_id = users.id AND uhl.date_only >= :weekAgo', [':weekAgo' => $weekAgo])
            ->groupBy('users.id')
            ->orderBy(['week_xp' => SORT_DESC])
            ->limit(3)
            ->all();

        foreach ($topUsersData as $user) {
            $user->total_habits = UserHabitLog::find()->where(['user_id' => $user->id])->count();
            $user->total_achievements = UserAchievement::find()->where(['user_id' => $user->id])->count();
            $user->week_xp = (int)($user->week_xp ?? 0);
        }

        return $this->render('index', [
            'users' => $userObjects,
            'pagination' => $pagination,
            'userRank' => $userRank,
            'topUsers' => $topUsersData,
            'activeTab' => 'week',
            'userWeekXp' => $userWeekXp,
        ]);
    }
}