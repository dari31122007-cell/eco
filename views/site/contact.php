<?php

/* @var $this yii\web\View */
/* @var $form yii\bootstrap4\ActiveForm */
/* @var $model app\models\ContactForm */

use yii\bootstrap4\Html;
use yii\bootstrap4\ActiveForm;
use yii\captcha\Captcha;

$this->title = 'Контакты';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-contact">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php if (Yii::$app->session->hasFlash('contactFormSubmitted')): ?>

        <div class="alert alert-success">
            Спасибо за обращение! Мы ответим вам в ближайшее время.
        </div>

        <p>
            Если у вас есть срочные вопросы, пожалуйста, свяжитесь с нами по телефону 
            <strong><?= Yii::$app->params['adminPhone'] ?></strong> или напишите на 
            <strong><?= Yii::$app->params['adminEmail'] ?></strong>.
        </p>

    <?php else: ?>

        <p>
            Если у вас есть вопросы по аренде электровелосипедов или предложения о сотрудничестве, 
            пожалуйста, заполните форму ниже. Мы ответим вам в ближайшее время.
        </p>

        <div class="row">
            <div class="col-lg-8">

                <?php $form = ActiveForm::begin([
                    'id' => 'contact-form',
                    'layout' => 'horizontal',
                    'fieldConfig' => [
                        'template' => "{label}\n{input}\n{error}",
                        'labelOptions' => ['class' => 'col-lg-2 col-form-label mr-lg-3'],
                        'inputOptions' => ['class' => 'col-lg-10 form-control'],
                        'errorOptions' => ['class' => 'col-lg-10 invalid-feedback'],
                    ],
                ]); ?>

                    <?= $form->field($model, 'name')->textInput(['autofocus' => true]) ?>

                    <?= $form->field($model, 'email') ?>

                    <?= $form->field($model, 'subject') ?>

                    <?= $form->field($model, 'body')->textarea(['rows' => 6]) ?>

                    <?= $form->field($model, 'verifyCode')->widget(Captcha::class, [
                        'template' => '<div class="row"><div class="col-lg-3">{image}</div><div class="col-lg-9">{input}</div></div>',
                    ]) ?>

                    <div class="form-group">
                        <div class="offset-lg-2 col-lg-10">
                            <?= Html::submitButton('Отправить', ['class' => 'btn btn-primary', 'name' => 'contact-button']) ?>
                        </div>
                    </div>

                <?php ActiveForm::end(); ?>

            </div>
        </div>

    <?php endif; ?>
</div>