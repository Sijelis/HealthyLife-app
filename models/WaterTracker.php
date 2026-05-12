<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class WaterTracker extends ActiveRecord
{
    public static function tableName()
    {
        return 'water_tracker';
    }

    public function rules()
    {
        return [
            [['user_id', 'date'], 'required'],
            [['user_id', 'glasses', 'bonus_received'], 'integer'],
            [['date'], 'safe'],
            [['user_id', 'date'], 'unique', 'targetAttribute' => ['user_id', 'date']],
        ];
    }

    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }

    public static function addGlass($userId, $glasses = 1)
    {
        $today = date('Y-m-d');
        $record = self::find()
            ->where(['user_id' => $userId, 'date' => $today])
            ->one();

        if (!$record) {
            $record = new self();
            $record->user_id = $userId;
            $record->date = $today;
            $record->glasses = 0;
            $record->bonus_received = 0;
        }

        $newGlasses = min(8, $record->glasses + $glasses);
        $record->glasses = $newGlasses;
        $record->save();

        $xpEarned = 0;

        if ($newGlasses >= 8 && !$record->bonus_received) {
            $record->bonus_received = 1;
            $record->save();

            $user = User::findOne($userId);
            $user->addXp(25);
            $xpEarned = 25;
        }

        return [
            'glasses' => $newGlasses,
            'xp_earned' => $xpEarned,
        ];
    }

    public static function getTodayGlasses($userId)
    {
        $record = self::find()
            ->where(['user_id' => $userId, 'date' => date('Y-m-d')])
            ->one();

        return $record ? $record->glasses : 0;
    }

    public static function resetToday($userId)
    {
        $record = self::find()
            ->where(['user_id' => $userId, 'date' => date('Y-m-d')])
            ->one();

        if ($record) {
            $record->delete();
        }
    }
}