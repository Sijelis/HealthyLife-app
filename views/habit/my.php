<?php
use yii\helpers\Html;

$this->title = 'Мои привычки';
?>

<div class="habit-my">
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="display-5 fw-bold mb-2">
                    <i class="fas fa-list-check text-success me-2"></i>
                    Мои привычки
                </h1>
                <p class="lead text-muted">Управляй своими персональными привычками</p>
            </div>
            <?= Html::a('<i class="fas fa-plus me-1"></i> Создать привычку', ['create'], ['class' => 'btn btn-success rounded-pill px-4']) ?>
        </div>

        <?php if (empty($habits)): ?>
            <div class="card border-0 shadow-sm text-center p-5">
                <i class="fas fa-clipboard-list fa-4x text-muted mb-3"></i>
                <h4>У вас пока нет своих привычек</h4>
                <p class="text-muted">Создайте свою первую привычку для отслеживания!</p>
                <?= Html::a('Создать привычку', ['create'], ['class' => 'btn btn-success rounded-pill px-4']) ?>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($habits as $habit): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card habit-card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <div>
                                        <h5 class="card-title mb-0"><?= Html::encode($habit->name) ?></h5>
                                        <small class="text-muted">+<?= $habit->xp_reward ?> XP</small>
                                    </div>
                                </div>

                                <p class="card-text text-muted small"><?= Html::encode($habit->description) ?></p>

                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <small class="text-muted">
                                        <i class="fas fa-redo-alt me-1"></i>
                                        до <?= $habit->max_times_per_day ?> раз/день
                                    </small>
                                    <div>
                                        <?= Html::a('<i class="fas fa-edit"></i>', ['update', 'id' => $habit->id], ['class' => 'btn btn-sm btn-outline-primary me-1']) ?>
                                        <?= Html::a('<i class="fas fa-trash"></i>', ['delete', 'id' => $habit->id], [
                                            'class' => 'btn btn-sm btn-outline-danger',
                                            'data' => [
                                                'confirm' => 'Удалить привычку?',
                                                'method' => 'post',
                                            ],
                                        ]) ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .habit-card {
        transition: transform 0.3s ease;
    }
    .habit-card:hover {
        transform: translateY(-5px);
    }
</style>