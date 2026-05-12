<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

class User extends ActiveRecord implements IdentityInterface
{
    public $today_xp = 0;
    public $week_xp = 0;
    public $total_habits = 0;
    public $total_achievements = 0;

    /**
     * {@inheritdoc}
     */
    public static function findIdentity($id)
    {
        return static::findOne(['id' => $id]);
    }
    public function getIsAdmin()
    {
        return $this->is_admin == 1;
    }

    public static function tableName()
    {
        return 'users';
    }

    /**
     * {@inheritdoc}
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null;
    }

    /**
     * Finds user by username
     */
    public static function findByUsername($username)
    {
        return static::findOne(['username' => $username]);
    }

    /**
     * {@inheritdoc}
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * {@inheritdoc}
     */
    public function getAuthKey()
    {
        return null;
    }

    /**
     * {@inheritdoc}
     */
    public function validateAuthKey($authKey)
    {
        return false;
    }

    /**
     * Validates password
     */
    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password);
    }

    public function updateLastLogin()
    {
        $this->last_login = date('Y-m-d H:i:s');
        $this->save(false, ['last_login']);
    }

    public function addXp($amount)
    {
        $this->current_xp += $amount;
        $this->total_xp += $amount;

        $xpNeeded = 100 * $this->level;
        if ($this->current_xp >= $xpNeeded) {
            $this->current_xp -= $xpNeeded;
            $this->level++;
        }

        $this->save(false, ['current_xp', 'total_xp', 'level']);
    }

    public function getLevelProgress()
    {
        $needed = $this->getXpNeeded();
        if ($needed <= 0) return 0;
        return round(($this->current_xp / $needed) * 100);
    }

    public function getXpNeeded()
    {
        return 100 * $this->level;
    }

    public function updateStreak()
    {
        $today = date('Y-m-d');

        $hasTodayActivity = UserHabitLog::find()
            ->where(['user_id' => $this->id, 'date_only' => $today])
            ->exists();

        if (!$hasTodayActivity) {
            return;
        }

        if ($this->last_streak_day == $today) {
            return;
        }

        $yesterday = date('Y-m-d', strtotime('-1 day'));

        $hasYesterdayActivity = UserHabitLog::find()
            ->where(['user_id' => $this->id, 'date_only' => $yesterday])
            ->exists();

        if ($hasYesterdayActivity) {
            $this->streak_days++;
        } else {
            $this->streak_days = 1;
        }

        $this->last_streak_day = $today;
        $this->save(false, ['streak_days', 'last_streak_day']);
    }

    public function getAvatarUrl()
    {
        if (!empty($this->avatar) && file_exists(Yii::getAlias('@webroot') . '/uploads/avatars/' . $this->avatar)) {
            return '/uploads/avatars/' . $this->avatar;
        }
        return '/images/default.jpg';
    }

    public function getTitle()
    {
        if ($this->level >= 50) return "Легенда ЗОЖ";
        if ($this->level >= 30) return "Мастер здоровья";
        if ($this->level >= 20) return "Эксперт";
        if ($this->level >= 10) return "Продвинутый";
        if ($this->level >= 5) return "Активный";
        return "Новичок";
    }

    public function getHabitLogs()
    {
        return $this->hasMany(UserHabitLog::className(), ['user_id' => 'id']);
    }

    public function getTodayHabits()
    {
        return $this->hasMany(UserHabitLog::className(), ['user_id' => 'id'])
            ->where(['date_only' => date('Y-m-d')]);
    }

    public function getTodayHabitCount($habitId)
    {
        return UserHabitLog::find()
            ->where(['user_id' => $this->id, 'habit_id' => $habitId, 'date_only' => date('Y-m-d')])
            ->count();
    }

    public function getLevelColorScheme()
    {
        if ($this->level >= 50) {
            return [
                'gradient' => 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
                'border' => '#764ba2',
                'badge' => 'legendary',
                'icon' => 'fas fa-crown',
            ];
        } elseif ($this->level >= 30) {
            return [
                'gradient' => 'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)',
                'border' => '#f5576c',
                'badge' => 'master',
                'icon' => 'fas fa-gem',
            ];
        } elseif ($this->level >= 20) {
            return [
                'gradient' => 'linear-gradient(135deg, #fa709a 0%, #fee140 100%)',
                'border' => '#fa709a',
                'badge' => 'expert',
                'icon' => 'fas fa-star',
            ];
        } elseif ($this->level >= 10) {
            return [
                'gradient' => 'linear-gradient(135deg, #a8edea 0%, #fed6e3 100%)',
                'border' => '#a8edea',
                'badge' => 'advanced',
                'icon' => 'fas fa-chart-line',
            ];
        } elseif ($this->level >= 5) {
            return [
                'gradient' => 'linear-gradient(135deg, #d4fc79 0%, #96e6a1 100%)',
                'border' => '#96e6a1',
                'badge' => 'active',
                'icon' => 'fas fa-smile',
            ];
        } else {
            return [
                'gradient' => 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
                'border' => '#764ba2',
                'badge' => 'novice',
                'icon' => 'fas fa-seedling',
            ];
        }
    }

    public function getProgressBarColor()
    {
        if ($this->level >= 50) {
            return 'linear-gradient(90deg, #667eea 0%, #764ba2 100%)';
        } elseif ($this->level >= 30) {
            return 'linear-gradient(90deg, #f093fb 0%, #f5576c 100%)';
        } elseif ($this->level >= 20) {
            return 'linear-gradient(90deg, #fa709a 0%, #fee140 100%)';
        } elseif ($this->level >= 10) {
            return 'linear-gradient(90deg, #a8edea 0%, #fed6e3 100%)';
        } elseif ($this->level >= 5) {
            return 'linear-gradient(90deg, #d4fc79 0%, #96e6a1 100%)';
        } else {
            return 'linear-gradient(90deg, #28a745 0%, #20c997 100%)';
        }
    }
}