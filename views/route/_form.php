<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Route $model */
/** @var yii\bootstrap4\ActiveForm $form */
?>

<div class="route-form">

    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>

    <div class="row">
        <div class="col-md-4">
            <?= $form->field($model, 'distance')->textInput(['type' => 'number', 'step' => '0.1']) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'duration')->textInput(['type' => 'number', 'step' => '0.1']) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'difficulty')->dropDownList([
                'Лёгкий' => 'Лёгкий',
                'Средний' => 'Средний',
                'Сложный' => 'Сложный',
            ], ['prompt' => 'Выберите сложность']) ?>
        </div>
    </div>

    <?= $form->field($model, 'imageFile')->fileInput()->label('Фото маршрута') ?>

    <?php if ($model->image): ?>
    <div class="mb-3">
        <label class="form-label">Текущее изображение:</label><br>
        <?= Html::img(Yii::$app->request->baseUrl . $model->image, ['style' => 'max-width: 300px; border-radius: 8px;']) ?>
    </div>
    <?php endif; ?>

    <div class="form-group mt-3">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>