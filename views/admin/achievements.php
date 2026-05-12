<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Управление достижениями';
$this->params['breadcrumbs'][] = ['label' => 'Админ-панель', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="admin-achievements">
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <p class="text-muted mb-0">Создавай и редактируй ачивки для мотивации пользователей</p>
            </div>
            <?= Html::a('<i class="fas fa-plus me-2"></i> Создать достижение', ['achievement-create'], [
                'class' => 'btn btn-success rounded-pill px-4 py-2',
                'style' => 'background: linear-gradient(135deg, #28a745 0%, #20c997 100%); border: none;'
            ]) ?>
        </div>
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-3">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="btn-group" role="group">
                            <button class="btn btn-outline-secondary filter-btn active" data-filter="all">
                                <i class="fas fa-th-large me-1"></i> Все
                            </button>
                            <button class="btn btn-outline-secondary filter-btn" data-filter="streak">
                                <i class="fas fa-fire me-1"></i> Стрейк
                            </button>
                            <button class="btn btn-outline-secondary filter-btn" data-filter="level">
                                <i class="fas fa-level-up-alt me-1"></i> Уровень
                            </button>
                            <button class="btn btn-outline-secondary filter-btn" data-filter="total_habits">
                                <i class="fas fa-check-circle me-1"></i> Привычки
                            </button>
                            <button class="btn btn-outline-secondary filter-btn" data-filter="habit_count">
                                <i class="fas fa-redo-alt me-1"></i> Повторения
                            </button>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text" class="form-control border-start-0" id="search-achievement" placeholder="Поиск достижений...">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Карточки достижений -->
        <div class="row g-4" id="achievements-container">
            <?php
            $typeIcons = [
                'streak' => '<i class="fas fa-fire text-danger"></i>',
                'level' => '<i class="fas fa-level-up-alt text-primary"></i>',
                'total_habits' => '<i class="fas fa-check-circle text-success"></i>',
                'login_days' => '<i class="fas fa-calendar-alt text-info"></i>',
                'habit_count' => '<i class="fas fa-redo-alt text-warning"></i>',
            ];
            $typeLabels = [
                'streak' => 'Дней подряд',
                'level' => 'Уровень',
                'total_habits' => 'Всего привычек',
                'login_days' => 'Дней активности',
                'habit_count' => 'Выполнений привычки',
            ];

            foreach ($achievements as $achievement):
                $typeClass = $achievement->requirement_type;
                ?>
                <div class="col-lg-4 col-md-6 achievement-card-item" data-type="<?= $typeClass ?>" data-name="<?= strtolower($achievement->name) ?>">
                    <div class="card achievement-card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <!-- Шапка карточки -->
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="achievement-icon-wrapper">
                                    <div class="achievement-icon" style="background: <?= $achievement->sort_order <= 10 ? 'linear-gradient(135deg, #ffd700 0%, #ffed4e 100%)' : 'linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%)' ?>;">
                                        <i class="<?= $achievement->icon ?>"></i>
                                    </div>
                                </div>
                                <div class="achievement-actions">
                                    <?= Html::a('<i class="fas fa-edit"></i>', ['achievement-edit', 'id' => $achievement->id], [
                                        'class' => 'btn btn-sm btn-outline-primary rounded-circle me-1',
                                        'style' => 'width: 32px; height: 32px;'
                                    ]) ?>
                                    <?= Html::a('<i class="fas fa-trash"></i>', ['achievement-delete', 'id' => $achievement->id], [
                                        'class' => 'btn btn-sm btn-outline-danger rounded-circle',
                                        'style' => 'width: 32px; height: 32px;',
                                        'data' => [
                                            'confirm' => 'Удалить достижение "' . Html::encode($achievement->name) . '"?',
                                            'method' => 'post',
                                        ],
                                    ]) ?>
                                </div>
                            </div>

                            <!-- Название и описание -->
                            <h5 class="mb-2 fw-bold"><?= Html::encode($achievement->name) ?></h5>
                            <p class="text-muted small mb-3"><?= Html::encode($achievement->description) ?></p>

                            <!-- Информация о требовании -->
                            <div class="requirement-box mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted small">
                                    <?= $typeIcons[$typeClass] ?? '<i class="fas fa-question-circle"></i>' ?>
                                    <?= $typeLabels[$typeClass] ?? $typeClass ?>
                                </span>
                                    <span class="badge bg-light text-dark rounded-pill">
                                    <?php if ($achievement->requirement_type == 'habit_count' && $achievement->requirement_habit_id): ?>
                                        <?php $habit = \app\models\Habit::findOne($achievement->requirement_habit_id); ?>
                                        <i class="fas fa-tasks me-1"></i> <?= Html::encode($habit->name ?? 'Привычка') ?>
                                    <?php endif; ?>
                                </span>
                                </div>
                                <div class="requirement-value">
                                    <span class="display-6 fw-bold text-success"><?= $achievement->requirement_value ?></span>
                                    <span class="text-muted">
                                    <?= $typeClass == 'habit_count' ? 'раз' : ($typeClass == 'level' ? 'уровень' : ($typeClass == 'streak' ? 'дней' : 'шт')) ?>
                                </span>
                                </div>
                            </div>

                            <!-- Награда -->
                            <div class="reward-box d-flex justify-content-between align-items-center pt-2 border-top">
                                <div>
                                    <i class="fas fa-star text-warning me-1"></i>
                                    <strong>Награда</strong>
                                </div>
                                <div>
                                <span class="reward-xp">
                                    <i class="fas fa-gem text-warning me-1"></i>
                                    +<?= $achievement->xp_reward ?> XP
                                </span>
                                </div>
                                <div>
                                <span class="badge bg-success rounded-pill">
                                    <i class="fas fa-sort-numeric-down me-1"></i>
                                    Порядок: <?= $achievement->sort_order ?>
                                </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Пустое состояние -->
        <div id="empty-state" class="text-center py-5" style="display: none;">
            <div class="empty-state-icon mb-3">
                <i class="fas fa-trophy fa-4x text-muted"></i>
            </div>
            <h5 class="text-muted">Достижения не найдены</h5>
            <p class="text-muted small">Попробуйте изменить критерии поиска</p>
            <?= Html::a('<i class="fas fa-plus me-2"></i> Создать достижение', ['achievement-create'], ['class' => 'btn btn-success rounded-pill px-4 mt-2']) ?>
        </div>
    </div>
</div>

<style>
    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    .bg-gradient-success {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    }
    .bg-gradient-info {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
    }
    .bg-gradient-warning {
        background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
    }

    .achievement-card {
        transition: all 0.3s ease;
        overflow: hidden;
        position: relative;
    }
    .achievement-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1) !important;
    }
    .achievement-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #28a745, #20c997);
    }

    .achievement-icon-wrapper {
        position: relative;
    }
    .achievement-icon {
        width: 60px;
        height: 60px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        color: #856404;
        transition: all 0.3s ease;
    }
    .achievement-card:hover .achievement-icon {
        transform: scale(1.05) rotate(5deg);
    }

    .requirement-box {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 12px;
    }
    .requirement-value {
        font-size: 24px;
        font-weight: bold;
    }

    .reward-xp {
        background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%);
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: bold;
        color: #ff9800;
    }

    .filter-btn {
        border-radius: 30px;
        padding: 6px 18px;
        margin: 0 3px;
        transition: all 0.3s ease;
    }
    .filter-btn.active {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border-color: #28a745;
        color: white;
    }
    .filter-btn:not(.active):hover {
        background: #e8f5e9;
        transform: translateY(-2px);
    }

    .empty-state-icon {
        opacity: 0.5;
        animation: float 3s ease-in-out infinite;
    }
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }

    @media (max-width: 768px) {
        .btn-group {
            flex-wrap: wrap;
            margin-bottom: 10px;
        }
        .filter-btn {
            margin-bottom: 5px;
        }
        .achievement-card {
            margin-bottom: 15px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterBtns = document.querySelectorAll('.filter-btn');
        const searchInput = document.getElementById('search-achievement');
        const cards = document.querySelectorAll('.achievement-card-item');
        const emptyState = document.getElementById('empty-state');
        const container = document.getElementById('achievements-container');

        function filterCards() {
            const activeFilter = document.querySelector('.filter-btn.active').dataset.filter;
            const searchTerm = searchInput.value.toLowerCase().trim();

            let visibleCount = 0;

            cards.forEach(card => {
                const cardType = card.dataset.type;
                const cardName = card.dataset.name;

                let typeMatch = activeFilter === 'all' || cardType === activeFilter;
                let searchMatch = !searchTerm || cardName.includes(searchTerm);

                if (typeMatch && searchMatch) {
                    card.style.display = '';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            if (visibleCount === 0) {
                container.style.display = 'none';
                emptyState.style.display = 'block';
            } else {
                container.style.display = '';
                emptyState.style.display = 'none';
            }
        }

        filterBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                filterBtns.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                filterCards();
            });
        });

        searchInput.addEventListener('input', filterCards);
    });
</script>