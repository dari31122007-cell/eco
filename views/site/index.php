<?php

use yii\helpers\Html;

/** @var yii\web\View $this */

$this->title = 'EcoRide — Аренда электровелосипедов для эко-прогулок';
$this->params['meta_description'] = 'Арендуйте электровелосипед и откройте для себя живописные эко-тропы. Комфортные прогулки по природе без вреда для экологии.';
?>

<style>

.hero-section {
    position: relative;
    background: url('<?= Yii::$app->request->baseUrl ?>/images/hero-bg.webp') center top no-repeat;
    background-size: cover; 
    min-height: 70vh;
    max-height: 800px;
    display: flex;
    align-items: center;
    padding: 0;
    margin-top: 0;
}
.hero-overlay {
    position: absolute; top: 0; left: 0; right: 0; bottom: 0;
    background: linear-gradient(135deg, rgba(27, 67, 50, 0.75) 0%, rgba(45, 106, 79, 0.65) 100%);
}
.hero-content { position: relative; z-index: 2; padding-top: 180px; padding-bottom: 80px; }
.hero-content h1 { font-size: 4rem; font-weight: 700; line-height: 1.1; text-shadow: 2px 2px 8px rgba(0,0,0,0.4); margin-bottom: 1.5rem; }
.hero-content p { font-size: 1.4rem; text-shadow: 1px 1px 4px rgba(0,0,0,0.3); margin-bottom: 2rem; }


.feature-card {
    background: white; border-radius: 16px; padding: 2.5rem 2rem;
    transition: all 0.3s ease; box-shadow: 0 4px 6px rgba(0,0,0,0.07); height: 100%; border-top: 4px solid #2d6a4f;
}
.feature-card:hover { transform: translateY(-10px); box-shadow: 0 12px 24px rgba(45, 106, 79, 0.15); }
.feature-number {
    display: inline-block; width: 60px; height: 60px; line-height: 60px;
    background: #2d6a4f; color: white; border-radius: 50%; font-size: 1.5rem; font-weight: 700; margin-bottom: 1.5rem;
}

.route-card { border-radius: 16px; overflow: hidden; transition: all 0.3s ease; box-shadow: 0 4px 6px rgba(0,0,0,0.07); }
.route-card:hover { transform: translateY(-8px); box-shadow: 0 12px 24px rgba(0,0,0,0.15); }
.route-card img { height: 280px; object-fit: cover; transition: transform 0.3s ease; }
.route-card:hover img { transform: scale(1.05); }


