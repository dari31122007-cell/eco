<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use app\widgets\Alert;
use yii\bootstrap4\Breadcrumbs;
use yii\bootstrap4\Html;
use yii\bootstrap4\Nav;
use yii\bootstrap4\NavBar;

AppAsset::register($this);

$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no']);
$this->registerMetaTag(['name' => 'description', 'content' => $this->params['meta_description'] ?? 'Аренда электровелосипедов для эко-прогулок']);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
    
    <style>
        /* ============================================
           NAVBAR
           ============================================ */
        .navbar-brand-logo { 
            height: 36px; 
            width: auto; 
            margin-right: 8px; 
            vertical-align: middle; 
        }
        
        .bg-eco-primary { background-color: #2d6a4f !important; }
        .bg-eco-dark { background-color: #1b4332 !important; }
        
        .navbar-dark .navbar-nav .nav-link {
            color: rgba(255, 255, 255, 0.9);
            font-weight: 500;
            transition: color 0.3s ease;
        }
        
        .navbar-dark .navbar-nav .nav-link:hover {
            color: #f4a261;
        }
        
        /* ============================================
           МЕНЮ ПОЛЬЗОВАТЕЛЯ (Bootstrap Dropdown)
           ============================================ */
        .user-avatar-small {
            width: 32px; 
            height: 32px; 
            background: #f4a261;
            border-radius: 50%; 
            display: inline-flex; 
            align-items: center; 
            justify-content: center;
            font-size: 0.85rem; 
            font-weight: 700; 
            color: white;
            margin-right: 8px;
            vertical-align: middle;
        }
        
        .user-dropdown-menu {
            border-radius: 16px;
            border: none;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            overflow: hidden;
            padding: 0;
        }
        
        .dropdown-header-custom {
            padding: 16px 20px;
            background: linear-gradient(135deg, #2d6a4f 0%, #1b4332 100%);
            color: white;
        }
        
        .dropdown-header-email { 
            font-weight: 600; 
            font-size: 0.95rem; 
            word-break: break-all; 
        }
        
        .dropdown-header-role { 
            font-size: 0.8rem; 
            opacity: 0.8; 
            margin-top: 2px; 
        }
        
        .dropdown-item-link {
            display: block; 
            padding: 12px 20px; 
            color: #1b4332; 
            text-decoration: none; 
            transition: all 0.2s ease; 
            font-weight: 500;
        }
        
        .dropdown-item-link:hover { 
            background: #f0fdf4; 
            color: #2d6a4f; 
            text-decoration: none;
        }
        
        .dropdown-divider-custom { 
            height: 1px; 
            background: #e5e7eb; 
            margin: 4px 0; 
        }
        
        .dropdown-logout-btn {
            display: block; 
            padding: 12px 20px; 
            color: #dc2626; 
            background: none;
            border: none; 
            width: 100%; 
            text-align: left;
            font-weight: 500; 
            cursor: pointer; 
            transition: all 0.2s ease;
            font-size: 1rem;
        }
        
        .dropdown-logout-btn:hover { 
            background: #fef2f2; 
        }
        
        /* Кнопка пользователя в навбаре */
        .user-nav-btn {
            display: flex; 
            align-items: center; 
            gap: 8px;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 50px; 
            padding: 6px 16px 6px 8px;
            color: white; 
            text-decoration: none; 
            transition: all 0.3s ease;
        }
        
        .user-nav-btn:hover,
        .user-nav-btn:focus { 
            background: rgba(255, 255, 255, 0.25); 
            color: white;
            text-decoration: none;
        }
        
        .user-nav-btn .user-name-text {
            font-weight: 600; 
            font-size: 0.9rem;
            max-width: 120px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        
        /* ============================================
           МОБИЛЬНАЯ АДАПТАЦИЯ NAVBAR
           ============================================ */
        @media (max-width: 991px) {
            .navbar-collapse {
                background: #1b4332;
                padding: 1rem;
                border-radius: 12px;
                margin-top: 10px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            }
            
            .navbar-nav .nav-item {
                border-bottom: 1px solid rgba(255,255,255,0.1);
            }
            
            .navbar-nav .nav-item:last-child {
                border-bottom: none;
            }
            
            .navbar-nav .nav-link {
                padding: 12px 0 !important;
                font-size: 1.05rem;
            }
            
            /* Пользовательское меню на мобильных */
            .user-nav-btn {
                width: 100%;
                justify-content: center;
                padding: 10px 16px;
                margin-top: 10px;
            }
            
            .user-nav-btn .user-name-text {
                max-width: 200px;
            }
            
            .user-dropdown-menu {
                width: 100%;
                margin-top: 8px;
                box-shadow: none;
                border: 1px solid rgba(255,255,255,0.2);
            }
            
            .dropdown-header-custom {
                text-align: center;
            }
            
            .dropdown-item-link {
                padding: 14px 20px;
                font-size: 1rem;
            }
            
            .dropdown-logout-btn {
                padding: 14px 20px;
                font-size: 1rem;
            }
        }
        
        /* ============================================
           ОСНОВНОЙ КОНТЕНТ
           ============================================ */
        #main {
            margin-top: 76px;
        }
        
        @media (max-width: 991px) {
            #main {
                margin-top: 70px;
            }
        }
        
        /* ============================================
           ОБЩАЯ МОБИЛЬНАЯ АДАПТАЦИЯ
           ============================================ */
        @media (max-width: 768px) {
            .container {
                padding-left: 15px;
                padding-right: 15px;
            }
            
            /* Кнопки на всю ширину */
            .btn-mobile-full {
                width: 100%;
                margin-bottom: 10px;
            }
            
            /* Таблицы с прокруткой */
            .table-responsive {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
        }
    </style>
</head>
<body class="d-flex flex-column h-100 bg-light">
<?php $this->beginBody() ?>

<header id="header">
    <?php
    NavBar::begin([
        'brandLabel' => Html::img(Yii::$app->request->baseUrl . '/images/logo.png', 
            ['alt' => 'EcoRide', 'class' => 'navbar-brand-logo']) . ' EcoRide',
        'brandUrl' => Yii::$app->homeUrl,
        'options' => [
            'class' => 'navbar navbar-expand-lg navbar-dark bg-eco-primary fixed-top shadow-sm',
        ],
    ]);
    
    echo '<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">';
    echo '<span class="navbar-toggler-icon"></span>';
    echo '</button>';
    
    echo '<div class="collapse navbar-collapse" id="navbarMain">';
    echo '<ul class="navbar-nav ml-auto">';
    
    $menuItems = [
        ['label' => 'Главная', 'url' => ['/site/index']],
        ['label' => 'Каталог велосипедов', 'url' => ['/bike/index']],
        ['label' => 'Маршруты', 'url' => ['/site/routes']],
        ['label' => 'Как арендовать', 'url' => ['/site/about']],
        ['label' => 'Контакты', 'url' => ['/site/contact']],
    ];
    
    if (Yii::$app->user->isGuest) {
        $menuItems[] = ['label' => 'Регистрация', 'url' => ['/site/signup']];
        $menuItems[] = ['label' => 'Войти', 'url' => ['/site/login']];
    }
    
    foreach ($menuItems as $item) {
        $url = \yii\helpers\Url::to($item['url']);
        $isActive = Yii::$app->controller->route === ltrim($item['url'][0], '/');
        $activeClass = $isActive ? ' active' : '';
        
        echo '<li class="nav-item' . $activeClass . '">';
        echo '<a class="nav-link" href="' . $url . '">' . Html::encode($item['label']) . '</a>';
        echo '</li>';
    }
    
    // Меню пользователя (Bootstrap Dropdown — работает на клик!)
    if (!Yii::$app->user->isGuest) {
        $currentUser = Yii::$app->user->identity;
        $initial = mb_strtoupper(mb_substr($currentUser->name ?: $currentUser->email, 0, 1));
        $roleName = $currentUser->isAdmin() ? 'Администратор' : 'Пользователь';
        $displayName = $currentUser->name ?: $currentUser->email;
        
        echo '<li class="nav-item dropdown">';
        echo '<a class="nav-link user-nav-btn dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">';
        echo '<span class="user-avatar-small">' . Html::encode($initial) . '</span>';
        echo '<span class="user-name-text">' . Html::encode($displayName) . '</span>';
        echo '</a>';
        
        echo '<div class="dropdown-menu dropdown-menu-right user-dropdown-menu" aria-labelledby="userDropdown">';
        
        // Шапка дропдауна
        echo '<div class="dropdown-header-custom">';
        echo '<div class="dropdown-header-email">' . Html::encode($currentUser->email) . '</div>';
        echo '<div class="dropdown-header-role">' . $roleName . '</div>';
        echo '</div>';
        
        // Ссылки
        echo '<a class="dropdown-item-link" href="' . \yii\helpers\Url::to(['/profile/index']) . '">Мой профиль</a>';
        echo '<a class="dropdown-item-link" href="' . \yii\helpers\Url::to(['/rental/index']) . '">Мои заявки</a>';
        
        // Админ-панель только для админов
        if ($currentUser->isAdmin()) {
            echo '<a class="dropdown-item-link" href="' . \yii\helpers\Url::to(['/admin/index']) . '">Админ-панель</a>';
        }
        
        echo '<div class="dropdown-divider-custom"></div>';
        
        // Кнопка выхода
        echo Html::beginForm(['/site/logout'], 'post');
        echo '<button type="submit" class="dropdown-logout-btn">Выйти из аккаунта</button>';
        echo Html::endForm();
        
        echo '</div>'; // конец dropdown-menu
        echo '</li>';  // конец nav-item
    }
    
    echo '</ul>'; // конец navbar-nav
    echo '</div>'; // конец navbar-collapse
    
    NavBar::end();
    ?>
</header>

<main id="main" class="flex-shrink-0" role="main">
    <div class="container">
        <?php if (!empty($this->params['breadcrumbs'])): ?>
            <?= Breadcrumbs::widget(['links' => $this->params['breadcrumbs']]) ?>
        <?php endif ?>
        <?= Alert::widget() ?>
        <?= $content ?>
    </div>
</main>

<footer id="footer" class="mt-auto py-4 bg-eco-dark text-white">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-3 mb-md-0">
                <h5>EcoRide</h5>
                <p class="small mb-0">Аренда электровелосипедов для экологичных прогулок по живописным маршрутам.</p>
            </div>
            <div class="col-md-4 mb-3 mb-md-0">
                <h5>Контакты</h5>
                <p class="small mb-0">
                    Тел: +7 (999) 123-45-67<br>
                    Email: info@ecoride.ru<br>
                    Адрес: г. Москва, ул. Лесная, 15
                </p>
            </div>
            <div class="col-md-4">
                <h5>Мы в соцсетях</h5>
                <p class="small mb-0">
                    <a href="#" class="text-white mr-2">VK</a>
                    <a href="#" class="text-white mr-2">Telegram</a>
                    <a href="#" class="text-white">Instagram</a>
                </p>
            </div>
        </div>
        <hr class="my-3" style="background: rgba(255,255,255,0.2);">
        <div class="text-center small">
            © <?= date('Y') ?> EcoRide. Все права защищены.
        </div>
    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>