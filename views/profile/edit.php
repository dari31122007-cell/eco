<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\User $user */

$this->title = 'Редактирование профиля';
$this->params['breadcrumbs'][] = ['label' => 'Профиль', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<style>
    .edit-card {
        background: white;
        border-radius: 24px;
        padding: 3rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        max-width: 600px;
        margin: 0 auto;
    }
    .form-control-modern {
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        padding: 14px 18px;
        font-size: 1rem;
        transition: all 0.3s ease;
    }
    .form-control-modern:focus {
        border-color: #2d6a4f;
        box-shadow: 0 0 0 4px rgba(45, 106, 79, 0.1);
        outline: none;
    }
    .btn-save {
        background: #2d6a4f;
        color: white;
        border: none;
        padding: 14px 32px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 1.05rem;
        transition: all 0.3s ease;
        width: 100%;
    }
    .btn-save:hover {
        background: #1b4332;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(45, 106, 79, 0.3);
    }
</style>

<div class="container py-5">
    <div class="edit-card">
        <h2 style="font-weight: 700; color: #1b4332; margin-bottom: 2rem; text-align: center;">Настройки профиля</h2>

        <?php if (Yii::$app->session->hasFlash('error')): ?>
            <div class="alert alert-danger"><?= Yii::$app->session->getFlash('error') ?></div>
        <?php endif; ?>

        <?php $form = ActiveForm::begin([
            'fieldConfig' => [
                'template' => "{label}\n{input}\n{error}",
                'labelOptions' => ['class' => 'form-label fw-bold mb-2', 'style' => 'color: #1b4332;'],
                'inputOptions' => ['class' => 'form-control form-control-modern'],
                'errorOptions' => ['class' => 'invalid-feedback d-block mt-1', 'style' => 'color: #dc3545;'],
            ],
        ]); ?>

            <?= $form->field($user, 'name')->textInput([
                'placeholder' => 'Ваше имя',
                'maxlength' => true,
            ]) ?>

            <?= $form->field($user, 'email')->textInput([
                'readonly' => true,
                'style' => 'background: #f9fafb; cursor: not-allowed;',
            ]) ?>

            <?= $form->field($user, 'phone')->textInput([
                'placeholder' => '+7 (999) 123-45-67',
                'maxlength' => true,
            ]) ?>

            <div class="mt-4">
                <?= Html::submitButton('Сохранить изменения', ['class' => 'btn btn-save']) ?>
            </div>

        <?php ActiveForm::end(); ?>

        <div class="text-center mt-3">
            <?= Html::a('← Вернуться в профиль', ['index'], [
                'style' => 'color: #6b7280; text-decoration: none; font-weight: 500;'
            ]) ?>
        </div>
    </div>
</div>