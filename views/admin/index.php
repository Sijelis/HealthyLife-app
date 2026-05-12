<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Админ-панель';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="admin-index">
    <div class="admin-bg">
        <div class="admin-bg-shape shape-1"></div>
        <div class="admin-bg-shape shape-2"></div>
        <div class="admin-bg-shape shape-3"></div>
    </div>

    <div class="container py-4">
        <div class="welcome-section mb-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="welcome-text">
                        <div class="welcome-badge">
                            <i class="fas fa-shield-alt me-2"></i> Административная панель
                        </div>
                        <h1 class="welcome-title">
                            Добро пожаловать, <span class="highlight"><?= Html::encode(Yii::$app->user->identity->username) ?></span>
                        </h1>
                        <p class="welcome-desc">Управляйте платформой, отслеживайте статистику и развивайте сообщество здорового образа жизни</p>
                    </div>
                </div>
                <div class="col-md-4 text-end">
                    <div class="admin-stats-badge">
                        <i class="fas fa-calendar-alt me-2"></i>
                        <?= date('d.m.Y') ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="stat-card stat-card-users">
                    <div class="stat-card-inner">
                        <div class="stat-card-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-card-info">
                            <h3 class="stat-card-value"><?= number_format($stats['users_count']) ?></h3>
                            <p class="stat-card-label">Пользователей</p>
                        </div>
                        <div class="stat-card-trend trend-up">
                            <i class="fas fa-arrow-up"></i> +12%
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card stat-card-articles">
                    <div class="stat-card-inner">
                        <div class="stat-card-icon">
                            <i class="fas fa-newspaper"></i>
                        </div>
                        <div class="stat-card-info">
                            <h3 class="stat-card-value"><?= number_format($stats['articles_count']) ?></h3>
                            <p class="stat-card-label">Статей</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card stat-card-habits">
                    <div class="stat-card-inner">
                        <div class="stat-card-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stat-card-info">
                            <h3 class="stat-card-value"><?= number_format($stats['habits_count']) ?></h3>
                            <p class="stat-card-label">Привычек</p>
                        </div>
                        <div class="stat-card-badge">+<?= number_format($stats['total_habits_completed']) ?> выполнено</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card stat-card-achievements">
                    <div class="stat-card-inner">
                        <div class="stat-card-icon">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <div class="stat-card-info">
                            <h3 class="stat-card-value"><?= number_format($stats['achievements_count']) ?></h3>
                            <p class="stat-card-label">Достижений</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-5">
                <div class="admin-card quick-actions">
                    <div class="admin-card-header">
                        <i class="fas fa-bolt me-2 text-warning"></i>
                        <h5 class="mb-0">Быстрые действия</h5>
                        <span class="badge bg-primary ms-2">6 модулей</span>
                    </div>
                    <div class="admin-card-body">
                        <div class="quick-grid">
                            <a href="<?= Url::to(['admin/users']) ?>" class="quick-item">
                                <div class="quick-icon bg-primary-soft">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div class="quick-info">
                                    <strong>Пользователи</strong>
                                    <small>Управление аккаунтами</small>
                                </div>
                                <i class="fas fa-chevron-right"></i>
                            </a>
                            <a href="<?= Url::to(['admin/articles']) ?>" class="quick-item">
                                <div class="quick-icon bg-info-soft">
                                    <i class="fas fa-newspaper"></i>
                                </div>
                                <div class="quick-info">
                                    <strong>Статьи</strong>
                                    <small>Публикации и редактирование</small>
                                </div>
                                <i class="fas fa-chevron-right"></i>
                            </a>
                            <a href="<?= Url::to(['admin/habits']) ?>" class="quick-item">
                                <div class="quick-icon bg-success-soft">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div class="quick-info">
                                    <strong>Привычки</strong>
                                    <small>Управление привычками</small>
                                </div>
                                <i class="fas fa-chevron-right"></i>
                            </a>
                            <a href="<?= Url::to(['admin/achievements']) ?>" class="quick-item">
                                <div class="quick-icon bg-warning-soft">
                                    <i class="fas fa-trophy"></i>
                                </div>
                                <div class="quick-info">
                                    <strong>Достижения</strong>
                                    <small>Ачивки и награды</small>
                                </div>
                                <i class="fas fa-chevron-right"></i>
                            </a>
                            <a href="<?= Url::to(['admin/comments']) ?>" class="quick-item">
                                <div class="quick-icon bg-secondary-soft">
                                    <i class="fas fa-comments"></i>
                                </div>
                                <div class="quick-info">
                                    <strong>Комментарии</strong>
                                    <small>Модерация</small>
                                </div>
                                <i class="fas fa-chevron-right"></i>
                            </a>
                            <a href="<?= Url::to(['admin/logs']) ?>" class="quick-item">
                                <div class="quick-icon bg-dark-soft">
                                    <i class="fas fa-history"></i>
                                </div>
                                <div class="quick-info">
                                    <strong>Логи действий</strong>
                                    <small>История изменений</small>
                                </div>
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="admin-card stats-card">
                    <div class="admin-card-header">
                        <i class="fas fa-chart-line me-2 text-success"></i>
                        <h5 class="mb-0">Общая статистика платформы</h5>
                    </div>
                    <div class="admin-card-body">
                        <div class="stats-grid">
                            <div class="stat-row">
                                <div class="stat-label">
                                    <i class="fas fa-star text-warning me-2"></i>
                                    <span>Всего XP на платформе</span>
                                </div>
                                <div class="stat-value"><?= number_format($stats['total_xp'], 0, ',', ' ') ?></div>
                                <div class="stat-bar">
                                    <div class="stat-bar-fill bg-gradient-gold" style="width: 100%"></div>
                                </div>
                            </div>
                            <div class="stat-row">
                                <div class="stat-label">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    <span>Выполнено привычек</span>
                                </div>
                                <div class="stat-value"><?= number_format($stats['total_habits_completed'], 0, ',', ' ') ?></div>
                                <div class="stat-bar">
                                    <div class="stat-bar-fill bg-gradient-green" style="width: 100%"></div>
                                </div>
                            </div>
                            <div class="stat-row">
                                <div class="stat-label">
                                    <i class="fas fa-trophy text-warning me-2"></i>
                                    <span>Получено достижений</span>
                                </div>
                                <div class="stat-value"><?= number_format($stats['total_achievements_earned'], 0, ',', ' ') ?></div>
                                <div class="stat-bar">
                                    <div class="stat-bar-fill bg-gradient-orange" style="width: 100%"></div>
                                </div>
                            </div>
                            <div class="stat-row">
                                <div class="stat-label">
                                    <i class="fas fa-comments text-info me-2"></i>
                                    <span>Всего комментариев</span>
                                </div>
                                <div class="stat-value"><?= number_format($stats['comments_count'], 0, ',', ' ') ?></div>
                                <div class="stat-bar">
                                    <div class="stat-bar-fill bg-gradient-blue" style="width: 100%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-2">
            <div class="col-md-6">
                <div class="admin-card users-card">
                    <div class="admin-card-header">
                        <i class="fas fa-user-plus me-2 text-success"></i>
                        <h5 class="mb-0">Новые пользователи</h5>
                        <a href="<?= Url::to(['admin/users']) ?>" class="btn-link ms-auto">Все →</a>
                    </div>
                    <div class="admin-card-body p-0">
                        <div class="users-list">
                            <?php foreach ($recentUsers as $index => $user): ?>
                                <div class="user-item">
                                    <div class="user-avatar">
                                        <img src="<?= $user->getAvatarUrl() ?>" alt="<?= Html::encode($user->username) ?>">
                                    </div>
                                    <div class="user-info">
                                        <div class="user-name">
                                            <?= Html::encode($user->username) ?>
                                            <span class="user-level">Уровень <?= $user->level ?></span>
                                        </div>
                                        <div class="user-meta">
                                            <i class="far fa-calendar-alt me-1"></i>
                                            <?= Yii::$app->formatter->asRelativeTime($user->create_date) ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="admin-card logs-card">
                    <div class="admin-card-header">
                        <i class="fas fa-history me-2 text-info"></i>
                        <h5 class="mb-0">Последние действия</h5>
                        <a href="<?= Url::to(['admin/logs']) ?>" class="btn-link ms-auto">Все →</a>
                    </div>
                    <div class="admin-card-body p-0">
                        <div class="logs-list">
                            <?php foreach ($recentLogs as $log): ?>
                                <div class="log-item">
                                    <div class="log-icon">
                                        <i class="fas fa-user-shield"></i>
                                    </div>
                                    <div class="log-content">
                                        <div class="log-text">
                                            <strong><?= Html::encode($log->user->username) ?></strong>
                                            <span class="log-action"><?= Html::encode($log->action) ?></span>
                                        </div>
                                        <?php if ($log->description): ?>
                                            <div class="log-description"><?= Html::encode($log->description) ?></div>
                                        <?php endif; ?>
                                        <div class="log-time">
                                            <i class="far fa-clock me-1"></i>
                                            <?= Yii::$app->formatter->asRelativeTime($log->created_at) ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .admin-index {
        min-height: 100vh;
        background: linear-gradient(135deg, #f5f7fa 0%, #eef2f5 100%);
        position: relative;
        overflow-x: hidden;
    }

    .admin-bg {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 0;
        overflow: hidden;
    }

    .admin-bg-shape {
        position: absolute;
        border-radius: 50%;
        opacity: 0.1;
    }

    .shape-1 {
        width: 300px;
        height: 300px;
        background: linear-gradient(135deg, #27ae60, #2ecc71);
        top: -100px;
        right: -100px;
    }

    .shape-2 {
        width: 200px;
        height: 200px;
        background: linear-gradient(135deg, #3498db, #2980b9);
        bottom: 50px;
        left: -50px;
    }

    .shape-3 {
        width: 150px;
        height: 150px;
        background: linear-gradient(135deg, #f39c12, #e67e22);
        bottom: 30%;
        right: 20%;
    }

    .welcome-section {
        position: relative;
        z-index: 1;
    }

    .welcome-badge {
        display: inline-block;
        background: rgba(39, 174, 96, 0.15);
        padding: 6px 14px;
        border-radius: 50px;
        font-size: 13px;
        color: #27ae60;
        font-weight: 500;
        margin-bottom: 12px;
    }

    .welcome-title {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 8px;
        color: #2c3e2f;
    }

    .welcome-title .highlight {
        background: linear-gradient(135deg, #27ae60, #2ecc71);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .welcome-desc {
        color: #6c757d;
        margin-bottom: 0;
    }

    .admin-stats-badge {
        background: white;
        padding: 10px 20px;
        border-radius: 50px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        display: inline-block;
        font-weight: 500;
        color: #27ae60;
    }

    .stat-card {
        position: relative;
        z-index: 1;
        background: white;
        border-radius: 20px;
        padding: 20px;
        transition: all 0.3s ease;
        cursor: pointer;
        overflow: hidden;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
    }

    .stat-card-users::before { background: linear-gradient(90deg, #3498db, #2980b9); }
    .stat-card-articles::before { background: linear-gradient(90deg, #9b59b6, #8e44ad); }
    .stat-card-habits::before { background: linear-gradient(90deg, #27ae60, #2ecc71); }
    .stat-card-achievements::before { background: linear-gradient(90deg, #f39c12, #e67e22); }

    .stat-card-inner {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .stat-card-icon {
        width: 55px;
        height: 55px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }

    .stat-card-users .stat-card-icon { background: rgba(52, 152, 219, 0.1); color: #3498db; }
    .stat-card-articles .stat-card-icon { background: rgba(155, 89, 182, 0.1); color: #9b59b6; }
    .stat-card-habits .stat-card-icon { background: rgba(39, 174, 96, 0.1); color: #27ae60; }
    .stat-card-achievements .stat-card-icon { background: rgba(243, 156, 18, 0.1); color: #f39c12; }

    .stat-card-info {
        flex: 1;
    }

    .stat-card-value {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 0;
        line-height: 1.2;
    }

    .stat-card-label {
        font-size: 13px;
        color: #6c757d;
        margin-bottom: 0;
    }

    .stat-card-trend {
        font-size: 12px;
        padding: 4px 8px;
        border-radius: 20px;
        background: #e8f5e9;
        color: #27ae60;
    }

    .stat-card-badge {
        font-size: 11px;
        padding: 4px 8px;
        border-radius: 20px;
        background: #e8f5e9;
        color: #27ae60;
        white-space: nowrap;
    }

    .admin-card {
        background: white;
        border-radius: 24px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        overflow: hidden;
        position: relative;
        z-index: 1;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .admin-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }

    .admin-card-header {
        padding: 18px 24px;
        border-bottom: 1px solid #e9ecef;
        display: flex;
        align-items: center;
        background: rgba(248, 249, 250, 0.5);
    }

    .admin-card-header h5 {
        font-size: 16px;
        font-weight: 600;
    }

    .admin-card-body {
        padding: 20px 24px;
    }

    .btn-link {
        font-size: 13px;
        color: #27ae60;
        text-decoration: none;
    }

    .btn-link:hover {
        color: #1e7e34;
        text-decoration: underline;
    }

    .quick-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }

    .quick-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        background: #f8f9fa;
        border-radius: 16px;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .quick-item:hover {
        background: #e8f5e9;
        transform: translateX(5px);
    }

    .quick-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    .bg-primary-soft { background: rgba(52, 152, 219, 0.1); color: #3498db; }
    .bg-info-soft { background: rgba(155, 89, 182, 0.1); color: #9b59b6; }
    .bg-success-soft { background: rgba(39, 174, 96, 0.1); color: #27ae60; }
    .bg-warning-soft { background: rgba(243, 156, 18, 0.1); color: #f39c12; }
    .bg-secondary-soft { background: rgba(108, 117, 125, 0.1); color: #6c757d; }
    .bg-dark-soft { background: rgba(52, 58, 64, 0.1); color: #343a40; }

    .quick-info {
        flex: 1;
    }

    .quick-info strong {
        display: block;
        font-size: 14px;
        color: #2c3e2f;
    }

    .quick-info small {
        font-size: 11px;
        color: #6c757d;
    }

    .quick-item i:last-child {
        color: #adb5bd;
        font-size: 12px;
    }

    /* Статистика */
    .stats-grid {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .stat-row {
        width: 100%;
    }

    .stat-label {
        display: flex;
        align-items: center;
        margin-bottom: 8px;
        font-size: 14px;
        color: #495057;
    }

    .stat-value {
        float: right;
        font-weight: 600;
        color: #2c3e2f;
    }

    .stat-bar {
        background: #e9ecef;
        border-radius: 10px;
        height: 8px;
        overflow: hidden;
        margin-top: 5px;
    }

    .stat-bar-fill {
        height: 100%;
        border-radius: 10px;
        animation: slideIn 1s ease;
    }

    .bg-gradient-gold { background: linear-gradient(90deg, #ffd700, #ffed4e); }
    .bg-gradient-green { background: linear-gradient(90deg, #27ae60, #2ecc71); }
    .bg-gradient-orange { background: linear-gradient(90deg, #f39c12, #e67e22); }
    .bg-gradient-blue { background: linear-gradient(90deg, #3498db, #2980b9); }

    @keyframes slideIn {
        from { width: 0; }
        to { width: 100%; }
    }

    .users-list, .logs-list {
        max-height: 380px;
        overflow-y: auto;
    }

    .user-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 20px;
        border-bottom: 1px solid #e9ecef;
        transition: all 0.2s ease;
    }

    .user-item:hover {
        background: #f8f9fa;
    }

    .user-avatar img {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        object-fit: cover;
    }

    .user-info {
        flex: 1;
    }

    .user-name {
        font-weight: 600;
        font-size: 14px;
        color: #2c3e2f;
        margin-bottom: 4px;
    }

    .user-level {
        font-size: 11px;
        background: #e8f5e9;
        padding: 2px 8px;
        border-radius: 20px;
        margin-left: 8px;
        color: #27ae60;
    }

    .user-meta {
        font-size: 11px;
        color: #6c757d;
    }

    .user-link {
        color: #27ae60;
        font-size: 14px;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: all 0.2s ease;
    }

    .user-link:hover {
        background: #27ae60;
        color: white;
    }

    .log-item {
        display: flex;
        gap: 12px;
        padding: 14px 20px;
        border-bottom: 1px solid #e9ecef;
        transition: all 0.2s ease;
    }

    .log-item:hover {
        background: #f8f9fa;
    }

    .log-icon {
        width: 36px;
        height: 36px;
        background: #e8f5e9;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #27ae60;
    }

    .log-content {
        flex: 1;
    }

    .log-text {
        margin-bottom: 4px;
    }

    .log-text strong {
        font-size: 13px;
        color: #2c3e2f;
    }

    .log-action {
        font-size: 13px;
        color: #6c757d;
        margin-left: 5px;
    }

    .log-description {
        font-size: 12px;
        color: #6c757d;
        margin-bottom: 4px;
    }

    .log-time {
        font-size: 11px;
        color: #adb5bd;
    }

    @media (max-width: 768px) {
        .stat-card-inner {
            flex-wrap: wrap;
        }

        .quick-grid {
            grid-template-columns: 1fr;
        }

        .welcome-title {
            font-size: 22px;
        }

        .admin-card-header {
            flex-wrap: wrap;
            gap: 10px;
        }

        .stat-card-trend, .stat-card-badge {
            margin-top: 8px;
        }
    }
</style>