.stats-section { background: linear-gradient(135deg, #2d6a4f 0%, #1b4332 100%); color: white; padding: 80px 0; }
.stat-item { text-align: center; padding: 20px; }
.stat-number { font-size: 3.5rem; font-weight: 700; margin-bottom: 10px; }
.stat-label { font-size: 1.1rem; opacity: 0.9; }


.testimonial-card {
    background: white; border-radius: 16px; padding: 2rem;
    box-shadow: 0 4px 6px rgba(0,0,0,0.07); height: 100%; border-left: 4px solid #f4a261;
}
.testimonial-text { font-style: italic; margin-bottom: 1rem; color: #555; line-height: 1.6; }
.testimonial-author { font-weight: 600; color: #2d6a4f; }


.btn-eco-primary {
    background-color: #2d6a4f; border-color: #2d6a4f; color: white;
    padding: 14px 36px; font-weight: 600; border-radius: 8px; transition: all 0.3s ease; font-size: 1.1rem;
}
.btn-eco-primary:hover { background-color: #1b4332; border-color: #1b4332; color: white; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(45, 106, 79, 0.3); }
.btn-eco-accent {
    background-color: #f4a261; border-color: #f4a261; color: white;
    padding: 14px 36px; font-weight: 600; border-radius: 8px; transition: all 0.3s ease; font-size: 1.1rem;
}
.btn-eco-accent:hover { background-color: #bc6c25; border-color: #bc6c25; color: white; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(244, 162, 97, 0.3); }


.btn-glass {
    background: rgba(255, 255, 255, 0.15); border: 2px solid rgba(255, 255, 255, 0.4);
    color: white; padding: 14px 36px; font-weight: 600; border-radius: 8px;
    transition: all 0.3s ease; font-size: 1.1rem; backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px); text-decoration: none; display: inline-block;
}
.btn-glass:hover {
    background: rgba(255, 255, 255, 0.25); border-color: rgba(255, 255, 255, 0.6);
    color: white; transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2); text-decoration: none;
}


.section-title { font-size: 2.5rem; font-weight: 700; margin-bottom: 1rem; color: #2d6a4f; }
.section-subtitle { font-size: 1.2rem; color: #666; margin-bottom: 3rem; }

.badge-custom { padding: 6px 12px; border-radius: 20px; color: white; font-weight: 500; }
.bg-success-custom { background-color: #52b788 !important; }
.bg-info-custom { background-color: #95d5b2 !important; }
.bg-warning-custom { background-color: #bc6c25 !important; }


@media (max-width: 768px) {
    .hero-content h1 { font-size: 2.5rem; }
    .hero-content p { font-size: 1.1rem; }
    .section-title { font-size: 2rem; }
    .stat-number { font-size: 2.5rem; }
    .hero-content .btn { width: 100%; margin-bottom: 10px; }
}
</style>

<section class="hero-section">
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <div class="row">
            <div class="col-lg-8">
                <h1 class="text-white">Откройте мир эко-троп<br>на электровелосипеде</h1>
                <p class="text-white">Арендуйте современный электровелосипед и наслаждайтесь прогулками по живописным маршрутам без усилий и забот об экологии</p>
                <div class="d-flex flex-column flex-md-row justify-content-start" style="gap: 1rem;">
                    <?= Html::a('Выбрать велосипед', ['/bike/index'], [
                        'class' => 'btn btn-eco-accent pulse-button w-100 w-md-auto',
                    ]) ?>
                    <?= Html::a('Смотреть маршруты', ['/site/routes'], [
                        'class' => 'btn btn-glass w-100 w-md-auto',
                    ]) ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="stats-section">
    <div class="container">
        <div class="row">
            <div class="col-md-3 col-6"><div class="stat-item"><div class="stat-number">500+</div><div class="stat-label">Довольных клиентов</div></div></div>
            <div class="col-md-3 col-6"><div class="stat-item"><div class="stat-number">50+</div><div class="stat-label">Электровелосипедов</div></div></div>
            <div class="col-md-3 col-6"><div class="stat-item"><div class="stat-number">25</div><div class="stat-label">Эко-маршрутов</div></div></div>
            <div class="col-md-3 col-6"><div class="stat-item"><div class="stat-number">0</div><div class="stat-label">Выбросов CO2</div></div></div>
        </div>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Почему выбирают нас</h2>
            <p class="section-subtitle">Мы создаём идеальный опыт для любителей природы</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="feature-number">01</div>
                    <h4 class="h4 mb-3" style="color: #2d6a4f;">Экологичность</h4>
                    <p class="text-muted mb-0">Нулевые выбросы CO2. Забота о природе в каждой поездке.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="feature-number">02</div>
                    <h4 class="h4 mb-3" style="color: #2d6a4f;">Мощь и комфорт</h4>
                    <p class="text-muted mb-0">Современные электромоторы помогут преодолеть любые расстояния без усталости.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="feature-number">03</div>
                    <h4 class="h4 mb-3" style="color: #2d6a4f;">Уникальные маршруты</h4>
                    <p class="text-muted mb-0">Проложенные эко-тропы через леса, парки и живописные местности.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Популярные маршруты</h2>
            <p class="section-subtitle">Выберите свой идеальный путь через природу</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card route-card h-100 border-0">
                    <?= Html::img(Yii::$app->request->baseUrl . '/images/route-forest.jpg', ['class' => 'card-img-top', 'alt' => 'Лесной маршрут']) ?>
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="card-title mb-0 fw-bold" style="color: #2d6a4f;">Лесная тропа</h5>
                            <span class="badge badge-custom bg-success-custom">Средний</span>
                        </div>
                        <p class="text-muted mb-2">15 км &nbsp;•&nbsp; 2 часа</p>
                        <p class="small text-muted mb-0">Прогулка через вековой сосновый бор с остановками у живописных озёр.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card route-card h-100 border-0">
                    <?= Html::img(Yii::$app->request->baseUrl . '/images/route-park.jpg', ['class' => 'card-img-top', 'alt' => 'Парковый маршрут']) ?>
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="card-title mb-0 fw-bold" style="color: #2d6a4f;">Парковый круг</h5>
                            <span class="badge badge-custom bg-info-custom">Лёгкий</span>
                        </div>
                        <p class="text-muted mb-2">8 км &nbsp;•&nbsp; 1 час</p>
                        <p class="small text-muted mb-0">Идеально для семейных прогулок по городскому парку с детьми.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card route-card h-100 border-0">
                    <?= Html::img(Yii::$app->request->baseUrl . '/images/route-mountain.jpg', ['class' => 'card-img-top', 'alt' => 'Горный маршрут']) ?>
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="card-title mb-0 fw-bold" style="color: #2d6a4f;">Горный серпантин</h5>
                            <span class="badge badge-custom bg-warning-custom">Сложный</span>
                        </div>
                        <p class="text-muted mb-2">25 км &nbsp;•&nbsp; 3 часа</p>
                        <p class="small text-muted mb-0">Для опытных райдеров: подъёмы, спуски и панорамные виды гор.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center mt-5">
            <?= Html::a('Смотреть все маршруты', ['/site/routes'], ['class' => 'btn btn-eco-primary']) ?>
        </div>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Что говорят наши клиенты</h2>
            <p class="section-subtitle">Реальные впечатления от прогулок</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="testimonial-card">
                    <div class="mb-3 fs-5" style="color: #f4a261;">★★★★★</div>
                    <p class="testimonial-text">"Невероятный опыт! Электровелосипед позволил нам проехать гораздо дальше, чем на обычном."</p>
                    <p class="testimonial-author mb-0">— Анна М.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="testimonial-card">
                    <div class="mb-3 fs-5" style="color: #f4a261;">★★★★★</div>
                    <p class="testimonial-text">"Отличный сервис, вежливый персонал. Велосипеды в идеальном состоянии."</p>
                    <p class="testimonial-author mb-0">— Дмитрий К.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="testimonial-card">
                    <div class="mb-3 fs-5" style="color: #f4a261;">★★★★★</div>
                    <p class="testimonial-text">"Идеальный способ провести выходные с семьёй. Дети в восторге!"</p>
                    <p class="testimonial-author mb-0">— Елена С.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5" style="background: linear-gradient(135deg, #2d6a4f 0%, #1b4332 100%); color: white;">
    <div class="container text-center">
        <h2 class="mb-4 fw-bold" style="font-size: 2.5rem;">Готовы к приключению?</h2>
        <p class="lead mb-4" style="font-size: 1.3rem;">Зарегистрируйтесь прямо сейчас и получите скидку 20% на первую аренду!</p>
        <div class="d-flex flex-column flex-md-row justify-content-center align-items-center" style="gap: 1rem;">
            <?= Html::a('Начать путешествие', ['/site/signup'], ['class' => 'btn btn-eco-accent w-100 w-md-auto']) ?>
            <?= Html::a('Узнать больше', ['/site/contact'], ['class' => 'btn btn-glass w-100 w-md-auto']) ?>
        </div>
    </div>
</section>