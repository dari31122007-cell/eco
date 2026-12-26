<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\User $user */
/** @var int $rentalsCount */
/** @var int $activeRentals */

$this->title = 'Мой профиль';
$this->params['breadcrumbs'][] = $this->title;
?>

<style>
    .profile-header {
        background: linear-gradient(135deg, #2d6a4f 0%, #1b4332 100%);
        border-radius: 24px;
        padding: 3rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }

    .profile-avatar {
        width: 80px;
        height: 80px;
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 1rem;
        backdrop-filter: blur(10px);
        border: 2px solid rgba(255,255,255,0.3);
    }

    .stat-card {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        text-align: center;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        height: 100%;
        border: 1px solid #f0f0f0;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(45, 106, 79, 0.1);
    }

    .stat-value {
        font-size: 2.5rem;
        font-weight: 800;
        color: #2d6a4f;
        line-height: 1;
        margin-bottom: 0.5rem;
    }

    .stat-label {
        color: #6b7280;
        font-size: 0.95rem;
        font-weight: 500;
    }

    .btn-edit-profile {
        background: #f4a261;
        color: white;
        border: none;
        padding: 12px 28px;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }

    .btn-edit-profile:hover {
        background: #e08e4d;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(244, 162, 97, 0.3);
    }

    .action-icon {
        width: 50px;
        height: 50px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .action-icon svg {
        width: 24px;
        height: 24px;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
        fill: none;
    }
</style>

<div class="container py-5">
    <!-- Шапка профиля -->
    <div class="profile-header">
        <div class="row align-items-center">
            <div class="col-md-8">
            <div class="profile-avatar"><?= mb_strtoupper(mb_substr($user->name ?: $user->email, 0, 1)) ?></div>
<h2 style="font-weight: 700; margin-bottom: 0.5rem;">
    <?= Html::encode($user->name ?: 'Пользователь') ?>
</h2>
<p style="opacity: 0.9; margin-bottom: 0;">
    <?= Html::encode($user->email) ?>
    &nbsp;•&nbsp; Телефон: <?= Html::encode($user->phone ?: 'Не указан') ?>
</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <?= Html::a('Редактировать профиль', ['edit'], ['class' => 'btn-edit-profile']) ?>
            </div>
        </div>
    </div>

    <!-- Статистика -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-value"><?= $rentalsCount ?></div>
                <div class="stat-label">Всего аренд</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-value" style="color: #f4a261;"><?= $activeRentals ?></div>
                <div class="stat-label">Активных сейчас</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-value" style="color: #52b788;">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="#52b788" stroke="none" style="vertical-align: middle;">
                        <path d="M17 8C8 10 5.9 16.17 3.82 21.34L5.71 22L6.66 19.7C7.14 19.87 7.64 20 8 20C19 20 22 3 22 3C21 5 14 5.25 9 6.25C4 7.25 2 11.5 2 13.5C2 15.5 3.75 17.25 3.75 17.25C7 8 17 8 17 8Z"/>
                    </svg>
                </div>
                <div class="stat-label">Эко-баллов</div>
            </div>
        </div>
    </div>

    <!-- Быстрые действия -->
    <div class="row g-4">
        <div class="col-md-6">
            <div class="stat-card text-start d-flex align-items-center gap-3" style="cursor: pointer;" onclick="window.location='<?= \yii\helpers\Url::to(['/bike/index']) ?>'">
                <div class="action-icon" style="background: #e9f5ec;">
                    <svg viewBox="0 0 24 24" stroke="#2d6a4f">
                        <circle cx="5.5" cy="17.5" r="3.5"/>
                        <circle cx="18.5" cy="17.5" r="3.5"/>
                        <path d="M15 6a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm-3 11.5V14l-3-3 4-3 2 3h2"/>
                    </svg>
                </div>
                <div>
                    <div style="font-weight: 700; color: #1b4332;">Каталог велосипедов</div>
                    <div style="font-size: 0.9rem; color: #6b7280;">Выбрать транспорт для прогулки</div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="stat-card text-start d-flex align-items-center gap-3" style="cursor: pointer;" onclick="window.location='<?= \yii\helpers\Url::to(['/rental/index']) ?>'">
                <div class="action-icon" style="background: #fef3e2;">
                    <svg viewBox="0 0 24 24" stroke="#bc6c25">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                        <line x1="16" y1="13" x2="8" y2="13"/>
                        <line x1="16" y1="17" x2="8" y2="17"/>
                        <polyline points="10 9 9 9 8 9"/>
                    </svg>
                </div>
                <div>
                    <div style="font-weight: 700; color: #1b4332;">Мои заявки</div>
                    <div style="font-size: 0.9rem; color: #6b7280;">История и текущие аренды</div>
                </div>
            </div>
        </div>
    </div>
</div>