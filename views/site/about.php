<?php

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'Как арендовать';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-about">
    <h1><?= Html::encode($this->title) ?></h1>

    <div class="row">
        <div class="col-lg-8">
            <h2>Простой процесс аренды</h2>
            <p>Арендовать электровелосипед в EcoRide очень просто. Следуйте этим шагам:</p>
            
            <div class="card mb-3">
                <div class="card-body">
                    <h4 class="card-title">1. Регистрация</h4>
                    <p class="card-text">Создайте аккаунт на нашем сайте, указав email и пароль.</p>
                </div>
            </div>
            
            <div class="card mb-3">
                <div class="card-body">
                    <h4 class="card-title">2. Выбор велосипеда</h4>
                    <p class="card-text">Просмотрите каталог и выберите подходящий электровелосипед.</p>
                </div>
            </div>
            
            <div class="card mb-3">
                <div class="card-body">
                    <h4 class="card-title">3. Бронирование</h4>
                    <p class="card-text">Укажите дату и время аренды, выберите маршрут.</p>
                </div>
            </div>
            
            <div class="card mb-3">
                <div class="card-body">
                    <h4 class="card-title">4. Получение велосипеда</h4>
                    <p class="card-text">Приезжайте в наш пункт проката, покажите бронирование и получите велосипед.</p>
                </div>
            </div>
            
            <div class="card mb-3">
                <div class="card-body">
                    <h4 class="card-title">5. Прогулка</h4>
                    <p class="card-text">Наслаждайтесь поездкой по эко-тропам!</p>
                </div>
            </div>
            
            <div class="card mb-3">
                <div class="card-body">
                    <h4 class="card-title">6. Возврат</h4>
                    <p class="card-text">Верните велосипед в пункт проката после окончания аренды.</p>
                </div>
            </div>
        </div>
    </div>
</div>