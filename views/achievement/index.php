<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Мои достижения';
?>

<div class="achievement-page">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h1 class="display-4 fw-bold mb-3">
                <i class="fas fa-trophy text-warning me-2"></i>
                Мои достижения
            </h1>
            <p class="lead text-muted">
                Собирай ачивки, выполняй задания и повышай свой уровень
            </p>
            <div class="progress-wrapper mx-auto" style="max-width: 400px;">
                <div class="stats-summary">
                    <span class="badge bg-success rounded-pill px-3 py-2">
                        <i class="fas fa-star me-1"></i>
                        Получено: <?= count($earnedIds) ?> / <?= count($allAchievements) ?>
                    </span>
                </div>
            </div>
        </div>

        <div class="filter-bar mb-4">
            <div class="btn-group flex-wrap justify-content-center">
                <button class="btn btn-outline-primary filter-btn active" data-filter="all">
                    <i class="fas fa-th-large me-1"></i> Все
                </button>
                <button class="btn btn-outline-success filter-btn" data-filter="earned">
                    <i class="fas fa-check-circle me-1"></i> Полученные
                </button>
                <button class="btn btn-outline-secondary filter-btn" data-filter="locked">
                    <i class="fas fa-lock me-1"></i> Закрытые
                </button>
            </div>
        </div>

        <div class="achievements-grid">
            <div class="row g-4">
                <?php foreach ($allAchievements as $achievement):
                    $isEarned = in_array($achievement->id, $earnedIds);
                    $currentProgress = 0;
                    $maxProgress = $achievement->requirement_value;

                    switch ($achievement->requirement_type) {
                        case 'streak':
                            $currentProgress = min($progress['streak'], $maxProgress);
                            break;
                        case 'level':
                            $currentProgress = min($progress['level'], $maxProgress);
                            break;
                        case 'total_habits':
                            $currentProgress = min($progress['total_habits'], $maxProgress);
                            break;
                        case 'login_days':
                            $currentProgress = min($progress['login_days'], $maxProgress);
                            break;
                        case 'habit_count':
                            if ($achievement->requirement_habit_id) {
                                $currentProgress = min(
                                    $progress['habit_counts'][$achievement->requirement_habit_id] ?? 0,
                                    $maxProgress
                                );
                            }
                            break;
                    }

                    $progressPercent = $maxProgress > 0 ? ($currentProgress / $maxProgress) * 100 : 0;
                    ?>
                    <div class="col-lg-4 col-md-6 achievement-col" data-status="<?= $isEarned ? 'earned' : 'locked' ?>">
                        <div class="card achievement-card <?= $isEarned ? 'earned' : 'locked' ?> h-100 border-0 shadow-sm">
                            <div class="card-body text-center p-4">
                                <div class="achievement-icon-wrapper mb-3">
                                    <div class="achievement-icon <?= $isEarned ? 'earned-icon' : 'locked-icon' ?>">
                                        <i class="<?= $achievement->icon ?>"></i>
                                    </div>
                                    <?php if (!$isEarned): ?>
                                        <div class="lock-overlay">
                                            <i class="fas fa-lock"></i>
                                        </div>
                                    <?php else: ?>
                                        <div class="check-overlay">
                                            <i class="fas fa-check-circle"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <h5 class="mb-2"><?= Html::encode($achievement->name) ?></h5>

                                <p class="text-muted small mb-3"><?= Html::encode($achievement->description) ?></p>

                                <div class="reward-badge mb-3">
                                    <span class="badge bg-warning text-dark">
                                        <i class="fas fa-star me-1"></i> +<?= $achievement->xp_reward ?> XP
                                    </span>
                                </div>

                                <?php if (!$isEarned): ?>
                                    <div class="progress-wrapper mt-auto">
                                        <div class="d-flex justify-content-between small mb-1">
                                            <span class="text-muted">Прогресс</span>
                                            <span class="text-muted"><?= $currentProgress ?> / <?= $maxProgress ?></span>
                                        </div>
                                        <div class="progress" style="height: 8px;">
                                            <div class="progress-bar progress-bar-striped"
                                                 style="width: <?= $progressPercent ?>%"></div>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="earned-date">
                                        <small class="text-success">
                                            <i class="fas fa-calendar-check me-1"></i>
                                            Получено
                                        </small>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="stats-section mt-5">
            <h3 class="text-center mb-4">
                <i class="fas fa-chart-simple me-2"></i>
                Твоя статистика
            </h3>
            <div class="row g-4">
                <div class="col-md-3 col-6">
                    <div class="stat-card text-center p-3">
                        <i class="fas fa-fire fa-2x text-danger mb-2"></i>
                        <h4 class="mb-0"><?= $progress['streak'] ?></h4>
                        <small class="text-muted">Дней стрейк</small>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card text-center p-3">
                        <i class="fas fa-level-up-alt fa-2x text-primary mb-2"></i>
                        <h4 class="mb-0"><?= $progress['level'] ?></h4>
                        <small class="text-muted">Уровень</small>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card text-center p-3">
                        <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                        <h4 class="mb-0"><?= number_format($progress['total_habits'], 0, ',', ' ') ?></h4>
                        <small class="text-muted">Выполнено привычек</small>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card text-center p-3">
                        <i class="fas fa-calendar-alt fa-2x text-info mb-2"></i>
                        <h4 class="mb-0"><?= $progress['login_days'] ?></h4>
                        <small class="text-muted">Дней на сайте</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .achievement-page {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        min-height: 100vh;
    }

    .achievement-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        cursor: pointer;
        overflow: hidden;
    }
    .achievement-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1) !important;
    }
    .achievement-card.earned {
        background: linear-gradient(135deg, #fff 0%, #f0fff4 100%);
        border-left: 4px solid #28a745 !important;
    }
    .achievement-card.locked {
        opacity: 0.8;
    }

    .achievement-icon-wrapper {
        position: relative;
        display: inline-block;
    }
    .achievement-icon {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 40px;
        transition: all 0.3s ease;
    }
    .earned-icon {
        background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
        color: #856404;
        box-shadow: 0 5px 20px rgba(255,215,0,0.3);
    }
    .locked-icon {
        background: #e9ecef;
        color: #adb5bd;
    }
    .lock-overlay, .check-overlay {
        position: absolute;
        bottom: -5px;
        right: -5px;
        background: white;
        border-radius: 50%;
        width: 28px;
        height: 28px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .lock-overlay {
        color: #6c757d;
    }
    .check-overlay {
        color: #28a745;
        font-size: 18px;
    }

    .filter-btn {
        border-radius: 30px;
        margin: 0 5px;
        padding: 8px 20px;
        transition: all 0.3s ease;
    }
    .filter-btn.active {
        background: #28a745;
        border-color: #28a745;
        color: white;
    }
    .filter-btn:not(.active):hover {
        background: #e9ecef;
        transform: translateY(-2px);
    }

    .stat-card {
        background: white;
        border-radius: 15px;
        transition: all 0.3s ease;
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    @media (max-width: 768px) {
        .filter-btn {
            padding: 5px 12px;
            font-size: 12px;
        }
    }
</style>

<script>
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            const filter = this.dataset.filter;
            const cards = document.querySelectorAll('.achievement-col');

            cards.forEach(card => {
                if (filter === 'all') {
                    card.style.display = '';
                } else if (filter === 'earned') {
                    card.style.display = card.dataset.status === 'earned' ? '' : 'none';
                } else if (filter === 'locked') {
                    card.style.display = card.dataset.status === 'locked' ? '' : 'none';
                }
            });
        });
    });
</script>