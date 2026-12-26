<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var app\models\User $user */
/** @var array $stats */

$this->title = 'Панель администратора';
?>

<style>
    .admin-header {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 24px;
        padding: 3rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }
    .admin-header::before {
        content: '';
        position: absolute;
        top: -50%; right: -10%;
        width: 400px; height: 400px;
        background: radial-gradient(circle, rgba(244,162,97,0.15) 0%, transparent 70%);
        border-radius: 50%;
    }
    .admin-badge {
        display: inline-block;
        background: #ef4444;
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 1rem;
    }
    .admin-stat-card {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        text-align: center;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        height: 100%;
        border-left: 4px solid #3b82f6;
    }
    .admin-stat-card:hover { transform: translateY(-5px); }
    .admin-stat-value { font-size: 2.5rem; font-weight: 800; color: #1e293b; line-height: 1; }
    .admin-stat-label { color: #64748b; font-size: 0.9rem; margin-top: 0.5rem; }
    
    .action-card {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        border: 1px solid #f1f5f9;
        transition: all 0.3s ease;
        height: 100%;
        display: flex;
        align-items: center;
        gap: 1rem;
        text-decoration: none;
        color: inherit;
        cursor: pointer;
    }
    .action-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.06);
        border-color: #2d6a4f;
    }
    .action-icon {
        width: 50px; height: 50px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .action-icon svg {
        width: 24px; height: 24px;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
        fill: none;
    }
</style>

<div class="container py-5">
    <!-- Шапка -->
    <div class="admin-header">
        <span class="admin-badge">Administrator</span>
        <h2 style="font-weight: 700; margin-bottom: 0.5rem; position: relative; z-index: 1;">Управление системой EcoRide</h2>
        <p style="opacity: 0.8; margin: 0; position: relative; z-index: 1;">Вы вошли как <?= Html::encode($user->name ?: $user->email) ?></p>
    </div>

    <!-- Статистика -->
    <div class="row g-4 mb-5">
        <?php foreach ($stats as $label => $value): ?>
        <div class="col-md-4">
            <div class="admin-stat-card">
                <div class="admin-stat-value"><?= $value ?></div>
                <div class="admin-stat-label"><?= $label ?></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Быстрые действия -->
    <div class="row g-4">
        <div class="col-md-6">
            <a href="<?= Url::to(['/bike/index']) ?>" class="action-card">
                <div class="action-icon" style="background: #f0fdf4;">
                    <svg viewBox="0 0 24 24" stroke="#2d6a4f">
                        <circle cx="5.5" cy="17.5" r="3.5"/>
                        <circle cx="18.5" cy="17.5" r="3.5"/>
                        <path d="M15 6a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm-3 11.5V14l-3-3 4-3 2 3h2"/>
                    </svg>
                </div>
                <div>
                    <div style="font-weight: 700; color: #1e293b;">Велосипеды</div>
                    <div style="font-size: 0.9rem; color: #64748b;">Управление каталогом</div>
                </div>
            </a>
        </div>
        <div class="col-md-6">
            <a href="<?= Url::to(['/rental/index']) ?>" class="action-card">
                <div class="action-icon" style="background: #eff6ff;">
                    <svg viewBox="0 0 24 24" stroke="#3b82f6">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                        <line x1="16" y1="13" x2="8" y2="13"/>
                        <line x1="16" y1="17" x2="8" y2="17"/>
                    </svg>
                </div>
                <div>
                    <div style="font-weight: 700; color: #1e293b;">Заявки</div>
                    <div style="font-size: 0.9rem; color: #64748b;">Все аренды</div>
                </div>
            </a>
        </div>
        <div class="col-md-6">
            <a href="<?= Url::to(['/user/index']) ?>" class="action-card">
                <div class="action-icon" style="background: #fef2f2;">
                    <svg viewBox="0 0 24 24" stroke="#ef4444">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </div>
                <div>
                    <div style="font-weight: 700; color: #1e293b;">Пользователи</div>
                    <div style="font-size: 0.9rem; color: #64748b;">Список клиентов</div>
                </div>
            </a>
        </div>
        <div class="col-md-6">
            <a href="<?= Url::to(['/admin/index']) ?>" class="action-card">
                <div class="action-icon" style="background: #faf5ff;">
                    <svg viewBox="0 0 24 24" stroke="#8b5cf6">
                        <circle cx="12" cy="12" r="3"/>
                        <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                    </svg>
                </div>
                <div>
                    <div style="font-weight: 700; color: #1e293b;">Админ-панель</div>
                    <div style="font-size: 0.9rem; color: #64748b;">Полное управление</div>
                </div>
            </a>
        </div>
    </div>
</div>