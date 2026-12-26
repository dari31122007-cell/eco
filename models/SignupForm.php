<?php

namespace app\models;

use Yii;
use yii\base\Model;

class SignupForm extends Model
{
    public $email;
    public $password;
    public $phone;

    public function rules()
    {
        return [
            [['email', 'password'], 'required', 'message' => 'Это поле обязательно для заполнения.'],
            ['email', 'email', 'message' => 'Введите корректный email адрес.'],
            ['email', 'unique', 'targetClass' => User::class, 'message' => 'Этот email уже зарегистрирован.'],
            ['password', 'string', 'min' => 6, 'message' => 'Пароль должен содержать минимум 6 символов.'],
            ['phone', 'string', 'max' => 20, 'message' => 'Телефон должен содержать не более 20 символов.'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'email' => 'Email',
            'password' => 'Пароль',
            'phone' => 'Телефон',
        ];
    }

    public function signup()
{
    if (!$this->validate()) {
        return null;
    }
    
    $user = new User();
    $user->email = $this->email;
    $user->password_hash = Yii::$app->security->generatePasswordHash($this->password);
    $user->phone = $this->phone;
    
    // ВСЕГДА назначаем роль обычного пользователя
    $user->role_id = 1;
    
    return $user->save() ? $user : null;
}
}