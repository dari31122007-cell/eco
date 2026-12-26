<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var app\models\BikeSearch $searchModel */

$this->title = 'Каталог электровелосипедов';
$this->params['breadcrumbs'][] = $this->title;
?>

<style>
    .bike-card {
        border: none;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        height: 100%;
        background: #fff;
        display: flex;
        flex-direction: column;
    }
    
    .bike-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 25px rgba(45, 106, 79, 0.15);
    }
    
    .bike-img-wrapper {
        height: 240px;
        overflow: hidden;
        position: relative;
        background: #f0f2f5;
    }
    
    .bike-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    
    .bike-card:hover .bike-img-wrapper img {
        transform: scale(1.05);
    }
    
    .bike-status-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 700;
        color: white;
        z-index: 2;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }
    
    .status-available { background-color: #2d6a4f; }
    .status-rented { background-color: #bc6c25; }
    .status-maintenance { background-color: #6c757d; }
    
    .bike-card-body {
        padding: 1.5rem;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    
    .bike-type-label {
        display: inline-block;
        background: #e9f5ec;
        color: #2d6a4f;
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 700;
        margin-bottom: 0.8rem;
        text-transform: uppercase;
    }
    
    .bike-name {
        font-size: 1.3rem;
        font-weight: 700;
        color: #1b4332;
        margin-bottom: 0.5rem;
        line-height: 1.3;
    }
    
    .bike-desc {
        color: #666;
        font-size: 0.95rem;
        line-height: 1.5;
        margin-bottom: 1.5rem;
        flex-grow: 1;
    }
    
    .bike-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 1rem;
        border-top: 1px solid #eee;
        margin-top: auto;
    }
    
    .btn-rent {
        background-color: #f4a261;
        color: white;
        border: none;
        padding: 10px 24px;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-block;
    }
    
    .btn-rent:hover {
        background-color: #bc6c25;
        color: white;
        text-decoration: none;
        transform: translateY(-2px);
    }
    
    .page-header {
        text-align: center;
        margin-bottom: 3rem;
        padding: 2rem 0;
        position: relative;
    }
    
    .page-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: #2d6a4f;
        margin-bottom: 1rem;
    }
    
    .page-subtitle {
        font-size: 1.2rem;
        color: #666;
        max-width: 600px;
        margin: 0 auto;
    }
    
    /* Стили для кнопки добавления */
    .btn-add-bike {
        position: absolute;
        right: 0;
        top: 50%;
        transform: translateY(-50%);
        background-color: #2d6a4f;
        color: white;
        padding: 10px 24px;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-add-bike:hover {
        background-color: #1b4332;
        color: white;
        text-decoration: none;
        transform: translateY(-50%) scale(1.05);
    }
    
    @media (max-width: 768px) {
        .btn-add-bike {
            position: static;
            transform: none;
            margin-top: 1rem;
        }
        
        .btn-add-bike:hover {
            transform: scale(1.05);
        }
    }
</style>

<div class="container bike-catalog">
    <div class="page-header">
        <h1 class="page-title">Наши электровелосипеды</h1>
        <p class="page-subtitle">Выберите идеальный транспорт для вашей эко-прогулки. Все велосипеды проходят ежедневное техническое обслуживание.</p>
        
        <?php if (!Yii::$app->user->isGuest): ?>
            <?= Html::a('➕ Предложить свой байк', ['/bike/create'], [
                'class' => 'btn-add-bike',
            ]) ?>
        <?php endif; ?>
    </div>

    <div class="row">
        <?php foreach ($dataProvider->models as $model): ?>
            <div class="col-md-4 mb-4">
                <div class="bike-card">
                    <!-- Изображение -->
                    <div class="bike-img-wrapper">
                        <?php 
                            // Формируем путь к картинке. 
                            // Если поле image пустое или файл не найден — ставим заглушку.
                            $imgPath = Yii::getAlias('@webroot') . $model->image;
                            $imgSrc = (!empty($model->image) && file_exists($imgPath)) 
                                ? Yii::$app->request->baseUrl . $model->image 
                                : Yii::$app->request->baseUrl . '/images/bike-placeholder.webp';
                        ?>
                        <?= Html::img($imgSrc, ['alt' => $model->name]) ?>
                        
                        <!-- Бейдж статуса -->
                        <?php if ($model->status): ?>
                            <span class="bike-status-badge 
                                <?= $model->status->id == 1 ? 'status-available' : '' ?>
                                <?= $model->status->id == 2 ? 'status-rented' : '' ?>
                                <?= $model->status->id == 3 ? 'status-maintenance' : '' ?>">
                                <?= Html::encode($model->status->status) ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <!-- Контент карточки -->
                    <div class="bike-card-body">
                        <?php if ($model->type): ?>
                            <span class="bike-type-label"><?= Html::encode($model->type->type) ?></span>
                        <?php endif; ?>
                        
                        <h3 class="bike-name"><?= Html::encode($model->name) ?></h3>
                        
                        <p class="bike-desc">
                            Современный электровелосипед для комфортных прогулок. 
                            Мощный мотор, долгий заряд батареи и экологичность в каждой поездке.
                        </p>
                        
                        <div class="bike-footer">
                            <span style="color: #2d6a4f; font-weight: 700; font-size: 1.1rem;">
                                от 500 ₽/час
                            </span>
                            <?= Html::a('Арендовать', ['/rental/create', 'bike_id' => $model->id], [
                                'class' => 'btn-rent'
                            ]) ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    
    <?php if (empty($dataProvider->models)): ?>
        <div class="text-center py-5">
            <h3>Пока нет доступных велосипедов</h3>
            <p class="text-muted">Загляните позже или свяжитесь с нами для уточнения наличия.</p>
            
            <?php if (!Yii::$app->user->isGuest): ?>
                <div class="mt-3">
                    <?= Html::a('Добавить первый велосипед', ['/bike/create'], [
                        'class' => 'btn btn-eco-primary',
                    ]) ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>