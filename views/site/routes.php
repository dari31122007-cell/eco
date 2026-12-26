<?php

use yii\helpers\Html;

/** @var yii\web\View $this */

$this->title = 'Маршруты и эко-тропы';
$this->params['breadcrumbs'][] = $this->title;
?>

<style>
.route-header {
    background: linear-gradient(135deg, rgba(27, 67, 50, 0.85), rgba(45, 106, 79, 0.75)),
                url('<?= Yii::$app->request->baseUrl ?>/images/route-forest.jpg') center/cover no-repeat;
    color: white;
    padding: 80px 0;
    margin-bottom: 50px;
    border-radius: 0 0 20px 20px;
}

.route-header h1 {
    font-size: 3rem;
    font-weight: 700;
    margin-bottom: 1rem;
}

.route-header p {
    font-size: 1.2rem;
    opacity: 0.95;
}

.route-detail-card {
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    margin-bottom: 30px;
    background: white;
}

.route-detail-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 24px rgba(45, 106, 79, 0.15);
}

.route-detail-card img {
    height: 350px;
    object-fit: cover;
    width: 100%;
}

.route-detail-body {
    padding: 2rem;
}

.route-detail-body h3 {
    color: #2d6a4f;
    font-weight: 700;
    margin-bottom: 1rem;
}

.route-meta {
    display: flex;
    gap: 2rem;
    margin-bottom: 1rem;
    flex-wrap: wrap;
}

.route-meta-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #555;
}

.route-meta-item strong {
    color: #2d6a4f;
}

.badge-difficulty {
    display: inline-block;
    padding: 6px 14px;
    border-radius: 20px;
    color: white;
    font-weight: 600;
    font-size: 0.9rem;
}

