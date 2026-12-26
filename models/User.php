<?php

namespace app\models;

use Yii;
use yii\web\IdentityInterface;

class User extends \yii\db\ActiveRecord implements IdentityInterface
{
    public static function tableName()
    {
        return 'user';
    }

    public function rules()
    {
        return [
            [['email'], 'required'],
            [['role_id'], 'integer'],
            [['email', 'name'], 'string', 'max' => 100],
            [['password_hash'], 'string', 'max' => 255],
            [['phone'], 'string', 'max' => 20],
            ['email', 'email'],
            ['email', 'unique', 'targetClass' => self::class, 'filter' => function ($query) {
                if (!$this->isNewRecord) {
                    $query->andWhere(['not', ['id' => $this->id]]);
                }
            }],
            ['password_hash', 'required', 'on' => 'create'],
            [['role_id'], 'exist', 'skipOnError' => true, 'targetClass' => Role::className(), 'targetAttribute' => ['role_id' => 'id']],
        ];
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios['create'] = ['email', 'password_hash', 'name', 'phone', 'role_id'];
        $scenarios['update'] = ['email', 'name', 'phone'];
        return $scenarios;
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'email' => 'Email',
            'name' => 'Имя',
            'password_hash' => 'Пароль',
            'phone' => 'Телефон',
            'role_id' => 'Роль',
        ];
    }

    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return null;
    }

    public function validateAuthKey($authKey)
    {
        return false;
    }

    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            // Хешируем пароль ТОЛЬКО при создании
            if ($insert && !empty($this->password_hash)) {
                if (!preg_match('/^\$2[axy]\$\d\d\$/', $this->password_hash)) {
                    $this->password_hash = Yii::$app->security->generatePasswordHash($this->password_hash);
                }
            }
            return true;
        }
        return false;
    }

    public function isAdmin()
    {
        return $this->role_id == 2;
    }

    public function getRentals()
    {
        return $this->hasMany(Rental::className(), ['user_id' => 'id']);
    }

    public function getRole()
    {
        return $this->hasOne(Role::className(), ['id' => 'role_id']);
    }
}