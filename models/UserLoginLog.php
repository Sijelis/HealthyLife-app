<?php

namespace app\models;

use yii\db\ActiveRecord;

class UserLoginLog extends ActiveRecord
{
    public static function tableName()
    {
        return 'user_login_logs';
    }

    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }
}