.difficulty-easy { background: #95d5b2; }
.difficulty-medium { background: #52b788; }
.difficulty-hard { background: #bc6c25; }

.route-description {
    color: #555;
    line-height: 1.7;
    margin-top: 1rem;
}

.route-features {
    margin-top: 1.5rem;
    padding-top: 1.5rem;
    border-top: 1px solid #eee;
}

.route-features h5 {
    color: #2d6a4f;
    margin-bottom: 0.8rem;
}

.route-features ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.route-features li {
    padding: 0.4rem 0;
    color: #555;
    position: relative;
    padding-left: 1.5rem;
}

.route-features li:before {
    content: "✓";
    position: absolute;
    left: 0;
    color: #2d6a4f;
    font-weight: bold;
}

.section-title {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 1rem;
    color: #2d6a4f;
}

.section-subtitle {
    font-size: 1.2rem;
    color: #666;
    margin-bottom: 3rem;
}

.btn-eco-primary {
    background-color: #2d6a4f;
    border-color: #2d6a4f;
    color: white;
    padding: 12px 32px;
    font-weight: 600;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.btn-eco-primary:hover {
    background-color: #1b4332;
    border-color: #1b4332;
    color: white;
}

.btn-eco-accent {
    background-color: #f4a261;
    border-color: #f4a261;
    color: white;
    padding: 14px 36px;
    font-weight: 600;
    border-radius: 8px;
}

.btn-eco-accent:hover {
    background-color: #bc6c25;
    border-color: #bc6c25;
    color: white;
}
</style>

<!-- Заголовок страницы -->
<div class="route-header">
    <div class="container">
        <h1>Маршруты и эко-тропы</h1>
        <p>Выберите свой идеальный путь через природу — от лёгких семейных прогулок до сложных горных троп</p>
    </div>
</div>

<div class="container">
    <div class="text-center mb-5">
        <h2 class="section-title">Наши маршруты</h2>
        <p class="section-subtitle">Каждый маршрут разработан с заботой о природе и вашем комфорте</p>
    </div>

    <!-- Маршрут 1: Лесная тропа -->
    <div class="route-detail-card">
        <div class="row no-gutters">
            <div class="col-md-6">
                <?= Html::img(Yii::$app->request->baseUrl . '/images/route-forest.jpg', [
                    'alt' => 'Лесная тропа'
                ]) ?>
            </div>
            <div class="col-md-6">
                <div class="route-detail-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h3 class="mb-0">Лесная тропа</h3>
                        <span class="badge-difficulty difficulty-medium">Средняя сложность</span>
                    </div>
                    
                    <div class="route-meta">
                        <div class="route-meta-item">
                            <strong>15 км</strong> расстояние
                        </div>
                        <div class="route-meta-item">
                            <strong>2 часа</strong> продолжительность
                        </div>
                        <div class="route-meta-item">
                            <strong>Ровный</strong> рельеф
                        </div>
                    </div>

                    <p class="route-description">
                        Прогулка через вековой сосновый бор с остановками у живописных озёр. 
                        Маршрут проходит по специальным эко-тропам, не нарушая природный ландшафт. 
                        По пути вы встретите смотровые площадки, места для отдыха и информационные стенды 
                        о местной флоре и фауне.
                    </p>

                    <div class="route-features">
                        <h5>Особенности маршрута:</h5>
                        <ul>
                            <li>Остановки у трёх лесных озёр</li>
                            <li>Смотровая площадка на высоте 200 м</li>
                            <li>Информационные стенды о природе</li>
                            <li>Места для пикника</li>
                            <li>Подходит для фотографов</li>
                        </ul>
                    </div>

                    <div class="mt-4">
                        <?= Html::a('Забронировать велосипед', ['/bike/index'], [
                            'class' => 'btn btn-eco-primary',
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Маршрут 2: Парковый круг -->
    <div class="route-detail-card">
        <div class="row no-gutters">
            <div class="col-md-6 order-md-2">
                <?= Html::img(Yii::$app->request->baseUrl . '/images/route-park.jpg', [
                    'alt' => 'Парковый круг'
                ]) ?>
            </div>
            <div class="col-md-6 order-md-1">
                <div class="route-detail-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h3 class="mb-0">Парковый круг</h3>
                        <span class="badge-difficulty difficulty-easy">Лёгкий</span>
                    </div>
                    
                    <div class="route-meta">
                        <div class="route-meta-item">
                            <strong>8 км</strong> расстояние
                        </div>
                        <div class="route-meta-item">
                            <strong>1 час</strong> продолжительность
                        </div>
                        <div class="route-meta-item">
                            <strong>Ровный</strong> рельеф
                        </div>
                    </div>

                    <p class="route-description">
                        Идеальный маршрут для семейных прогулок по городскому парку с детьми. 
                        Широкие асфальтированные дорожки, безопасные пересечения, множество скамеек 
                        и детских площадок по пути. Отличный выбор для первого знакомства с электровелосипедом.
                    </p>

                    <div class="route-features">
                        <h5>Особенности маршрута:</h5>
                        <ul>
                            <li>Широкие ровные дорожки</li>
                            <li>Безопасно для детей</li>
                            <li>Кафе и туалеты по маршруту</li>
                            <li>Арендуемые детские кресла</li>
                            <li>Детские площадки на пути</li>
                        </ul>
                    </div>

                    <div class="mt-4">
                        <?= Html::a('Забронировать велосипед', ['/bike/index'], [
                            'class' => 'btn btn-eco-primary',
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Маршрут 3: Горный серпантин -->
    <div class="route-detail-card">
        <div class="row no-gutters">
            <div class="col-md-6">
                <?= Html::img(Yii::$app->request->baseUrl . '/images/route-mountain.jpg', [
                    'alt' => 'Горный серпантин'
                ]) ?>
            </div>
            <div class="col-md-6">
                <div class="route-detail-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h3 class="mb-0">Горный серпантин</h3>
                        <span class="badge-difficulty difficulty-hard">Сложный</span>
                    </div>
                    
                    <div class="route-meta">
                        <div class="route-meta-item">
                            <strong>25 км</strong> расстояние
                        </div>
                        <div class="route-meta-item">
                            <strong>3 часа</strong> продолжительность
                        </div>
                        <div class="route-meta-item">
                            <strong>Перепад</strong> 400 м
                        </div>
                    </div>

                    <p class="route-description">
                        Маршрут для опытных райдеров: подъёмы, спуски и панорамные виды гор. 
                        Электровелосипед поможет справиться с подъёмами, но маршрут требует 
                        хорошей физической подготовки. На вершине вас ждёт потрясающая панорама 
                        и место для отдыха с видом на долину.
                    </p>

                    <div class="route-features">
                        <h5>Особенности маршрута:</h5>
                        <ul>
                            <li>Панорамные виды с высоты 800 м</li>
                            <li>Требует опыта езды на велосипеде</li>
                            <li>Станция подзарядки на полпути</li>
                            <li>Инструктор сопровождает группу</li>
                            <li>Шлем и защита включены в аренду</li>
                        </ul>
                    </div>

                    <div class="mt-4">
                        <?= Html::a('Забронировать велосипед', ['/bike/index'], [
                            'class' => 'btn btn-eco-primary',
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Итоговый блок -->
    <div class="text-center py-5" style="background: linear-gradient(135deg, #2d6a4f 0%, #1b4332 100%); color: white; border-radius: 20px; margin: 50px 0;">
        <h2 class="mb-4" style="font-size: 2.2rem; font-weight: 700;">Не можете выбрать маршрут?</h2>
        <p class="lead mb-4" style="font-size: 1.2rem;">Наши инструкторы помогут подобрать маршрут под ваш уровень подготовки</p>
        <?= Html::a('Связаться с нами', ['/site/contact'], [
            'class' => 'btn btn-eco-accent',
        ]) ?>
    </div>
</div>