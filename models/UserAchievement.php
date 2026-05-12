<?php

namespace app\models;

use yii\db\ActiveRecord;

class UserAchievement extends ActiveRecord
{
    public static function tableName()
    {
        return 'user_achievements';
    }

    public function getAchievement()
    {
        return $this->hasOne(Achievement::className(), ['id' => 'achievement_id']);
    }

    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }
}