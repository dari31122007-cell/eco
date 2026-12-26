<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../vendor/yiisoft/yii2/Yii.php';
$config = require __DIR__ . '/../config/web.php';
new yii\web\Application($config);

// Прямая запись в БД, минуя beforeSave()
$hash = Yii::$app->security->generatePasswordHash('admin');
\app\models\User::updateAll(
    ['password_hash' => $hash, 'role_id' => 1], 
    ['email' => 'admin']
);
echo "✅ Пароль администратора исправлен!";