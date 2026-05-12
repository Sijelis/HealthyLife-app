<?php
use yii\helpers\Html;

$this->title = 'Профиль пользователя - ' . Html::encode($viewUser->username);
$isCurrentUser = Yii::$app->user->id == $viewUser->id;
?>

<div class="profile-view">
    <div class="container py-4">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="profile-card-wrapper mb-4">
                    <div class="profile-card-glow"></div>
                    <div class="profile-card-inner">
                        <div class="profile-card-header">
                            <div class="avatar-container">
                                <div class="avatar-ring"></div>
                                <?= Html::img($viewUser->getAvatarUrl(), [
                                    'class' => 'profile-avatar',
                                    'alt' => $viewUser->username
                                ]) ?>
                                <div class="avatar-level-badge">
                                    <span><?= $viewUser->level ?></span>
                                </div>
                            </div>

                            <h2 class="profile-username"><?= Html::encode($viewUser->username) ?></h2>

                            <div class="profile-title-badge">
                                <i class="fas fa-star me-1"></i>
                                <?= $viewUser->getTitle() ?>
                            </div>

                            <?php if ($isCurrentUser): ?>
                                <div class="current-user-badge">
                                    <i class="fas fa-user-check me-1"></i> Это вы
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="profile-stats-row">
                            <div class="profile-stat-item">
                                <div class="stat-icon green">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                                <div class="stat-info">
                                    <span class="stat-value"><?= $viewUser->level ?></span>
                                    <span class="stat-label">Уровень</span>
                                </div>
                            </div>
                            <div class="profile-stat-divider"></div>
                            <div class="profile-stat-item">
                                <div class="stat-icon gold">
                                    <i class="fas fa-star"></i>
                                </div>
                                <div class="stat-info">
                                    <span class="stat-value"><?= number_format($viewUser->total_xp, 0, ',', ' ') ?></span>
                                    <span class="stat-label">Всего XP</span>
                                </div>
                            </div>
                            <div class="profile-stat-divider"></div>
                            <div class="profile-stat-item">
                                <div class="stat-icon orange">
                                    <i class="fas fa-fire"></i>
                                </div>
                                <div class="stat-info">
                                    <span class="stat-value"><?= $viewUser->streak_days ?></span>
                                    <span class="stat-label">Дней подряд</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="achievements-card">
                    <div class="card-header-custom">
                        <i class="fas fa-trophy me-2"></i> Достижения
                        <span class="achievements-count"><?= count($earnedIds) ?> / <?= count($allAchievements) ?></span>
                    </div>
                    <div class="achievements-grid-new">
                        <?php
                        $displayAchievements = array_slice($allAchievements, 0, 6);
                        foreach ($displayAchievements as $achievement):
                            $isEarned = in_array($achievement->id, $earnedIds);
                            ?>
                            <div class="achievement-card-new <?= $isEarned ? 'earned' : 'locked' ?>"
                                 data-bs-toggle="tooltip"
                                 data-bs-html="true"
                                 title="<strong><?= Html::encode($achievement->name) ?></strong><br><?= Html::encode($achievement->description) ?>">
                                <div class="achievement-icon-new">
                                    <i class="<?= $achievement->icon ?>"></i>
                                    <?php if ($isEarned): ?>
                                        <div class="achievement-check">
                                            <i class="fas fa-check"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <span class="achievement-name-new"><?= Html::encode($achievement->name) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="xp-card">
                    <div class="xp-card-header">
                        <div>
                            <div class="xp-title">
                                <i class="fas fa-chart-simple me-2"></i> Прогресс до уровня <?= $viewUser->level + 1 ?>
                            </div>
                            <div class="xp-stats">
                                <?= $viewUser->current_xp ?> / <?= $viewUser->getXpNeeded() ?> XP
                            </div>
                        </div>
                        <div class="xp-percent-badge">
                            <?= $viewUser->getLevelProgress() ?>%
                        </div>
                    </div>
                    <div class="xp-progress-container">
                        <div class="xp-progress-bar" style="width: <?= $viewUser->getLevelProgress() ?>%">
                            <div class="xp-progress-glow"></div>
                        </div>
                    </div>
                    <div class="xp-remaining">
                        <i class="fas fa-hourglass-half me-1"></i>
                        Осталось <?= $viewUser->getXpNeeded() - $viewUser->current_xp ?> XP до следующего уровня
                    </div>
                </div>

                <div class="habits-card">
                    <div class="card-header-custom">
                        <i class="fas fa-check-circle me-2"></i> Ежедневные привычки
                        <span class="habits-subtitle">Что делает <?= Html::encode($viewUser->username) ?> сегодня</span>
                    </div>
                    <div class="habits-list-new">
                        <?php foreach ($habitsProgress as $habitId => $data): ?>
                            <?php $habit = $data['habit']; ?>
                            <?php $progressPercent = ($data['completed'] / $data['max']) * 100; ?>
                            <div class="habit-card-new">
                                <div class="habit-card-left">
                                    <div class="habit-icon-new">
                                        <i class="<?= $habit->icon ?>"></i>
                                    </div>
                                    <div class="habit-info-new">
                                        <h6 class="habit-name-new"><?= Html::encode($habit->name) ?></h6>
                                        <p class="habit-desc-new"><?= Html::encode($habit->description) ?></p>
                                    </div>
                                </div>
                                <div class="habit-card-right">
                                    <div class="habit-xp-new">
                                        <i class="fas fa-star"></i> +<?= $habit->xp_reward ?> XP
                                    </div>
                                </div>
                            </div>
                            <div class="habit-progress-new">
                                <div class="habit-progress-label">
                                    <span>Прогресс</span>
                                    <span><?= $data['completed'] ?> / <?= $data['max'] ?></span>
                                </div>
                                <div class="habit-progress-track">
                                    <div class="habit-progress-fill" style="width: <?= $progressPercent ?>%"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="activity-card">
                    <div class="card-header-custom">
                        <i class="fas fa-history me-2"></i> Последние действия
                    </div>
                    <div class="activity-timeline">
                        <?php if (empty($recentLogs)): ?>
                            <div class="empty-activity">
                                <div class="empty-icon">
                                    <i class="fas fa-running"></i>
                                </div>
                                <p>Пока нет выполненных привычек</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($recentLogs as $index => $log): ?>
                                <div class="timeline-item <?= $index === 0 ? 'latest' : '' ?>">
                                    <div class="timeline-dot">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <div class="timeline-title"><?= Html::encode($log->habit->name) ?></div>
                                        <div class="timeline-time">
                                            <i class="far fa-clock me-1"></i>
                                            <?php
                                            $completedAt = new DateTime($log->completed_at);
                                            $now = new DateTime();
                                            $today = new DateTime('today');
                                            $yesterday = new DateTime('yesterday');
                                            if ($completedAt->format('Y-m-d') == $today->format('Y-m-d')) {
                                                echo 'сегодня в ' . $completedAt->format('H:i');
                                            } elseif ($completedAt->format('Y-m-d') == $yesterday->format('Y-m-d')) {
                                                echo 'вчера в ' . $completedAt->format('H:i');
                                            } else {
                                                echo $completedAt->format('d.m.Y в H:i');
                                            }
                                            ?>
                                        </div>
                                    </div>
                                    <div class="timeline-xp">
                                        +<?= $log->xp_earned ?> XP
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .profile-view {
        background: linear-gradient(135deg, #f0f9f1 0%, #e0f2e2 100%);
        min-height: calc(100vh - 200px);
    }

    .profile-card-wrapper {
        position: relative;
        margin-bottom: 24px;
    }

    .profile-card-glow {
        position: absolute;
        top: -2px;
        left: -2px;
        right: -2px;
        bottom: -2px;
        background: linear-gradient(135deg, #43a047, #66bb6a, #2e7d32);
        border-radius: 28px;
        opacity: 0.5;
        filter: blur(8px);
        z-index: 0;
    }

    .profile-card-inner {
        position: relative;
        background: linear-gradient(135deg, #1b5e20 0%, #2e7d32 100%);
        border-radius: 24px;
        padding: 24px;
        color: white;
        z-index: 1;
        box-shadow: 0 20px 35px -10px rgba(0,0,0,0.2);
    }

    .profile-card-header {
        text-align: center;
        margin-bottom: 24px;
    }

    .avatar-container {
        position: relative;
        display: inline-block;
        margin-bottom: 16px;
    }

    .avatar-ring {
        position: absolute;
        top: -5px;
        left: -5px;
        right: -5px;
        bottom: -5px;
        border: 2px solid rgba(255,255,255,0.3);
        border-radius: 50%;
        animation: pulse-ring 2s infinite;
    }

    @keyframes pulse-ring {
        0% { transform: scale(1); opacity: 0.5; }
        100% { transform: scale(1.15); opacity: 0; }
    }

    .profile-avatar {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid white;
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    }

    .avatar-level-badge {
        position: absolute;
        bottom: 5px;
        right: 5px;
        background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
        color: #856404;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 16px;
        border: 2px solid white;
        box-shadow: 0 3px 10px rgba(0,0,0,0.2);
    }

    .profile-username {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 8px;
        letter-spacing: -0.5px;
    }

    .profile-title-badge {
        display: inline-block;
        background: rgba(255,255,255,0.2);
        backdrop-filter: blur(10px);
        padding: 6px 16px;
        border-radius: 30px;
        font-size: 13px;
        font-weight: 500;
    }

    .current-user-badge {
        margin-top: 12px;
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(10px);
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        display: inline-block;
    }

    .profile-stats-row {
        display: flex;
        justify-content: space-around;
        align-items: center;
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 16px;
    }

    .profile-stat-item {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .stat-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    .stat-icon.green { background: rgba(76,175,80,0.3); color: #a5d6a7; }
    .stat-icon.gold { background: rgba(255,215,0,0.3); color: #ffeb3b; }
    .stat-icon.orange { background: rgba(255,107,53,0.3); color: #ffab91; }

    .stat-info {
        display: flex;
        flex-direction: column;
    }

    .stat-value {
        font-size: 22px;
        font-weight: 700;
        line-height: 1.2;
    }

    .stat-label {
        font-size: 11px;
        opacity: 0.8;
    }

    .profile-stat-divider {
        width: 1px;
        height: 40px;
        background: rgba(255,255,255,0.2);
    }

    .achievements-card {
        background: white;
        border-radius: 24px;
        padding: 20px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
    }

    .card-header-custom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-weight: 600;
        font-size: 18px;
        color: #2c3e2f;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 2px solid #e8f5e9;
    }

    .achievements-count {
        background: #e8f5e9;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 13px;
        color: #2e7d32;
    }

    .achievements-grid-new {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
    }

    .achievement-card-new {
        text-align: center;
        padding: 12px 8px;
        border-radius: 16px;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .achievement-card-new.earned {
        background: linear-gradient(135deg, #fff8e1 0%, #fff3c4 100%);
    }

    .achievement-card-new.locked {
        background: #f5f5f5;
        opacity: 0.6;
    }

    .achievement-card-new:hover {
        transform: translateY(-3px);
    }

    .achievement-icon-new {
        position: relative;
        width: 50px;
        height: 50px;
        margin: 0 auto 8px;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }

    .achievement-card-new.earned .achievement-icon-new {
        background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
        color: #856404;
    }

    .achievement-card-new.locked .achievement-icon-new {
        background: #e0e0e0;
        color: #9e9e9e;
    }

    .achievement-check {
        position: absolute;
        bottom: -5px;
        right: -5px;
        background: #4caf50;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        color: white;
    }

    .achievement-name-new {
        font-size: 11px;
        font-weight: 500;
        display: block;
        line-height: 1.3;
    }

    .xp-card {
        background: white;
        border-radius: 24px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
    }

    .xp-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
        flex-wrap: wrap;
        gap: 12px;
    }

    .xp-title {
        font-weight: 600;
        font-size: 18px;
        color: #2c3e2f;
    }

    .xp-stats {
        font-size: 14px;
        color: #666;
    }

    .xp-percent-badge {
        background: linear-gradient(135deg, #43a047 0%, #66bb6a 100%);
        color: white;
        padding: 6px 16px;
        border-radius: 30px;
        font-weight: 600;
        font-size: 18px;
    }

    .xp-progress-container {
        background: #e8f0e8;
        border-radius: 15px;
        height: 16px;
        overflow: hidden;
        margin-bottom: 12px;
    }

    .xp-progress-bar {
        background: linear-gradient(90deg, #43a047 0%, #81c784 100%);
        height: 100%;
        border-radius: 15px;
        position: relative;
        transition: width 0.5s ease;
    }

    .xp-progress-glow {
        position: absolute;
        right: 0;
        top: 0;
        bottom: 0;
        width: 30px;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4));
        border-radius: 15px;
    }

    .xp-remaining {
        font-size: 13px;
        color: #666;
    }

    .habits-card {
        background: white;
        border-radius: 24px;
        padding: 20px;
        margin-bottom: 24px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
    }

    .habits-subtitle {
        font-size: 12px;
        font-weight: normal;
        color: #888;
        margin-left: 8px;
    }

    .habits-list-new {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .habit-card-new {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }

    .habit-card-left {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .habit-icon-new {
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        color: #2e7d32;
    }

    .habit-name-new {
        font-size: 15px;
        font-weight: 600;
        margin-bottom: 4px;
        color: #2c3e2f;
    }

    .habit-desc-new {
        font-size: 12px;
        color: #888;
        margin-bottom: 0;
    }

    .habit-xp-new {
        background: #fff3e0;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        color: #ff9800;
    }

    .habit-progress-new {
        margin-top: 8px;
        margin-left: 62px;
    }

    .habit-progress-label {
        display: flex;
        justify-content: space-between;
        font-size: 11px;
        color: #888;
        margin-bottom: 6px;
    }

    .habit-progress-track {
        background: #e8f0e8;
        border-radius: 10px;
        height: 6px;
        overflow: hidden;
    }

    .habit-progress-fill {
        background: linear-gradient(90deg, #43a047 0%, #81c784 100%);
        height: 100%;
        border-radius: 10px;
        transition: width 0.3s ease;
    }

    .activity-card {
        background: white;
        border-radius: 24px;
        padding: 20px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
    }

    .activity-timeline {
        position: relative;
        padding-left: 20px;
    }

    .activity-timeline::before {
        content: '';
        position: absolute;
        left: 6px;
        top: 10px;
        bottom: 10px;
        width: 2px;
        background: linear-gradient(180deg, #4caf50, #e8f5e9);
    }

    .timeline-item {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 0 14px 20px;
        margin-bottom: 8px;
        background: #fafdfa;
        border-radius: 16px;
        transition: all 0.3s ease;
    }

    .timeline-item.latest {
        background: linear-gradient(135deg, #e8f5e9 0%, #f1f8e9 100%);
    }

    .timeline-dot {
        position: absolute;
        left: -14px;
        width: 28px;
        height: 28px;
        background: #4caf50;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 12px;
        border: 2px solid white;
        box-shadow: 0 2px 8px rgba(76,175,80,0.3);
    }

    .timeline-content {
        flex: 1;
    }

    .timeline-title {
        font-weight: 600;
        font-size: 14px;
        color: #2c3e2f;
        margin-bottom: 4px;
    }

    .timeline-time {
        font-size: 11px;
        color: #999;
    }

    .timeline-xp {
        font-weight: 700;
        font-size: 14px;
        color: #4caf50;
        background: #e8f5e9;
        padding: 4px 10px;
        border-radius: 20px;
    }

    .empty-activity {
        text-align: center;
        padding: 40px 20px;
    }

    .empty-icon {
        font-size: 48px;
        color: #c8e6c9;
        margin-bottom: 12px;
    }

    .empty-activity p {
        color: #888;
        margin: 0;
    }

    @media (max-width: 768px) {
        .profile-stats-row {
            flex-direction: column;
            gap: 12px;
        }
        .profile-stat-divider {
            display: none;
        }
        .achievements-grid-new {
            grid-template-columns: repeat(2, 1fr);
        }
        .timeline-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }
        .timeline-xp {
            align-self: flex-end;
        }
    }
</style>