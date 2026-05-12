<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\LinkPager;

$this->title = 'Рейтинг пользователей';

$tabTitles = [
    'all' => 'За всё время',
    'today' => 'За сегодня',
    'week' => 'За неделю',
];
?>

<div class="leaderboard-index">
    <div class="container py-4">
        <div class="text-center mb-4">
            <h1 class="display-4 fw-bold mb-3">
                <i class="fas fa-trophy text-warning me-2"></i>
                Рейтинг пользователей
            </h1>
            <p class="lead text-muted">Соревнуйся с другими участниками и становись лучшим в здоровом образе жизни!</p>
        </div>

        <div class="d-flex justify-content-center mb-4">
            <div class="btn-group" role="group">
                <?= Html::a('🏆 За всё время', ['leaderboard/index'], [
                    'class' => 'btn rounded-pill px-4 me-2 ' . ($activeTab == 'all' ? 'btn-success text-white' : 'btn-outline-success'),
                ]) ?>
                <?= Html::a('⭐ За сегодня', ['leaderboard/today'], [
                    'class' => 'btn rounded-pill px-4 me-2 ' . ($activeTab == 'today' ? 'btn-primary text-white' : 'btn-outline-primary'),
                ]) ?>
                <?= Html::a('📅 За неделю', ['leaderboard/week'], [
                    'class' => 'btn rounded-pill px-4 ' . ($activeTab == 'week' ? 'btn-warning text-white' : 'btn-outline-warning'),
                ]) ?>
            </div>
        </div>

        <div class="row text-center mb-5">
            <div class="col-12">
                <div class="podium-container">
                    <div class="row align-items-end justify-content-center">
                        <?php if (isset($topUsers[1])): ?>
                            <div class="col-3">
                                <div class="podium-item podium-2">
                                    <div class="podium-avatar mb-2">
                                        <img src="<?= $topUsers[1]->getAvatarUrl() ?>" class="rounded-circle border-3 border-silver" style="width: 80px; height: 80px; object-fit: cover;">
                                        <div class="podium-badge silver">
                                            <i class="fas fa-medal"></i> 2
                                        </div>
                                    </div>
                                    <div class="podium-base">
                                        <i class="fas fa-arrow-down"></i>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if (isset($topUsers[0])): ?>
                            <div class="col-3">
                                <div class="podium-item podium-1">
                                    <div class="podium-avatar mb-2">
                                        <div class="crown">
                                            <i class="fas fa-crown"></i>
                                        </div>
                                        <img src="<?= $topUsers[0]->getAvatarUrl() ?>" class="rounded-circle border-3 border-gold" style="width: 100px; height: 100px; object-fit: cover;">
                                        <div class="podium-badge gold">
                                            <i class="fas fa-star"></i> 1
                                        </div>
                                    </div>
                                    <div class="podium-base gold-base">
                                        <i class="fas fa-crown"></i> Чемпион
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if (isset($topUsers[2])): ?>
                            <div class="col-3">
                                <div class="podium-item podium-3">
                                    <div class="podium-avatar mb-2">
                                        <img src="<?= $topUsers[2]->getAvatarUrl() ?>" class="rounded-circle border-3 border-bronze" style="width: 70px; height: 70px; object-fit: cover;">
                                        <div class="podium-badge bronze">
                                            <i class="fas fa-medal"></i> 3
                                        </div>
                                    </div>
                                    <div class="podium-base">
                                        <i class="fas fa-arrow-down"></i>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 text-white" style="background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);">
            <div class="card-body p-3">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <div class="bg-white rounded-circle p-2">
                            <i class="fas fa-user fa-2x text-success"></i>
                        </div>
                    </div>
                    <div class="col">
                        <div class="fw-bold">Ваше место в рейтинге</div>
                        <h3 class="mb-0 fw-bold">#<?= $userRank ?></h3>
                        <small class="text-white-50">
                            <?php if ($activeTab == 'today'): ?>
                                Заработано сегодня: <strong><?= number_format($userTodayXp ?? 0, 0, ',', ' ') ?></strong> XP
                            <?php elseif ($activeTab == 'week'): ?>
                                Заработано за неделю: <strong><?= number_format($userWeekXp ?? 0, 0, ',', ' ') ?></strong> XP
                            <?php else: ?>
                                Всего XP: <strong><?= number_format(Yii::$app->user->identity->total_xp, 0, ',', ' ') ?></strong>
                            <?php endif; ?>
                        </small>
                    </div>
                    <div class="col-auto">
                        <div class="bg-white bg-opacity-25 rounded-pill px-3 py-2">
                            <i class="fas fa-star me-1"></i> Уровень <?= Yii::$app->user->identity->level ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-0 pt-4 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h5 class="mb-0">
                    <i class="fas fa-chart-line me-2"></i>
                    <?= $tabTitles[$activeTab] ?>
                </h5>
                <small class="text-muted">
                    <?php if ($activeTab == 'today'): ?>
                        * Рейтинг обновляется каждый раз при выполнении привычек
                    <?php elseif ($activeTab == 'week'): ?>
                        * Учитываются последние 7 дней
                    <?php else: ?>
                        * Общий рейтинг за всё время
                    <?php endif; ?>
                </small>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                        <tr>
                            <th style="width: 70px;">#</th>
                            <th>Пользователь</th>
                            <th>Уровень</th>
                            <th><?= $activeTab == 'today' ? 'XP сегодня' : ($activeTab == 'week' ? 'XP за неделю' : 'Всего XP') ?></th>
                            <th>Привычек</th>
                            <th>Достижений</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        $rank = $pagination->offset + 1;
                        foreach ($users as $user):
                            $isCurrentUser = $user->id == Yii::$app->user->id;
                            $xpValue = $activeTab == 'today' ? ($user->today_xp ?? 0) : ($activeTab == 'week' ? ($user->week_xp ?? 0) : $user->total_xp);
                            ?>
                            <tr class="<?= $isCurrentUser ? 'table-success' : '' ?>">
                                <td class="fw-bold">
                                    <?php if ($rank == 1): ?>
                                        <span class="badge bg-warning text-dark rounded-pill px-3">🥇 #1</span>
                                    <?php elseif ($rank == 2): ?>
                                        <span class="badge bg-secondary rounded-pill px-3">🥈 #2</span>
                                    <?php elseif ($rank == 3): ?>
                                        <span class="badge bg-orange rounded-pill px-3">🥉 #3</span>
                                    <?php else: ?>
                                        <span class="text-muted">#<?= $rank ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="<?= $user->getAvatarUrl() ?>" class="rounded-circle me-2" style="width: 32px; height: 32px; object-fit: cover;">
                                        <?= Html::a(Html::encode($user->username), ['profile/view', 'id' => $user->id], ['class' => 'text-decoration-none text-dark fw-bold']) ?>
                                        <?php if ($isCurrentUser): ?>
                                            <span class="badge bg-success ms-2">Вы</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="level-badge-mini">
                                        <i class="fas fa-star"></i> <?= $user->level ?>
                                    </span>
                                </td>
                                <td class="fw-bold text-success"><?= number_format($xpValue, 0, ',', ' ') ?></td>
                                <td><?= $user->total_habits ?? 0 ?></td>
                                <td><?= $user->total_achievements ?? 0 ?></td>
                            </tr>
                            <?php $rank++; endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-3 pb-3">
                <div class="d-flex justify-content-center">
                    <?= LinkPager::widget([
                        'pagination' => $pagination,
                        'options' => ['class' => 'pagination'],
                        'linkOptions' => ['class' => 'page-link'],
                        'activePageCssClass' => 'active',
                        'disabledPageCssClass' => 'disabled',
                    ]) ?>
                </div>
            </div>
        </div>

        <div class="row mt-4 g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center h-100">
                    <div class="card-body p-4">
                        <i class="fas fa-level-up-alt fa-3x text-success mb-3"></i>
                        <h6>Как поднять рейтинг?</h6>
                        <p class="small text-muted">Выполняй привычки ежедневно и зарабатывай XP</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center h-100">
                    <div class="card-body p-4">
                        <i class="fas fa-fire fa-3x text-warning mb-3"></i>
                        <h6>Не теряй стрик</h6>
                        <p class="small text-muted">Ежедневное выполнение привычек приносит бонусы</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center h-100">
                    <div class="card-body p-4">
                        <i class="fas fa-trophy fa-3x text-primary mb-3"></i>
                        <h6>Зарабатывай достижения</h6>
                        <p class="small text-muted">Получай ачивки и дополнительные очки опыта</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .podium-container {
        background: linear-gradient(135deg, #f5f5f5 0%, #e0e0e0 100%);
        border-radius: 30px;
        padding: 30px 20px 20px;
    }
    .podium-item {
        text-align: center;
    }
    .podium-avatar {
        position: relative;
        display: inline-block;
    }
    .crown {
        position: absolute;
        top: -15px;
        left: 50%;
        transform: translateX(-50%);
        font-size: 24px;
        color: #ffd700;
        z-index: 10;
    }
    .podium-badge {
        position: absolute;
        bottom: -10px;
        right: -10px;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        font-weight: bold;
        color: white;
        z-index: 15;
    }
    .podium-badge.gold {
        background: #ffd700;
        box-shadow: 0 0 10px rgba(255,215,0,0.5);
        color: #856404;
    }
    .podium-badge.silver {
        background: #c0c0c0;
        color: #495057;
    }
    .podium-badge.bronze {
        background: #cd7f32;
    }
    .podium-base {
        margin-top: 15px;
        padding: 15px;
        background: white;
        border-radius: 15px;
        font-weight: bold;
    }
    .podium-base.gold-base {
        background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
        color: #856404;
    }
    .border-gold {
        border: 3px solid #ffd700 !important;
    }
    .border-silver {
        border: 3px solid #c0c0c0 !important;
    }
    .border-bronze {
        border: 3px solid #cd7f32 !important;
    }
    .bg-orange {
        background: #cd7f32 !important;
        color: white;
    }
    .table-success {
        background: #e8f5e9 !important;
    }
    .level-badge-mini {
        background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
        padding: 3px 8px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: bold;
        color: #856404;
        display: inline-block;
    }
    @media (max-width: 768px) {
        .podium-badge {
            width: 26px;
            height: 26px;
            font-size: 10px;
            bottom: -8px;
            right: -8px;
        }
        .podium-container {
            padding: 20px 10px 15px;
        }
        .podium-base {
            padding: 10px;
            font-size: 12px;
        }
        .btn-group {
            flex-wrap: wrap;
            justify-content: center;
        }
        .btn-group .btn {
            margin-bottom: 8px;
        }
    }
</style>