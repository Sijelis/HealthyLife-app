<?php

namespace app\models;

use yii\db\ActiveRecord;

class Habit extends ActiveRecord
{
    public static function tableName()
    {
        return 'habits';
    }

    public function rules()
    {
        return [
            [['name'], 'required'],
            [['name'], 'string', 'max' => 255],
            [['description'], 'string'],
            [['user_id', 'xp_reward', 'max_times_per_day', 'is_custom', 'is_active'], 'integer'],
            [['created_at'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'name' => 'Название привычки',
            'description' => 'Описание',
            'xp_reward' => 'Награда XP',
            'max_times_per_day' => 'Максимум раз в день',
        ];
    }

    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }

    public function getUserHabitLogs()
    {
        return $this->hasMany(UserHabitLog::className(), ['habit_id' => 'id']);
    }
}