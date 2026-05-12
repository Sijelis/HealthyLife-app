<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use app\models\Habit;

class HabitController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'only' => ['create', 'update', 'delete'],
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    public function actionCreate()
    {
        $habit = new Habit();
        $habit->user_id = Yii::$app->user->id;
        $habit->is_custom = 1;
        $habit->is_active = 1;
        $habit->xp_reward = 10;
        $habit->max_times_per_day = 1;
        $habit->icon = 'fas fa-check-circle'; // Иконка по умолчанию

        if ($habit->load(Yii::$app->request->post())) {
            Yii::info('Сохранение привычки: ' . json_encode($habit->attributes), 'habit');

            if ($habit->save()) {
                Yii::$app->session->setFlash('success', 'Привычка успешно создана!');
                return $this->redirect(['profile/index']);
            } else {
                Yii::$app->session->setFlash('error', 'Ошибка сохранения: ' . json_encode($habit->errors));
            }
        }

        return $this->render('create', [
            'habit' => $habit,
        ]);
    }

    public function actionUpdate($id)
    {
        $habit = Habit::findOne($id);

        if (!$habit || ($habit->user_id != Yii::$app->user->id && !Yii::$app->user->identity->is_admin)) {
            throw new \yii\web\ForbiddenHttpException('Нет доступа');
        }

        if ($habit->load(Yii::$app->request->post()) && $habit->save()) {
            Yii::$app->session->setFlash('success', 'Привычка обновлена!');
            return $this->redirect(['profile/index']);
        }

        return $this->render('update', [
            'habit' => $habit,
        ]);
    }

    public function actionDelete($id)
    {
        $habit = Habit::findOne($id);

        if (!$habit || ($habit->user_id != Yii::$app->user->id && !Yii::$app->user->identity->is_admin)) {
            throw new \yii\web\ForbiddenHttpException('Нет доступа');
        }

        $habit->delete();
        Yii::$app->session->setFlash('success', 'Привычка удалена');

        return $this->redirect(['profile/index']);
    }
}