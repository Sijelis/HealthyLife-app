<?php

namespace app\models;

use yii\db\ActiveRecord;

class Achievement extends ActiveRecord
{
    public static function tableName()
    {
        return 'achievements';
    }

    /**
     * Проверка и выдача достижений
     * @param int $userId ID пользователя
     * @param string $type Тип достижения
     * @param int $value Текущее значение пользователя
     * @param int|null $habitId ID привычки (для habit_count)
     * @return array Массив выданных достижений
     */
    public static function checkAndAward($userId, $type, $value, $habitId = null)
    {
        $query = self::find()->where(['requirement_type' => $type]);

        if ($habitId !== null) {
            $query->andWhere(['requirement_habit_id' => $habitId]);
        } else {
            $query->andWhere(['requirement_habit_id' => null]);
        }

        $achievements = $query->all();

        $newAchievements = [];

        foreach ($achievements as $achievement) {
            $exists = UserAchievement::find()
                ->where(['user_id' => $userId, 'achievement_id' => $achievement->id])
                ->exists();

            if ($exists) {
                continue;
            }

            $condition = false;
            switch ($type) {
                case 'streak':
                    $condition = $value >= $achievement->requirement_value;
                    break;
                case 'level':
                    $condition = $value >= $achievement->requirement_value;
                    break;
                case 'total_habits':
                    $condition = $value >= $achievement->requirement_value;
                    break;
                case 'login_days':
                    $condition = $value >= $achievement->requirement_value;
                    break;
                case 'habit_count':
                    $condition = $value >= $achievement->requirement_value;
                    break;
            }

            if ($condition) {
                $userAchievement = new UserAchievement();
                $userAchievement->user_id = $userId;
                $userAchievement->achievement_id = $achievement->id;
                $userAchievement->earned_at = date('Y-m-d H:i:s');
                $userAchievement->is_seen = 0;
                $userAchievement->save();

                $user = User::findOne($userId);
                $user->addXp($achievement->xp_reward);

                $newAchievements[] = $achievement;
            }
        }

        return $newAchievements;
    }
}