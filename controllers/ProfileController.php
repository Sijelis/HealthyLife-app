<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use yii\web\Response;
use app\models\User;
use app\models\Habit;
use app\models\UserHabitLog;
use app\models\Achievement;
use app\models\UserAchievement;
use app\models\WaterTracker;

class ProfileController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'only' => ['index', 'update', 'complete-habit'],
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
        $user = Yii::$app->user->identity;
        $user->updateStreak();

        $habits = Habit::find()
            ->where(['is_active' => 1])
            ->andWhere(['OR', ['user_id' => null], ['user_id' => $user->id]])
            ->orderBy(['is_custom' => SORT_ASC, 'name' => SORT_ASC])
            ->all();

        $waterGlasses = \app\models\WaterTracker::getTodayGlasses($user->id);
        $waterRecord = \app\models\WaterTracker::find()
            ->where(['user_id' => $user->id, 'date' => date('Y-m-d')])
            ->one();
        if ($waterRecord) {
            $waterGlasses = $waterRecord->glasses;
        }

        $habitsProgress = [];
        foreach ($habits as $habit) {
            $completedToday = UserHabitLog::find()
                ->where(['user_id' => $user->id, 'habit_id' => $habit->id, 'date_only' => date('Y-m-d')])
                ->count();

            $habitsProgress[$habit->id] = [
                'completed' => $completedToday,
                'max' => $habit->max_times_per_day,
                'can_complete' => $completedToday < $habit->max_times_per_day,
                'habit' => $habit
            ];
        }

        $stats = $this->getUserStats($user);

        $recentLogs = UserHabitLog::find()
            ->with('habit')
            ->where(['user_id' => $user->id])
            ->orderBy(['completed_at' => SORT_DESC])
            ->limit(5)
            ->all();

        $allAchievements = Achievement::find()
            ->orderBy(['sort_order' => SORT_ASC])
            ->all();

        $earnedIds = UserAchievement::find()
            ->where(['user_id' => $user->id])
            ->select('achievement_id')
            ->column();

        $totalHabits = UserHabitLog::find()
            ->where(['user_id' => $user->id])
            ->count();

        $loginDays = UserHabitLog::find()
            ->where(['user_id' => $user->id])
            ->select('date_only')
            ->distinct()
            ->count();

        $habitCounts = (new \yii\db\Query())
            ->select(['habit_id', 'COUNT(*) as cnt'])
            ->from('user_habit_logs')
            ->where(['user_id' => $user->id])
            ->groupBy('habit_id')
            ->all();

        $habitCountsMap = [];
        foreach ($habitCounts as $hc) {
            $habitCountsMap[$hc['habit_id']] = $hc['cnt'];
        }

        $achievementsProgress = [];
        foreach ($allAchievements as $achievement) {
            $currentProgress = 0;
            $maxProgress = $achievement->requirement_value;

            switch ($achievement->requirement_type) {
                case 'streak':
                    $currentProgress = min($user->streak_days, $maxProgress);
                    break;
                case 'level':
                    $currentProgress = min($user->level, $maxProgress);
                    break;
                case 'total_habits':
                    $currentProgress = min($totalHabits, $maxProgress);
                    break;
                case 'login_days':
                    $currentProgress = min($loginDays, $maxProgress);
                    break;
                case 'habit_count':
                    if ($achievement->requirement_habit_id) {
                        $currentProgress = min($habitCountsMap[$achievement->requirement_habit_id] ?? 0, $maxProgress);
                    }
                    break;
            }

            $achievementsProgress[$achievement->id] = [
                'current' => $currentProgress,
                'max' => $maxProgress,
                'percent' => $maxProgress > 0 ? round(($currentProgress / $maxProgress) * 100) : 0,
            ];
        }

        return $this->render('index', [
            'user' => $user,
            'stats' => $stats,
            'habitsProgress' => $habitsProgress,
            'recentLogs' => $recentLogs,
            'allAchievements' => $allAchievements,
            'earnedIds' => $earnedIds,
            'achievementsProgress' => $achievementsProgress,
            'waterGlasses' => $waterGlasses,
        ]);
    }

    public function actionResetWater()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        \app\models\WaterTracker::resetToday(Yii::$app->user->id);
        return ['success' => true];
    }

    public function actionView($id)
    {
        $user = User::findOne($id);

        if (!$user) {
            throw new \yii\web\NotFoundHttpException('Пользователь не найден');
        }

        $habits = Habit::find()
            ->where(['is_active' => 1])
            ->andWhere(['OR', ['user_id' => null], ['user_id' => $user->id]])
            ->orderBy(['is_custom' => SORT_ASC, 'name' => SORT_ASC])
            ->all();

        $habitsProgress = [];
        foreach ($habits as $habit) {
            $completedToday = UserHabitLog::find()
                ->where(['user_id' => $user->id, 'habit_id' => $habit->id, 'date_only' => date('Y-m-d')])
                ->count();

            $habitsProgress[$habit->id] = [
                'completed' => $completedToday,
                'max' => $habit->max_times_per_day,
                'habit' => $habit
            ];
        }

        $stats = $this->getUserStats($user);

        $recentLogs = UserHabitLog::find()
            ->with('habit')
            ->where(['user_id' => $user->id])
            ->orderBy(['completed_at' => SORT_DESC])
            ->limit(10)
            ->all();

        $allAchievements = Achievement::find()
            ->orderBy(['sort_order' => SORT_ASC])
            ->all();

        $earnedIds = UserAchievement::find()
            ->where(['user_id' => $user->id])
            ->select('achievement_id')
            ->column();

        return $this->render('view', [
            'viewUser' => $user,
            'stats' => $stats,
            'habitsProgress' => $habitsProgress,
            'recentLogs' => $recentLogs,
            'allAchievements' => $allAchievements,
            'earnedIds' => $earnedIds,
        ]);
    }

    private function getUserStats($user)
    {
        $totalHabits = UserHabitLog::find()->where(['user_id' => $user->id])->count();
        $habitsToday = UserHabitLog::find()
            ->where(['user_id' => $user->id, 'date_only' => date('Y-m-d')])
            ->count();
        $achievementsCount = UserAchievement::find()
            ->where(['user_id' => $user->id])
            ->count();

        return [
            'habits_completed_today' => $habitsToday,
            'total_habits' => $totalHabits,
            'achievements_count' => $achievementsCount,
            'days_on_site' => (new \DateTime($user->create_date))->diff(new \DateTime())->days,
        ];
    }

    public function actionUpdateAvatar()
{
    $user = Yii::$app->user->identity;

    if (Yii::$app->request->isPost) {
        $file = \yii\web\UploadedFile::getInstanceByName('avatar');
        
        if ($file && $file->size < 5000000) {
           
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $extension = strtolower($file->extension);
            
            if (!in_array($extension, $allowedExtensions)) {
                Yii::$app->session->setFlash('error', 'Разрешены только изображения (JPG, PNG, GIF, WEBP)');
                return $this->redirect(['index']);
            }
            
          
            $filename = time() . '_' . $user->id . '.' . $file->extension;
            $path = Yii::getAlias('@webroot/uploads/avatars/');
            
            if (!is_dir($path)) {
                mkdir($path, 0777, true);
            }
            
           
            if ($user->avatar != 'default.png' && file_exists($path . $user->avatar)) {
                unlink($path . $user->avatar);
            }
            
            
            if ($file->saveAs($path . $filename)) {
                $user->avatar = $filename;
                $user->save(false, ['avatar']);
                Yii::$app->session->setFlash('success', 'Аватар успешно обновлен!');
            } else {
                Yii::$app->session->setFlash('error', 'Ошибка при сохранении файла');
            }
        } elseif ($file && $file->size >= 5000000) {
            Yii::$app->session->setFlash('error', 'Файл слишком большой. Максимальный размер 5MB');
        } elseif (!$file) {
            Yii::$app->session->setFlash('error', 'Выберите файл для загрузки');
        }
    }

    return $this->redirect(['index']);
}

    public function actionCompleteHabit()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $habitId = Yii::$app->request->post('habit_id');
        $userId = Yii::$app->user->id;

        $result = UserHabitLog::completeHabit($userId, $habitId);

        if ($result['success']) {
            $user = User::findOne($userId);

            $user->updateStreak();

            $today = date('Y-m-d');
            $habitsToday = UserHabitLog::find()
                ->where(['user_id' => $userId, 'date_only' => $today])
                ->count();

            $totalHabits = UserHabitLog::find()
                ->where(['user_id' => $userId])
                ->count();

            $newAchievements = $this->checkAchievements($userId);

            $habit = Habit::findOne($habitId);
            $completedToday = UserHabitLog::find()
                ->where(['user_id' => $userId, 'habit_id' => $habitId, 'date_only' => $today])
                ->count();
            $canComplete = $completedToday < $habit->max_times_per_day;

            return [
                'success' => true,
                'message' => $result['message'],
                'xp_earned' => $result['xp_earned'],
                'current_xp' => $user->current_xp,
                'total_xp' => $user->total_xp,
                'level' => $user->level,
                'level_progress' => $user->getLevelProgress(),
                'xp_needed' => $user->getXpNeeded(),
                'streak_days' => $user->streak_days,
                'habit_progress' => [
                    'completed' => $completedToday,
                    'max_times_per_day' => $habit->max_times_per_day,
                    'can_complete' => $canComplete
                ],
                'stats' => [
                    'habits_today' => $habitsToday,
                    'total_habits' => $totalHabits,
                ],
                'new_achievements' => $newAchievements,
            ];
        }

        return ['success' => false, 'message' => $result['message']];
    }


    private function checkAchievements($userId)
    {
        $user = User::findOne($userId);

        $totalHabits = (new \yii\db\Query())
            ->from('user_habit_logs')
            ->where(['user_id' => $userId])
            ->count();

        $loginDays = (new \yii\db\Query())
            ->from('user_habit_logs')
            ->where(['user_id' => $userId])
            ->select('date_only')
            ->distinct()
            ->count();

        $habitCounts = (new \yii\db\Query())
            ->select(['habit_id', 'COUNT(*) as cnt'])
            ->from('user_habit_logs')
            ->where(['user_id' => $userId])
            ->groupBy('habit_id')
            ->all();

        $newAchievements = [];

        $newAchievements = array_merge($newAchievements, Achievement::checkAndAward($userId, 'streak', $user->streak_days));
        $newAchievements = array_merge($newAchievements, Achievement::checkAndAward($userId, 'level', $user->level));
        $newAchievements = array_merge($newAchievements, Achievement::checkAndAward($userId, 'total_habits', $totalHabits));
        $newAchievements = array_merge($newAchievements, Achievement::checkAndAward($userId, 'login_days', $loginDays ?: 1));

        foreach ($habitCounts as $hc) {
            $newAchievements = array_merge($newAchievements, Achievement::checkAndAward($userId, 'habit_count', $hc['cnt'], $hc['habit_id']));
        }

        $result = [];
        foreach ($newAchievements as $achievement) {
            $result[] = [
                'name' => $achievement->name,
                'description' => $achievement->description,
                'icon' => $achievement->icon,
                'xp_reward' => $achievement->xp_reward,
            ];
        }

        return $result;
    }

    public function actionTrackWater()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $glasses = Yii::$app->request->post('glasses');
        $userId = Yii::$app->user->id;

        $result = \app\models\WaterTracker::addGlass($userId, $glasses);

        return [
            'success' => true,
            'glasses' => $result['glasses'],
            'xp_earned' => $result['xp_earned']
        ];
    }
}