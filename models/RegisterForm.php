<?php

namespace app\models;

use Yii;
use yii\base\Model;

/**
 * LoginForm is the model behind the login form.
 *
 * @property-read User|null $user
 *
 */
class RegisterForm extends Model
{
    public $username;
    public $password;
    public $email;


    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            ['password', 'string', 'min' => 6, 'max' => 255],
            [['username', 'password', 'email'], 'required', 'message' => 'Пожалуйста заполните это поле для регистрации 😊'],
            [['username', 'password'], 'string'],
            [['username', 'email'], 'unique', 'targetClass' => User::class, 'message' => 'Похоже пользователь с таким логином или почтой уже существует, пожалуйста попробуйте другой'],
            ['email', 'email', 'message' => 'Для продолжения регистрации нужна именно почта!'],
        ];
    }

    public function register()
    {
        if ($this->validate()){
            $user = new User();
            $user->username = $this->username;
            $user->email = $this->email;
            $user->password = Yii::$app->security->generatePasswordHash($this->password);
            if ($user->save()){
                return $user;
            }
        }
        Yii::$app->session->setFlash('warning', 'Похоже что то пошло не так, попробуйте позже');
        return null;
    }
    public function attributeLabels()
    {
        return [
            'username' => 'Логин',
            'password' => 'Пароль',
            'email' => 'Почта',
        ];
    }

}
