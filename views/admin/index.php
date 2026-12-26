<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var array $stats */
/** @var app\models\Rental[] $recentRentals */

$this->title = 'Административная панель';
?>

<style>
    .admin-hero {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%);
        border-radius: 24px;
        padding: 3rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }
    .admin-hero::before {
        content: '';
        position: absolute;
        top: -50%; right: -10%;
        width: 400px; height: 400px;
        background: radial-gradient(circle, rgba(244,162,97,0.15) 0%, transparent 70%);
        border-radius: 50%;
    }
    .admin-hero-content { position: relative; z-index: 1; }
    .admin-badge {
        display: inline-flex; align-items: center; gap: 8px;
        background: rgba(239, 68, 68, 0.2);
        border: 1px solid rgba(239, 68, 68, 0.4);
        color: #fca5a5;
        padding: 6px 14px; border-radius: 20px;
        font-size: 0.75rem; font-weight: 700;
        text-transform: uppercase; letter-spacing: 1.5px;
        margin-bottom: 1rem;
    }
    .admin-hero h1 { font-size: 2.5rem; font-weight: 800; margin-bottom: 0.5rem; }
    .admin-hero p { opacity: 0.7; font-size: 1.1rem; margin: 0; }

    .stat-card {
        background: white; border-radius: 20px; padding: 1.8rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.04);
        border: 1px solid #f1f5f9;
        transition: all 0.3s ease; height: 100%;
        position: relative; overflow: hidden;
    }
    .stat-card:hover { transform: translateY(-4px); box-shadow: 0 12px 30px rgba(0,0,0,0.08); }
    .stat-card::before {
        content: ''; position: absolute; top: 0; left: 0; right: 0;
        height: 4px; background: var(--accent-color, #3b82f6);
    }
    .stat-icon {
        width: 48px; height: 48px; border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        margin-bottom: 1rem; background: var(--icon-bg, #eff6ff);
    }
    .stat-icon svg {
        width: 24px; height: 24px;
        stroke: var(--accent-color, #3b82f6);
        fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
    }
    .stat-value { font-size: 2.2rem; font-weight: 800; color: #0f172a; line-height: 1; margin-bottom: 0.4rem; }
    .stat-label { color: #64748b; font-size: 0.9rem; font-weight: 500; }

    .section-title {
        font-size: 1.5rem; font-weight: 700; color: #0f172a;
        margin-bottom: 1.5rem; display: flex; align-items: center; gap: 12px;
    }
    .section-title::before {
        content: ''; width: 4px; height: 24px;
        background: #2d6a4f; border-radius: 2px;
    }

    .manage-card {
        background: white; border-radius: 16px; padding: 1.5rem;
        border: 1px solid #f1f5f9; transition: all 0.3s ease;
        height: 100%; display: flex; align-items: center; gap: 1rem;
        text-decoration: none; color: inherit;
    }
    .manage-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.06);
        border-color: #2d6a4f; color: inherit;
    }
    .manage-icon {
        width: 52px; height: 52px; border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .manage-icon svg {
        width: 26px; height: 26px; stroke: #2d6a4f;
        fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
    }
    .manage-info h5 { font-weight: 700; color: #0f172a; margin-bottom: 0.2rem; font-size: 1.05rem; }
    .manage-info p { color: #64748b; font-size: 0.85rem; margin: 0; }
    .manage-arrow { margin-left: auto; opacity: 0.3; transition: all 0.3s ease; }
    .manage-card:hover .manage-arrow { opacity: 1; transform: translateX(4px); }
    .manage-arrow svg { width: 20px; height: 20px; stroke: #64748b; fill: none; stroke-width: 2; }

    .recent-card {
        background: white; border-radius: 20px; padding: 2rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.04); border: 1px solid #f1f5f9;
    }
    .recent-table { width: 100%; border-collapse: collapse; }
    .recent-table th {
        text-align: left; padding: 1rem; color: #64748b;
        font-weight: 600; font-size: 0.85rem; text-transform: uppercase;
        letter-spacing: 0.5px; border-bottom: 2px solid #f1f5f9;
    }
    .recent-table td { padding: 1rem; border-bottom: 1px solid #f8fafc; color: #334155; font-size: 0.95rem; }
    .recent-table tr:last-child td { border-bottom: none; }
    .status-badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; }
    .status-active { background: #fef3c7; color: #92400e; }
    .status-done { background: #dcfce7; color: #166534; }
    .status-new { background: #dbeafe; color: #1e40af; }
    .empty-state { text-align: center; padding: 3rem; color: #94a3b8; }

    @media (max-width: 768px) {
        .admin-hero { padding: 2rem 1.5rem; }
        .admin-hero h1 { font-size: 1.8rem; }
        .stat-value { font-size: 1.8rem; }
    }
</style>

<div class="container py-4">
    <div class="admin-hero">
        <div class="admin-hero-content">
            <div class="admin-badge">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
                Administrator Access
            </div>
            <h1>Панель управления EcoRide</h1>
            <p>Добро пожаловать, <?= Html::encode(Yii::$app->user->identity->email) ?>. Вот что происходит в системе.</p>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-3 col-6">
            <div class="stat-card" style="--accent-color: #3b82f6; --icon-bg: #eff6ff;">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <div class="stat-value"><?= $stats['users'] ?? 0 ?></div>
                <div class="stat-label">Пользователей</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card" style="--accent-color: #2d6a4f; --icon-bg: #f0fdf4;">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24"><circle cx="5.5" cy="17.5" r="3.5"/><circle cx="18.5" cy="17.5" r="3.5"/><path d="M15 6a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm-3 11.5V14l-3-3 4-3 2 3h2"/></svg>
                </div>
                <div class="stat-value"><?= $stats['bikes'] ?? 0 ?></div>
                <div class="stat-label">Велосипедов</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card" style="--accent-color: #f4a261; --icon-bg: #fff7ed;">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                </div>
                <div class="stat-value"><?= $stats['rentals'] ?? 0 ?></div>
                <div class="stat-label">Всего заявок</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card" style="--accent-color: #ef4444; --icon-bg: #fef2f2;">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                </div>
                <div class="stat-value"><?= $stats['activeRentals'] ?? 0 ?></div>
                <div class="stat-label">Активных аренд</div>
            </div>
        </div>
    </div>

    <h2 class="section-title">Управление системой</h2>
    <div class="row g-3 mb-5">
        <div class="col-md-6 col-lg-4">
            <a href="<?= Url::to(['/rental/index']) ?>" class="manage-card">
                <div class="manage-icon" style="background: #eff6ff;">
                    <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                </div>
                <div class="manage-info">
                    <h5>Заявки на аренду</h5>
                    <p>Просмотр и управление заявками</p>
                </div>
                <div class="manage-arrow"><svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg></div>
            </a>
        </div>
        <div class="col-md-6 col-lg-4">
            <a href="<?= Url::to(['/bike/index']) ?>" class="manage-card">
                <div class="manage-icon" style="background: #f0fdf4;">
                    <svg viewBox="0 0 24 24"><circle cx="5.5" cy="17.5" r="3.5"/><circle cx="18.5" cy="17.5" r="3.5"/><path d="M15 6a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm-3 11.5V14l-3-3 4-3 2 3h2"/></svg>
                </div>
                <div class="manage-info">
                    <h5>Электровелосипеды</h5>
                    <p>Каталог и статусы техники</p>
                </div>
                <div class="manage-arrow"><svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg></div>
            </a>
        </div>
        <div class="col-md-6 col-lg-4">
            <a href="<?= Url::to(['/user/index']) ?>" class="manage-card">
                <div class="manage-icon" style="background: #fef2f2;">
                    <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <div class="manage-info">
                    <h5>Пользователи</h5>
                    <p>Управление аккаунтами</p>
                </div>
                <div class="manage-arrow"><svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg></div>
            </a>
        </div>
        
        <div class="col-md-6 col-lg-4">
            <a href="<?= Url::to(['/bike-status/index']) ?>" class="manage-card">
                <div class="manage-icon" style="background: #fff7ed;">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </div>
                <div class="manage-info">
                    <h5>Статусы велосипедов</h5>
                    <p>Настройка состояний</p>
                </div>
                <div class="manage-arrow"><svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg></div>
            </a>
        </div>
        <div class="col-md-6 col-lg-4">
            <a href="<?= Url::to(['/rental-status/index']) ?>" class="manage-card">
                <div class="manage-icon" style="background: #f0f9ff;">
                    <svg viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                </div>
                <div class="manage-info">
                    <h5>Статусы аренды</h5>
                    <p>Жизненный цикл заявок</p>
                </div>
                <div class="manage-arrow"><svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg></div>
            </a>
        </div>
        <div class="col-md-6 col-lg-4">
            <a href="<?= Url::to(['/role/index']) ?>" class="manage-card">
                <div class="manage-icon" style="background: #fef2f2;">
                    <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </div>
                <div class="manage-info">
                    <h5>Роли</h5>
                    <p>Управление правами доступа</p>
                </div>
                <div class="manage-arrow"><svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg></div>
            </a>
        </div>
        <div class="col-md-6 col-lg-4">
            <a href="<?= Url::to(['/site/index']) ?>" class="manage-card">
                <div class="manage-icon" style="background: #f1f5f9;">
                    <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                </div>
                <div class="manage-info">
                    <h5>На главную</h5>
                    <p>Вернуться к сайту</p>
                </div>
                <div class="manage-arrow"><svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg></div>
            </a>
        </div>
    </div>
    <div class="col-md-6 col-lg-4">
    <a href="<?= Url::to(['/route/index']) ?>" class="manage-card">
        <div class="manage-icon" style="background: #ecfdf5;">
            <svg viewBox="0 0 24 24" stroke="#10b981" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 11l19-9-9 19-2-8-8-2z"/>
            </svg>
        </div>
        <div class="manage-info">
            <h5>Маршруты</h5>
            <p>Управление эко-тропами</p>
        </div>
        <div class="manage-arrow"><svg viewBox="0 0 24 24" stroke="#64748b" fill="none" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg></div>
    </a>
</div>
    <h2 class="section-title">Последние заявки</h2>
    <div class="recent-card">
        <?php if (empty($recentRentals)): ?>
            <div class="empty-state">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.5" style="margin-bottom: 1rem;">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                </svg>
                <p>Заявок пока нет</p>
            </div>
        <?php else: ?>
            <table class="recent-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Пользователь</th>
                        <th>Велосипед</th>
                        <th>Начало</th>
                        <th>Статус</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentRentals as $rental): ?>
                    <tr>
                        <td><strong>#<?= $rental->id ?></strong></td>
                        <td><?= Html::encode($rental->user->email ?? '—') ?></td>
                        <td><?= Html::encode($rental->bike->name ?? '—') ?></td>
                        <td><?= Yii::$app->formatter->asDatetime($rental->start_time, 'php:d.m.Y H:i') ?></td>
                        <td>
                            <?php
                            $statusClass = 'status-new';
                            if ($rental->status_id == 2) $statusClass = 'status-active';
                            if ($rental->status_id == 3) $statusClass = 'status-done';
                            ?>
                            <span class="status-badge <?= $statusClass ?>">
                                <?= Html::encode($rental->status->status ?? 'Неизвестно') ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>