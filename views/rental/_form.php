<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Rental $model */
/** @var yii\bootstrap4\ActiveForm $form */
/** @var array $bikes */
/** @var array $statuses */
/** @var array $users */
?>

<div class="rental-form">

    <?php $form = ActiveForm::begin(); ?>

    <?php if (Yii::$app->user->identity->isAdmin()): ?>
        <?= $form->field($model, 'user_id')->dropDownList($users, ['prompt' => 'Выберите пользователя'])->label('Пользователь') ?>
    <?php endif; ?>

    <?= $form->field($model, 'bike_id')->dropDownList($bikes, ['prompt' => 'Выберите велосипед']) ?>

    <?= $form->field($model, 'status_id')->dropDownList($statuses, ['prompt' => 'Выберите статус']) ?>

    <?= $form->field($model, 'start_time')->input('datetime-local') ?>

    <?= $form->field($model, 'end_time')->input('datetime-local') ?>

    <div class="form-group mt-3">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>