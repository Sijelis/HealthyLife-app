<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class AdminLog extends ActiveRecord
{
    public static function tableName()
    {
        return 'admin_logs';
    }

    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }

    public static function log($action, $description = null)
    {
        $log = new self();
        $log->user_id = Yii::$app->user->id;
        $log->action = $action;
        $log->description = $description;
        $log->ip_address = Yii::$app->request->userIP;
        $log->save();
    }
}