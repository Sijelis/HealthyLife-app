<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\models\UserHabitLog;

$this->title = 'Мой профиль - ' . Yii::$app->user->identity->username;

$last7Days = [];
$habitsCountByDay = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $last7Days[] = date('d.m', strtotime($date));
    $habitsCountByDay[] = UserHabitLog::find()
        ->where(['user_id' => $user->id, 'date_only' => $date])
        ->count();
}

$waterByDay = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $waterRecord = \app\models\WaterTracker::find()
        ->where(['user_id' => $user->id, 'date' => $date])
        ->one();
    $waterByDay[] = $waterRecord ? $waterRecord->glasses : 0;
}

$totalHabitsStats = [];
foreach ($habitsProgress as $habitId => $data) {
    $habit = $data['habit'];
    $totalCompleted = UserHabitLog::find()
        ->where(['user_id' => $user->id, 'habit_id' => $habitId])
        ->count();

    if ($totalCompleted > 0) {
        $totalHabitsStats[] = [
            'name' => $habit->name,
            'completed' => $totalCompleted,
        ];
    }
}
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="profile-index">
    <div class="container py-4">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card profile-card border-0 shadow-sm mb-4" style="border-top: 5px solid #2ecc71;">
                    <div class="card-body text-center p-4"
                         style="background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%); border-radius: 10px;">
                        <div class="avatar-wrapper mb-3">
                            <?= Html::img($user->getAvatarUrl(), [
                                'class' => 'avatar-img rounded-circle',
                                'style' => 'width: 150px; height: 150px; object-fit: cover; border: 4px solid #fff; box-shadow: 0 5px 20px rgba(0,0,0,0.2);',
                                'alt' => $user->username,
                                'id' => 'profileAvatar'
                            ]) ?>
                            <div class="avatar-overlay" id="avatarBtn">
                                <i class="fas fa-camera"></i>
                            </div>
                        </div>

                        <h3 class="mb-1 text-white"><?= Html::encode($user->username) ?></h3>
                        <span class="badge level-badge px-3 py-2 mb-3"
                              style="background: rgba(255,255,255,0.25); color: white;">
                            <i class="fas fa-leaf me-1"></i>
                            <?= $user->getTitle() ?>
                        </span>

                        <?php $form = ActiveForm::begin([
                            'action' => ['profile/update-avatar'],
                            'options' => ['enctype' => 'multipart/form-data', 'class' => 'avatar-upload-form', 'id' => 'avatar-form']
                        ]); ?>
                        <div class="upload-btn-wrapper">
                            <input type="file" name="avatar" id="avatarInput" accept="image/jpeg,image/png,image/gif,image/webp" style="display: none;">
                        </div>
                        <?php ActiveForm::end(); ?>

                        <hr class="my-4" style="border-color: rgba(255,255,255,0.2);">

                        <div class="row g-3">
                            <div class="col-6">
                                <div class="stat-box-light p-2">
                                    <i class="fas fa-chart-line text-white mb-1"></i>
                                    <h4 class="mb-0 text-white"><?= $user->level ?></h4>
                                    <small class="text-white-50">Уровень</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-box-light p-2">
                                    <i class="fas fa-star text-white mb-1"></i>
                                    <h4 class="mb-0 text-white"><?= number_format($user->total_xp, 0, ',', ' ') ?></h4>
                                    <small class="text-white-50">Всего XP</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card water-tracker-card border-0 shadow-sm mb-4">
                    <div class="card-header bg-transparent border-0 pt-4 px-4">
                        <h5 class="mb-0"><i class="fas fa-tint text-primary me-2"></i>Водный баланс</h5>
                        <p class="text-muted small mb-0 mt-1">Норма: 8 стаканов в день (2 литра)</p>
                    </div>
                    <div class="card-body p-4 text-center">
                        <div class="water-progress-container mb-3">
                            <div class="water-progress-circle">
                                <div class="water-progress-value">
                                    <span class="water-count"><?= $waterGlasses ?? 0 ?></span>
                                    <small>/8</small>
                                </div>
                                <svg viewBox="0 0 100 100">
                                    <circle cx="50" cy="50" r="45" class="water-progress-bg"/>
                                    <circle cx="50" cy="50" r="45" class="water-progress-fill"
                                            style="stroke-dasharray: 283; stroke-dashoffset: <?= 283 - (283 * min(100, (($waterGlasses ?? 0) / 8) * 100)) / 100 ?>;"/>
                                </svg>
                            </div>
                        </div>
                        <div class="water-buttons">
                            <button class="btn-water" data-add="1">💧 +1</button>
                            <button class="btn-water" data-add="2">💧💧 +2</button>
                            <button class="btn-water-reset" id="reset-water">🔄 Сбросить</button>
                        </div>
                        <div class="water-stats mt-3">
                            <small class="text-muted">Цель: 8 стаканов (2000 мл)</small>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-transparent border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-trophy text-success me-2"></i>Достижения</h5>
                        <?= Html::a('Все →', ['achievement/index'], ['class' => 'text-decoration-none small text-success']) ?>
                    </div>
                    <div class="card-body p-4">
                        <div class="achievements-grid">
                            <?php
                            $displayAchievements = array_slice($allAchievements, 0, 6);
                            foreach ($displayAchievements as $achievement):
                                $isEarned = in_array($achievement->id, $earnedIds);
                                $progressData = $achievementsProgress[$achievement->id] ?? ['current' => 0, 'max' => 1, 'percent' => 0];
                                ?>
                                <div class="achievement-item text-center achievement-tooltip" data-bs-toggle="tooltip"
                                     data-bs-html="true"
                                     title="<strong><?= Html::encode($achievement->name) ?></strong><br><?= Html::encode($achievement->description) ?><br><small class='text-muted'><?= $progressData['current'] ?>/<?= $progressData['max'] ?></small>">
                                    <div class="achievement-icon <?= $isEarned ? 'earned' : 'locked' ?>"
                                         style="position: relative;">
                                        <i class="<?= $achievement->icon ?>"></i>
                                        <?php if ($isEarned): ?>
                                            <div class="check-badge">
                                                <i class="fas fa-check-circle"></i>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <small class="<?= $isEarned ? 'text-success fw-bold' : 'text-muted' ?> d-block mt-1">
                                        <?= Html::encode($achievement->name) ?>
                                    </small>
                                    <?php if (!$isEarned): ?>
                                        <div class="progress mt-1" style="height: 3px;">
                                            <div class="progress-bar bg-success"
                                                 style="width: <?= $progressData['percent'] ?>%"></div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <?php if (count($allAchievements) > 6): ?>
                            <div class="text-center mt-3 pt-2">
                                <?= Html::a('Посмотреть все достижения (' . count($earnedIds) . '/' . count($allAchievements) . ' получено)', ['achievement/index'], ['class' => 'btn btn-sm btn-outline-success rounded-pill px-4']) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-end mb-2">
                            <h5 class="mb-0">Прогресс до <?= $user->level + 1 ?> уровня</h5>
                            <span class="text-muted small"><?= $user->current_xp ?> / <?= $user->getXpNeeded() ?> XP</span>
                        </div>
                        <div class="progress-level">
                            <div class="progress-bar-level"
                                 style="width: <?= $user->getLevelProgress() ?>%; background: linear-gradient(90deg, #27ae60 0%, #2ecc71 100%);">
                                <span class="progress-percent"><?= $user->getLevelProgress() ?>%</span>
                            </div>
                        </div>
                        <div class="mt-2">
                            <small class="text-muted">
                                <i class="fas fa-hourglass-half me-1"></i>
                                Осталось <?= $user->getXpNeeded() - $user->current_xp ?> XP до следующего уровня
                            </small>
                        </div>
                    </div>
                </div>

                <div class="card streak-card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <div class="streak-flame">
                                    <i class="fas fa-fire"></i>
                                </div>
                            </div>
                            <div class="col">
                                <h2 class="mb-0"><?= $user->streak_days ?></h2>
                                <span class="text-muted">дней подряд</span>
                            </div>
                            <div class="col-auto">
                                <?php if ($user->streak_days >= 7): ?>
                                    <span class="streak-bonus">🔥 Бонус активирован!</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php if ($user->last_streak_day): ?>
                            <div class="mt-2">
                                <small class="text-muted">
                                    <i class="far fa-calendar-alt me-1"></i>
                                    Последняя активность: <?= Yii::$app->formatter->asDate($user->last_streak_day) ?>
                                </small>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-transparent border-0 pt-4 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div>
                            <h5 class="mb-0"><i class="fas fa-check-circle text-success me-2"></i>Ежедневные привычки
                            </h5>
                            <p class="text-muted small mb-0 mt-1">Выполняй привычки и получай XP!</p>
                        </div>
                        <?= Html::a('<i class="fas fa-plus me-1"></i> Своя привычка', ['habit/create'], ['class' => 'btn btn-sm btn-outline-success rounded-pill']) ?>
                    </div>
                    <div class="card-body p-4">
                        <div class="habits-list">
                            <?php foreach ($habitsProgress as $habitId => $data): ?>
                                <?php $habit = $data['habit']; ?>
                                <?php $progressPercent = ($data['completed'] / $data['max']) * 100; ?>
                                <div class="habit-item mb-4" data-habit-id="<?= $habit->id ?>">
                                    <div class="habit-header mb-2">
                                        <div class="habit-title">
                                            <h6 class="mb-0 fw-bold"><?= Html::encode($habit->name) ?></h6>
                                            <small class="text-muted"><?= Html::encode($habit->description) ?></small>
                                        </div>
                                        <div class="xp-badge">
                                            <i class="fas fa-star me-1"></i>+<?= $habit->xp_reward ?> XP
                                        </div>
                                    </div>

                                    <div class="habit-progress-wrapper">
                                        <div class="habit-progress">
                                            <div class="habit-progress-bar"
                                                 style="width: <?= $progressPercent ?>%"></div>
                                        </div>
                                        <div class="habit-progress-info">
                                            <small class="text-muted">
                                                <?= $data['completed'] ?> / <?= $data['max'] ?> выполнено
                                            </small>
                                            <?php if ($habit->max_times_per_day > 1): ?>
                                                <small class="text-success">
                                                    <i class="fas fa-redo-alt"></i> до <?= $habit->max_times_per_day ?>
                                                    раз в день
                                                </small>
                                            <?php endif; ?>
                                            <?php if ($data['can_complete']): ?>
                                                <button class="btn-complete-sm complete-habit-btn"
                                                        data-habit-id="<?= $habit->id ?>">
                                                    <i class="fas fa-check me-1"></i> Выполнить
                                                </button>
                                            <?php else: ?>
                                                <button class="btn-completed-sm" disabled>
                                                    <i class="fas fa-check-circle me-1"></i> Выполнено
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="row g-4 mt-2">
                    <div class="col-md-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-transparent border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="mb-0"><i class="fas fa-chart-line text-primary me-2"></i>Активность за
                                        неделю</h5>
                                    <p class="text-muted small mb-0 mt-1">Количество выполненных привычек по дням</p>
                                </div>
                                <div class="chart-toggle">
                                    <button class="toggle-btn active" data-chart="activity" data-type="line">
                                        <i class="fas fa-chart-line"></i>
                                        <span class="toggle-label">Линия</span>
                                    </button>
                                    <button class="toggle-btn" data-chart="activity" data-type="bar">
                                        <i class="fas fa-chart-bar"></i>
                                        <span class="toggle-label">Столбцы</span>
                                    </button>
                                </div>
                            </div>
                            <div class="card-body p-4">
                                <canvas id="activityChart" style="max-height: 300px; width: 100%;"></canvas>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-transparent border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="mb-0"><i class="fas fa-tint text-primary me-2"></i>Водный баланс за
                                        неделю</h5>
                                    <p class="text-muted small mb-0 mt-1">Количество выпитых стаканов воды</p>
                                </div>
                                <div class="chart-toggle">
                                    <button class="toggle-btn active" data-chart="water" data-type="bar">
                                        <i class="fas fa-chart-bar"></i>
                                        <span class="toggle-label">Столбцы</span>
                                    </button>
                                    <button class="toggle-btn" data-chart="water" data-type="line">
                                        <i class="fas fa-chart-line"></i>
                                        <span class="toggle-label">Линия</span>
                                    </button>
                                </div>
                            </div>
                            <div class="card-body p-4">
                                <canvas id="waterChart" style="max-height: 250px; width: 100%;"></canvas>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-transparent border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="mb-0"><i class="fas fa-chart-pie text-success me-2"></i>Распределение
                                        привычек</h5>
                                    <p class="text-muted small mb-0 mt-1">Какие привычки вы выполняете чаще всего (за всё время)</p>
                                </div>
                                <div class="chart-toggle">
                                    <button class="toggle-btn active" data-chart="pie" data-type="doughnut">
                                        <i class="fas fa-chart-pie"></i>
                                        <span class="toggle-label">Пончик</span>
                                    </button>
                                    <button class="toggle-btn" data-chart="pie" data-type="pie">
                                        <i class="fas fa-circle"></i>
                                        <span class="toggle-label">Круг</span>
                                    </button>
                                </div>
                            </div>
                            <div class="card-body p-4">
                                <?php if (!empty($totalHabitsStats)): ?>
                                    <canvas id="habitsPieChart" style="max-height: 250px; width: 100%;"></canvas>
                                <?php else: ?>
                                    <div class="text-center py-4">
                                        <i class="fas fa-chart-pie fa-3x text-muted mb-2"></i>
                                        <p class="text-muted mb-0">Нет данных для отображения</p>
                                        <small class="text-muted">Выполните хотя бы одну привычку</small>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-4 mt-2">
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-transparent border-0 pt-4 px-4">
                                <h5 class="mb-0"><i class="fas fa-history me-2"></i>Последние действия</h5>
                            </div>
                            <div class="card-body p-4">
                                <?php if (empty($recentLogs)): ?>
                                    <div class="text-center py-4">
                                        <i class="fas fa-running fa-2x text-muted mb-2"></i>
                                        <p class="text-muted mb-0">Пока нет выполненных привычек<br>Начни прямо сейчас!
                                        </p>
                                    </div>
                                <?php else: ?>
                                    <div class="recent-activity">
                                        <?php foreach ($recentLogs as $log): ?>
                                            <div class="activity-item d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="fw-bold"><?= Html::encode($log->habit->name) ?></div>
                                                    <small class="text-muted">
                                                        <?php
                                                        $completedAt = new DateTime($log->completed_at);
                                                        $now = new DateTime();
                                                        $today = new DateTime('today');

                                                        if ($completedAt > $now) {
                                                            echo 'только что';
                                                        } elseif ($completedAt >= $today) {
                                                            echo $completedAt->format('H:i');
                                                        } else {
                                                            echo $completedAt->format('d.m H:i');
                                                        }
                                                        ?>
                                                    </small>
                                                </div>
                                                <div class="xp-earned">+<?= $log->xp_earned ?></div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-transparent border-0 pt-4 px-4">
                                <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Моя статистика</h5>
                            </div>
                            <div class="card-body p-4">
                                <div class="stats-list">
                                    <div class="stat-item">
                                        <div class="stat-info">
                                            <span>Привычек сегодня</span>
                                            <strong class="stat-value"><?= $stats['habits_completed_today'] ?? 0 ?></strong>
                                        </div>
                                        <div class="stat-bar">
                                            <div class="stat-fill"
                                                 style="width: <?= min(100, ($stats['habits_completed_today'] ?? 0) * 10) ?>%"></div>
                                        </div>
                                    </div>
                                    <div class="stat-item">
                                        <div class="stat-info">
                                            <span>Всего привычек</span>
                                            <strong class="stat-value"><?= $stats['total_habits'] ?? 0 ?></strong>
                                        </div>
                                        <div class="stat-bar">
                                            <div class="stat-fill bg-success"
                                                 style="width: <?= min(100, ($stats['total_habits'] ?? 0) / 10) ?>%"></div>
                                        </div>
                                    </div>
                                    <div class="stat-item">
                                        <div class="stat-info">
                                            <span>Дней на сайте</span>
                                            <strong class="stat-value"><?= $stats['days_on_site'] ?? 0 ?></strong>
                                        </div>
                                        <div class="stat-bar">
                                            <div class="stat-fill"
                                                 style="background: #2ecc71; width: <?= min(100, ($stats['days_on_site'] ?? 0)) ?>%"></div>
                                        </div>
                                    </div>
                                    <div class="stat-item">
                                        <div class="stat-info">
                                            <span>Достижений</span>
                                            <strong class="stat-value"><?= count($earnedIds) ?></strong>
                                        </div>
                                        <div class="stat-bar">
                                            <div class="stat-fill"
                                                 style="background: #27ae60; width: <?= min(100, (count($earnedIds) / max(1, count($allAchievements))) * 100) ?>%"></div>
                                        </div>
                                    </div>
                                    <div class="stat-item">
                                        <div class="stat-info">
                                            <span>Выпито воды</span>
                                            <strong class="stat-value"><?= $waterGlasses ?? 0 ?> / 8</strong>
                                        </div>
                                        <div class="stat-bar">
                                            <div class="stat-fill bg-primary"
                                                 style="width: <?= min(100, (($waterGlasses ?? 0) / 8) * 100) ?>%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .profile-index {
        background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
        min-height: 100vh;
    }

    .profile-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .profile-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1) !important;
    }

    .avatar-wrapper {
        position: relative;
        display: inline-block;
        cursor: pointer;
    }

    .avatar-overlay {
        position: absolute;
        bottom: 5px;
        right: 5px;
        background: #27ae60;
        border-radius: 50%;
        width: 35px;
        height: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        opacity: 0;
        transition: opacity 0.3s ease;
        cursor: pointer;
    }

    .avatar-wrapper:hover .avatar-overlay {
        opacity: 1;
    }

    .stat-box-light {
        background: rgba(255, 255, 255, 0.2);
        border-radius: 12px;
        transition: all 0.3s ease;
        backdrop-filter: blur(5px);
    }

    .stat-box-light:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: scale(1.05);
    }

    .progress-level {
        background: #e9ecef;
        border-radius: 30px;
        overflow: hidden;
        height: 30px;
    }

    .progress-bar-level {
        border-radius: 30px;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        transition: width 0.5s ease;
    }

    .progress-percent {
        color: white;
        font-size: 12px;
        font-weight: bold;
        margin-right: 12px;
    }

    .streak-card {
        background: linear-gradient(135deg, #fff8e7 0%, #fff0d4 100%);
        border-left: 4px solid #ff6b35;
    }

    .streak-flame {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #ff6b35 0%, #ff4757 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        color: white;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% {
            transform: scale(1);
            box-shadow: 0 0 0 0 rgba(255, 107, 53, 0.7);
        }
        70% {
            transform: scale(1.05);
            box-shadow: 0 0 0 10px rgba(255, 107, 53, 0);
        }
        100% {
            transform: scale(1);
            box-shadow: 0 0 0 0 rgba(255, 107, 53, 0);
        }
    }

    .streak-bonus {
        background: #ff6b35;
        color: white;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
    }

    .achievements-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
    }

    .achievement-item {
        cursor: pointer;
        transition: transform 0.2s ease;
    }

    .achievement-item:hover {
        transform: translateY(-3px);
    }

    .achievement-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        transition: all 0.3s ease;
        position: relative;
    }

    .achievement-icon.earned {
        background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
        color: #856404;
        box-shadow: 0 3px 10px rgba(255, 215, 0, 0.3);
    }

    .achievement-icon.locked {
        background: #e9ecef;
        color: #adb5bd;
    }

    .water-tracker-card {
        background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
    }

    .water-progress-container {
        position: relative;
        width: 150px;
        height: 150px;
        margin: 0 auto;
    }

    .water-progress-value {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
        font-size: 28px;
        font-weight: bold;
        color: #1565c0;
    }

    .water-progress-value small {
        font-size: 14px;
    }

    .water-progress-circle svg {
        transform: rotate(-90deg);
        width: 100%;
        height: 100%;
    }

    .water-progress-bg {
        fill: none;
        stroke: #e0e0e0;
        stroke-width: 8;
    }

    .water-progress-fill {
        fill: none;
        stroke: #2196f3;
        stroke-width: 8;
        stroke-linecap: round;
        transition: stroke-dashoffset 0.5s ease;
    }

    .water-buttons {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-top: 15px;
    }

    .btn-water {
        background: linear-gradient(135deg, #2196f3 0%, #1976d2 100%);
        border: none;
        color: white;
        padding: 8px 16px;
        border-radius: 30px;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn-water:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(33, 150, 243, 0.4);
    }

    .btn-water-reset {
        background: #f5f5f5;
        border: 1px solid #ddd;
        color: #666;
        padding: 8px 16px;
        border-radius: 30px;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .btn-water-reset:hover {
        background: #e0e0e0;
    }

    .habit-item {
        background: white;
        border-radius: 12px;
        padding: 15px;
        transition: all 0.3s ease;
    }

    .habit-item:hover {
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }

    .habit-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 12px;
        flex-wrap: wrap;
        gap: 10px;
    }

    .habit-title {
        flex: 1;
    }

    .habit-title h6 {
        margin-bottom: 4px;
    }

    .habit-progress-wrapper {
        width: 100%;
    }

    .habit-progress {
        background: #e9ecef;
        border-radius: 10px;
        height: 8px;
        overflow: hidden;
        margin-bottom: 8px;
    }

    .habit-progress-bar {
        background: linear-gradient(90deg, #27ae60 0%, #2ecc71 100%);
        height: 100%;
        border-radius: 10px;
        transition: width 0.3s ease;
    }

    .habit-progress-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .btn-complete-sm {
        background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
        border: none;
        color: white;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .btn-complete-sm:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(39, 174, 96, 0.4);
    }

    .btn-completed-sm {
        background: #95a5a6;
        border: none;
        color: white;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
        cursor: not-allowed;
    }

    .xp-badge {
        background: #fff3e0;
        color: #ff9800;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
        white-space: nowrap;
    }

    .activity-item {
        padding: 10px 0;
        border-bottom: 1px solid #e9ecef;
    }

    .activity-item:last-child {
        border-bottom: none;
    }

    .xp-earned {
        font-weight: bold;
        color: #27ae60;
        font-size: 14px;
    }

    .stat-item {
        margin-bottom: 20px;
    }

    .stat-info {
        display: flex;
        justify-content: space-between;
        margin-bottom: 8px;
    }

    .stat-value {
        color: #27ae60;
        font-size: 18px;
        font-weight: bold;
    }

    .stat-bar {
        background: #e9ecef;
        border-radius: 10px;
        height: 8px;
        overflow: hidden;
    }

    .stat-fill {
        background: linear-gradient(90deg, #27ae60 0%, #2ecc71 100%);
        height: 100%;
        border-radius: 10px;
        transition: width 0.5s ease;
    }

    .level-badge {
        background: rgba(255, 255, 255, 0.25);
        border-radius: 20px;
        backdrop-filter: blur(5px);
    }

    .check-badge {
        position: absolute;
        bottom: -5px;
        right: -5px;
        background: #27ae60;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        color: white;
    }

    .chart-toggle {
        display: flex;
        gap: 8px;
        background: #f0f0f0;
        border-radius: 40px;
        padding: 4px;
    }

    .toggle-btn {
        background: transparent;
        border: none;
        padding: 6px 14px;
        border-radius: 30px;
        display: flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        transition: all 0.2s ease;
        color: #6c757d;
        font-size: 13px;
        font-weight: 500;
    }

    .toggle-btn i {
        font-size: 14px;
    }

    .toggle-label {
        font-size: 12px;
    }

    .toggle-btn:hover {
        background: rgba(0, 0, 0, 0.05);
        color: #495057;
    }

    .toggle-btn.active {
        background: #27ae60;
        color: white;
        box-shadow: 0 2px 8px rgba(39, 174, 96, 0.3);
    }

    @media (max-width: 768px) {
        .habit-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .habit-progress-info {
            flex-direction: column;
            align-items: flex-start;
        }

        .btn-complete-sm, .btn-completed-sm {
            width: 100%;
            text-align: center;
        }

        .achievements-grid {
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }

        .achievement-icon {
            width: 50px;
            height: 50px;
            font-size: 20px;
        }

        .water-progress-container {
            width: 120px;
            height: 120px;
        }

        .toggle-btn {
            padding: 4px 10px;
        }

        .toggle-label {
            display: none;
        }

        .chart-toggle {
            gap: 4px;
            padding: 3px;
        }

        .toggle-btn i {
            font-size: 12px;
        }
    }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
    $(document).ready(function () {
        toastr.options = {
            'closeButton': true,
            'progressBar': true,
            'positionClass': 'toast-top-right',
            'timeOut': 3000,
        };

        var activityLabels = <?= json_encode($last7Days) ?>;
        var activityData = <?= json_encode($habitsCountByDay) ?>;
        var waterLabels = <?= json_encode($last7Days) ?>;
        var waterData = <?= json_encode($waterByDay) ?>;
        var pieLabels = <?= json_encode(array_column($totalHabitsStats, 'name')) ?>;
        var pieData = <?= json_encode(array_column($totalHabitsStats, 'completed')) ?>;

        var activityChart = null;

        function initActivityChart(type) {
            if (activityChart) activityChart.destroy();
            var ctx = document.getElementById('activityChart').getContext('2d');
            activityChart = new Chart(ctx, {
                type: type,
                data: {
                    labels: activityLabels,
                    datasets: [{
                        label: 'Выполненные привычки',
                        data: activityData,
                        borderColor: '#28a745',
                        backgroundColor: type === 'line' ? 'rgba(40,167,69,0.1)' : '#28a745',
                        borderWidth: 2,
                        fill: type === 'line',
                        tension: 0.4,
                        pointBackgroundColor: '#28a745',
                        pointBorderColor: '#fff',
                        pointRadius: type === 'line' ? 5 : 0,
                        pointHoverRadius: type === 'line' ? 7 : 5,
                        barPercentage: 0.6,
                        borderRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {position: 'top'},
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    return context.raw + ' привычек';
                                }
                            }
                        }
                    },
                    scales: {y: {beginAtZero: true, ticks: {stepSize: 1}}}
                }
            });
        }

        var waterChart = null;

        function initWaterChart(type) {
            if (waterChart) waterChart.destroy();
            var ctx = document.getElementById('waterChart').getContext('2d');
            waterChart = new Chart(ctx, {
                type: type,
                data: {
                    labels: waterLabels,
                    datasets: [{
                        label: 'Стаканы воды',
                        data: waterData,
                        borderColor: '#2196f3',
                        backgroundColor: type === 'bar' ? 'rgba(33,150,243,0.6)' : 'rgba(33,150,243,0.1)',
                        borderWidth: 2,
                        fill: type === 'line',
                        tension: 0.4,
                        pointBackgroundColor: '#2196f3',
                        pointBorderColor: '#fff',
                        pointRadius: type === 'line' ? 4 : 0,
                        pointHoverRadius: type === 'line' ? 6 : 4,
                        barPercentage: 0.6,
                        borderRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {position: 'top'},
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    return context.raw + ' стаканов';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 8,
                            ticks: {
                                stepSize: 1,
                                callback: function (value) {
                                    return value + ' стак.';
                                }
                            }
                        }
                    }
                }
            });
        }

        var pieChart = null;

        function initPieChart(type) {
            if (pieChart) pieChart.destroy();
            var ctx = document.getElementById('habitsPieChart').getContext('2d');
            pieChart = new Chart(ctx, {
                type: type,
                data: {
                    labels: pieLabels,
                    datasets: [{
                        data: pieData,
                        backgroundColor: ['#28a745', '#20c997', '#ffc107', '#17a2b8', '#dc3545', '#6f42c1', '#fd7e14', '#e83e8c', '#007bff'],
                        borderWidth: 2,
                        borderColor: '#fff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {position: 'bottom', labels: {font: {size: 11}}},
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    return context.label + ': ' + context.raw + ' раз';
                                }
                            }
                        }
                    }
                }
            });
        }

        initActivityChart('line');
        initWaterChart('bar');
        <?php if (!empty($totalHabitsStats)): ?>initPieChart('doughnut');<?php endif; ?>

        $('.toggle-btn[data-chart="activity"]').on('click', function () {
            var type = $(this).data('type');
            $(this).addClass('active').siblings().removeClass('active');
            initActivityChart(type);
        });
        $('.toggle-btn[data-chart="water"]').on('click', function () {
            var type = $(this).data('type');
            $(this).addClass('active').siblings().removeClass('active');
            initWaterChart(type);
        });
        <?php if (!empty($totalHabitsStats)): ?>
        $('.toggle-btn[data-chart="pie"]').on('click', function () {
            var type = $(this).data('type');
            $(this).addClass('active').siblings().removeClass('active');
            initPieChart(type);
        });
        <?php endif; ?>

        var waterGlasses = <?= $waterGlasses ?? 0 ?>;

        function updateWaterDisplay(glasses) {
            var percent = Math.min(100, (glasses / 8) * 100);
            $('.water-count').text(glasses);
            $('.stat-item:last .stat-value').text(glasses + ' / 8');
            $('.stat-item:last .stat-fill').css('width', percent + '%');

            var circumference = 2 * Math.PI * 45;
            var offset = circumference - (percent / 100) * circumference;
            $('.water-progress-fill').css('stroke-dashoffset', offset);
        }

        $('.btn-water').on('click', function () {
            var add = parseInt($(this).data('add'));
            var newGlasses = Math.min(8, waterGlasses + add);
            if (newGlasses > waterGlasses) {
                waterGlasses = newGlasses;
                updateWaterDisplay(waterGlasses);
                toastr.success('Вы выпили +' + add + ' стакана воды!', 'Отлично!');

                $.ajax({
                    url: '<?= \yii\helpers\Url::to(["profile/track-water"]) ?>',
                    type: 'POST',
                    data: {glasses: add},
                    dataType: 'json',
                    success: function (response) {
                        if (response.success && response.xp_earned) {
                            toastr.info('+' + response.xp_earned + ' XP за выполнение нормы воды!', 'Бонус!');
                            setTimeout(function () {
                                location.reload();
                            }, 2000);
                        }
                    }
                });
            } else {
                toastr.warning('Вы уже выполнили норму воды на сегодня!', 'Отлично!');
            }
        });

        $('#reset-water').on('click', function () {
            if (confirm('Сбросить счётчик воды?')) {
                waterGlasses = 0;
                updateWaterDisplay(waterGlasses);
                toastr.info('Счётчик воды сброшен', 'Сброс');
                $.ajax({
                    url: '<?= \yii\helpers\Url::to(["profile/reset-water"]) ?>',
                    type: 'POST',
                    success: function () {
                    }
                });
            }
        });

        $(document).on('click', '.complete-habit-btn, .btn-complete-sm', function () {
            var btn = $(this);
            var habitId = btn.data('habit-id');

            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i>');

            $.ajax({
                url: '<?= \yii\helpers\Url::to(["profile/complete-habit"]) ?>',
                type: 'POST',
                data: {habit_id: habitId},
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        toastr.success(response.message);

                        if (response.new_achievements && response.new_achievements.length > 0) {
                            response.new_achievements.forEach(function (ach) {
                                toastr.info('🏆 ' + ach.name + '! +' + ach.xp_reward + ' XP', 'Новое достижение!', {
                                    timeOut: 5000,
                                    closeButton: true
                                });
                            });
                        }

                        setTimeout(function () {
                            location.reload();
                        }, 1500);
                    } else {
                        toastr.error(response.message);
                        btn.prop('disabled', false).html('<i class="fas fa-check me-1"></i> Выполнить');
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Ошибка:', error);
                    toastr.error('Ошибка сервера. Попробуйте позже.');
                    btn.prop('disabled', false).html('<i class="fas fa-check me-1"></i> Выполнить');
                }
            });
        });

        // Обработчик аватара
        $('#avatarBtn').on('click', function() {
            $('#avatarInput').click();
        });

        $('#avatarInput').on('change', function(e) {
            if (e.target.files && e.target.files[0]) {
                var file = e.target.files[0];
                var fileSize = file.size / 1024 / 1024;
                var fileName = file.name;
                var fileExt = fileName.split('.').pop().toLowerCase();
                
                if (fileSize > 5) {
                    toastr.error('Файл слишком большой. Максимум 5MB');
                    $(this).val('');
                    return;
                }
                
                var allowedExt = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                if (!allowedExt.includes(fileExt)) {
                    toastr.error('Разрешены только изображения (JPG, PNG, GIF, WEBP)');
                    $(this).val('');
                    return;
                }
                
                var reader = new FileReader();
                reader.onload = function(ev) {
                    $('.avatar-img').attr('src', ev.target.result);
                };
                reader.readAsDataURL(file);
                
                $('#avatar-form').submit();
            }
        });

        if (typeof bootstrap !== 'undefined') {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        }
    });
</script>