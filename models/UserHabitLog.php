<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class UserHabitLog extends ActiveRecord
{
    public static function tableName()
    {
        return 'user_habit_logs';
    }

    public function getHabit()
    {
        return $this->hasOne(Habit::className(), ['id' => 'habit_id']);
    }

    /**
     * Выполнение привычки
     */
    public static function completeHabit($userId, $habitId)
    {
        $habit = Habit::findOne($habitId);
        if (!$habit) {
            return ['success' => false, 'message' => 'Привычка не найдена'];
        }

        $today = date('Y-m-d');

        $completedCount = self::find()
            ->where(['user_id' => $userId, 'habit_id' => $habitId, 'date_only' => $today])
            ->count();

        if ($completedCount >= $habit->max_times_per_day) {
            return ['success' => false, 'message' => "Вы уже выполнили '{$habit->name}' максимальное количество раз сегодня"];
        }

        $log = new UserHabitLog();
        $log->user_id = $userId;
        $log->habit_id = $habitId;
        $log->completed_at = date('Y-m-d H:i:s');
        $log->date_only = $today;
        $log->xp_earned = $habit->xp_reward;

        if (!$log->save()) {
            return ['success' => false, 'message' => 'Ошибка сохранения'];
        }

        $user = User::findOne($userId);
        $user->addXp($habit->xp_reward);

        $user->updateStreak();

        return [
            'success' => true,
            'message' => "Выполнено! +{$habit->xp_reward} XP",
            'xp_earned' => $habit->xp_reward,
            'habit_name' => $habit->name,
        ];
    }
}