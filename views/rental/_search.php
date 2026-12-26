<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\RentalSearch $model */
/** @var yii\bootstrap4\ActiveForm $form */
?>

<div class="rental-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>
    <?= $form->field($model, 'user_id') ?>
    <?= $form->field($model, 'bike_id') ?>
    <?= $form->field($model, 'status_id') ?>
    <?= $form->field($model, 'start_time') ?>
    <?= $form->field($model, 'end_time') ?>

    <div class="form-group">
        <?= Html::submitButton('Найти', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Сброс', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>