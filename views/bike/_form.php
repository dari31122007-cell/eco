<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Bike $model */
/** @var array $types */
/** @var array $statuses */

?>

<div class="bike-form">

    <?php $form = ActiveForm::begin([
        'options' => ['enctype' => 'multipart/form-data'] // Обязательно для загрузки файлов!
    ]); ?>

        <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

        <!-- Поле для выбора файла -->
        <?= $form->field($model, 'imageFile')->fileInput()->label('Фотография велосипеда') ?>

        <?php if (Yii::$app->user->identity->isAdmin()): ?>
            <?= $form->field($model, 'status_id')->dropDownList($statuses, ['prompt' => 'Выберите статус']) ?>
            <?= $form->field($model, 'type_id')->dropDownList($types, ['prompt' => 'Выберите тип']) ?>
        <?php else: ?>
            <?= $form->field($model, 'status_id')->hiddenInput(['value' => 1])->label(false) ?> 
            <?= $form->field($model, 'type_id')->hiddenInput(['value' => 2])->label(false) ?> 
        <?php endif; ?>

        <div class="form-group mt-3">
            <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
        </div>

    <?php ActiveForm::end(); ?>

</div>