<?php
use yii\helpers\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\bootstrap5\Breadcrumbs;

/** @var \yii\web\View $this */
/** @var string $content */

$user = Yii::$app->user->identity;
?>
<?php $this->beginPage() ?>
    <!DOCTYPE html>
    <html lang="<?= Yii::$app->language ?>">
    <head>
        <meta charset="<?= Yii::$app->charset ?>">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="description" content="ЗОЖ платформа с геймификацией - здоровые привычки, достижения и прокачка уровня">
        <meta name="keywords" content="ЗОЖ, здоровье, привычки, геймификация, достижения, фитнес">
        <link rel="icon" type="image/png" href="/favicon.png">
        <?php $this->registerCsrfMetaTags() ?>
        <title><?= Html::encode($this->title) ?> | ЗОЖ Платформа</title>
        <?php $this->head() ?>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: 'Inter', sans-serif;
                background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
                min-height: 100vh;
            }

            .top-bar {
                background: linear-gradient(135deg, #1b5e20 0%, #2e7d32 100%);
                color: white;
                padding: 8px 0;
                font-size: 13px;
            }

            .top-bar a {
                color: rgba(255,255,255,0.8);
                text-decoration: none;
                transition: all 0.3s ease;
            }

            .top-bar a:hover {
                color: white;
            }

            .main-navbar {
                background: white;
                box-shadow: 0 4px 20px rgba(0,0,0,0.08);
                padding: 12px 0;
            }

            .navbar-brand {
                font-size: 28px;
                font-weight: 700;
                background: linear-gradient(135deg, #2e7d32 0%, #66bb6a 100%);
                -webkit-background-clip: text;
                background-clip: text;
                color: transparent;
                letter-spacing: -0.5px;
            }

            .navbar-brand i {
                background: none;
                -webkit-background-clip: unset;
                background-clip: unset;
                color: #2e7d32;
                font-size: 28px;
                margin-right: 8px;
            }

            .nav-link {
                font-weight: 500;
                color: #37474f !important;
                transition: all 0.3s ease;
                border-radius: 12px;
                padding: 8px 16px !important;
                margin: 0 2px;
            }

            .nav-link:hover {
                background: #e8f5e9;
                color: #2e7d32 !important;
            }

            .nav-link.active {
                background: linear-gradient(135deg, #2e7d32 0%, #43a047 100%);
                color: white !important;
            }

            .user-menu {
                display: flex;
                align-items: center;
                gap: 15px;
                background: #f5f5f5;
                padding: 5px 15px 5px 10px;
                border-radius: 50px;
                transition: all 0.3s ease;
            }

            .user-menu:hover {
                background: #e8f5e9;
            }

            .user-avatar-mini {
                width: 38px;
                height: 38px;
                border-radius: 50%;
                object-fit: cover;
                border: 2px solid #2e7d32;
            }

            .user-info-mini {
                text-align: right;
            }

            .user-name-mini {
                font-weight: 600;
                font-size: 14px;
                color: #2c3e2f;
                line-height: 1.2;
            }

            .user-level-mini {
                font-size: 11px;
                color: #2e7d32;
                font-weight: 500;
            }

            .level-badge-mini {
                background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
                padding: 3px 8px;
                border-radius: 20px;
                font-size: 11px;
                font-weight: bold;
                color: #856404;
            }

            .navbar-toggler {
                border: none;
                padding: 10px;
            }

            .navbar-toggler:focus {
                box-shadow: none;
            }

            .footer {
                background: #1a2e1f;
                color: rgba(255,255,255,0.7);
                padding: 50px 0 25px;
                margin-top: 50px;
            }

            .footer h5 {
                color: white;
                font-weight: 600;
                margin-bottom: 20px;
            }

            .footer a {
                color: rgba(255,255,255,0.6);
                text-decoration: none;
                transition: all 0.3s ease;
            }

            .footer a:hover {
                color: #66bb6a;
            }

            .footer-bottom {
                text-align: center;
                padding-top: 30px;
                margin-top: 30px;
                border-top: 1px solid rgba(255,255,255,0.1);
                font-size: 13px;
            }

            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(20px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .main-content {
                animation: fadeInUp 0.5s ease-out;
                min-height: calc(100vh - 200px);
            }
        </style>
    </head>
    <body>
    <?php $this->beginBody() ?>

    <div class="top-bar">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                <span>
                    <i class="fas fa-heartbeat me-2"></i>
                    Здоровье начинается с маленьких шагов
                </span>
                </div>
                <div class="col-md-6 text-end">
                    <?php if (!Yii::$app->user->isGuest): ?>
                        <span class="me-3">
                        <i class="fas fa-fire me-1" style="color: #ff9800;"></i>
                        Стрейк: <?= $user->streak_days ?? 0 ?> дней
                    </span>
                        <span>
                        <i class="fas fa-star me-1" style="color: #ffd700;"></i>
                        Уровень: <?= $user->level ?? 1 ?>
                    </span>
                    <?php else: ?>
                        <span>
                        <i class="fas fa-leaf me-1"></i>
                        Присоединяйся к здоровому образу жизни!
                    </span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <nav class="main-navbar navbar navbar-expand-lg sticky-top">
        <div class="container">
            <?= Html::a('<i class="fas fa-leaf"></i> HealthyLife', ['site/index'], ['class' => 'navbar-brand']) ?>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <?= Html::a('<i class="fas fa-home me-1"></i> Главная', ['site/index'], ['class' => 'nav-link ' . (Yii::$app->controller->id === 'site' && Yii::$app->controller->action->id === 'index' ? 'active' : '')]) ?>
                    </li>
                    <li class="nav-item">
                        <?= Html::a('<i class="fas fa-newspaper me-1"></i> Статьи', ['article/index'], ['class' => 'nav-link ' . (Yii::$app->controller->id === 'article' && Yii::$app->controller->action->id === 'index' ? 'active' : '')]) ?>
                    </li>
                    <li class="nav-item">
                        <?= Html::a('<i class="fas fa-chart-line me-1"></i> Рейтинг', ['leaderboard/index'], ['class' => 'nav-link']) ?>
                    </li>
                    <li class="nav-item">
                        <?= Html::a('<i class="fas fa-user me-1"></i> Профиль', ['profile/index'], ['class' => 'nav-link ' . (Yii::$app->controller->id === 'profile' ? 'active' : '')]) ?>
                    </li>
                    <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->is_admin == 1): ?>
                    <li class="nav-item">
                        <?= Html::a('<i class="fas fa-user me-1"></i> Админ панель', ['admin/index'], ['class' => 'nav-link ']) ?>
                    </li>
                    <?php endif?>

                </ul>

                <div class="d-flex">

                    <?php if (Yii::$app->user->isGuest): ?>
                        <?= Html::a('<i class="fas fa-sign-in-alt me-1"></i> Вход', ['site/login'], ['class' => 'btn btn-outline-success rounded-pill px-4 me-2']) ?>
                        <?= Html::a('<i class="fas fa-user-plus me-1"></i> Регистрация', ['site/register'], ['class' => 'btn btn-success rounded-pill px-4']) ?>
                    <?php else: ?>
                        <div class="user-menu">
                            <?= Html::a(
                                '<img src="' . $user->getAvatarUrl() . '" class="user-avatar-mini">',
                                ['profile/index'],
                                ['style' => 'padding: 0;']
                            ) ?>
                            <div class="user-info-mini">
                                <div class="user-name-mini"><?= Html::encode($user->username) ?></div>
                                <div>
                                <span class="level-badge-mini">
                                    <i class="fas fa-star"></i> <?= $user->getTitle() ?>
                                </span>
                                </div>
                            </div>
                            <?= Html::beginForm(['site/logout'], 'post', ['style' => 'display: inline;']) ?>
                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle" style="width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-sign-out-alt"></i>
                            </button>
                            <?= Html::endForm() ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <?php if (isset($this->params['breadcrumbs'])): ?>
        <div class="container mt-3">
            <?= Breadcrumbs::widget([
                'links' => $this->params['breadcrumbs'],
                'options' => ['class' => 'breadcrumb bg-transparent p-0 mb-0'],
                'homeLink' => [
                    'label' => '<i class="fas fa-home"></i> Главная',
                    'url' => Yii::$app->homeUrl,
                    'encode' => false,
                ],
            ]) ?>
        </div>
    <?php endif; ?>

    <main class="main-content">
        <?= $content ?>
    </main>

    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5><i class="fas fa-leaf me-2"></i>HealthyLife</h5>
                    <p>Платформа для здорового образа жизни с элементами геймификации. Развивай полезные привычки, получай достижения и прокачивай свой уровень!</p>
                    <div class="mt-3">
                        <a href="#" class="me-3"><i class="fab fa-vk"></i></a>
                    </div>
                </div>
                <div class="col-md-2 mb-4">
                    <h5>Разделы</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><?= Html::a('Главная', ['site/index']) ?></li>
                        <li class="mb-2"><?= Html::a('Статьи', ['article/index']) ?></li>
                        <li class="mb-2"><?= Html::a('Рейтинг', ['leaderboard/index']) ?></li>
                        <li class="mb-2"><?= Html::a('Профиль', ['profile/index']) ?></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h5>О проекте</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><?= Html::a('О нас', ['site/about']) ?></li>
                        <li class="mb-2"><?= Html::a('Контакты', ['site/contact']) ?></li>
                        <li class="mb-2"><?= Html::a('Правила', ['site/rules']) ?></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h5>Статистика</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-users me-2"></i> Пользователей: <strong><?= \app\models\User::find()->count() ?></strong></li>
                        <li class="mb-2"><i class="fas fa-check-circle me-2"></i> Привычек выполнено: <strong><?= \app\models\UserHabitLog::find()->count() ?></strong></li>
                        <li class="mb-2"><i class="fas fa-trophy me-2"></i> Достижений получено: <strong><?= \app\models\UserAchievement::find()->count() ?></strong></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p> HealthyLife.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(document).ready(function() {
            $('.nav-link').each(function() {
                if (window.location.href.indexOf($(this).attr('href')) !== -1 && $(this).attr('href') !== '/') {
                    $('.nav-link').removeClass('active');
                    $(this).addClass('active');
                }
            });

            $('a[href^="#"]').on('click', function(e) {
                e.preventDefault();
                var target = $(this.hash);
                if (target.length) {
                    $('html, body').animate({
                        scrollTop: target.offset().top - 70
                    }, 500);
                }
            });
        });
    </script>

    <?php $this->endBody() ?>
    </body>
    </html>
<?php $this->endPage() ?>