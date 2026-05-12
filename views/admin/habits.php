<?php
use yii\helpers\Html;
use yii\widgets\LinkPager;

$this->title = 'Управление привычками';
$this->params['breadcrumbs'][] = ['label' => 'Админ-панель', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="admin-habits">
    <div class="container-fluid px-4 py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h2 mb-1">
                    <i class="fas fa-check-circle text-success me-2"></i>
                    Управление привычками
                </h1>
                <p class="text-muted mb-0">Управляй системными и пользовательскими привычками</p>
            </div>
            <?= Html::a('<i class="fas fa-plus me-2"></i>Создать привычку', ['habit-create'], [
                'class' => 'btn btn-success rounded-pill px-4 py-2',
                'style' => 'background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%); border: none;'
            ]) ?>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon bg-success bg-opacity-10">
                        <i class="fas fa-list-check text-success"></i>
                    </div>
                    <div class="stat-info">
                        <span class="stat-label">Всего привычек</span>
                        <span class="stat-number"><?= $pagination->totalCount ?></span>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon bg-warning bg-opacity-10">
                        <i class="fas fa-users text-warning"></i>
                    </div>
                    <div class="stat-info">
                        <span class="stat-label">Пользовательских</span>
                        <span class="stat-number">
                            <?= \app\models\Habit::find()->where(['is_custom' => 1])->count() ?>
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon bg-info bg-opacity-10">
                        <i class="fas fa-cog text-info"></i>
                    </div>
                    <div class="stat-info">
                        <span class="stat-label">Системных</span>
                        <span class="stat-number">
                            <?= \app\models\Habit::find()->where(['is_custom' => 0])->count() ?>
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon bg-primary bg-opacity-10">
                        <i class="fas fa-chart-line text-primary"></i>
                    </div>
                    <div class="stat-info">
                        <span class="stat-label">Активных</span>
                        <span class="stat-number">
                            <?= \app\models\Habit::find()->where(['is_active' => 1])->count() ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="data-table-card">
            <div class="card-header-custom">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <i class="fas fa-table me-2 text-success"></i>
                        <span>Список привычек</span>
                    </div>
                    <div class="table-actions">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" id="habit-search" class="form-control form-control-sm" placeholder="Поиск...">
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="habit-table">
                    <thead>
                    <tr>
                        <th class="col-id">ID</th>
                        <th class="col-name">Название</th>
                        <th class="col-desc">Описание</th>
                        <th class="col-xp">XP</th>
                        <th class="col-max">Макс/день</th>
                        <th class="col-type">Тип</th>
                        <th class="col-status">Статус</th>
                        <th class="col-actions">Действия</th>
                    </tr>
                    </thead>
                    <tbody id="habit-table-body">
                    <?php foreach ($habits as $habit): ?>
                        <tr class="habit-row" data-name="<?= Html::encode($habit->name) ?>">
                            <td class="col-id">#<?= $habit->id ?></td>
                            <td class="col-name">
                                <div class="habit-name">
                                    <div class="habit-icon">
                                        <i class="<?= $habit->icon ?? 'fas fa-check-circle' ?>"></i>
                                    </div>
                                    <?= Html::encode($habit->name) ?>
                                </div>
                            </td>
                            <td class="col-desc">
                                <div class="habit-description" title="<?= Html::encode($habit->description) ?>">
                                    <?= \yii\helpers\StringHelper::truncate(Html::encode($habit->description), 50) ?>
                                </div>
                            </td>
                            <td class="col-xp">
                                <span class="xp-badge-custom">+<?= $habit->xp_reward ?></span>
                            </td>
                            <td class="col-max">
                                <span class="limit-badge"><?= $habit->max_times_per_day ?> раз</span>
                            </td>
                            <td class="col-type">
                                <?php if ($habit->is_custom): ?>
                                    <span class="type-badge custom">
                                            <i class="fas fa-user me-1"></i> Пользовательская
                                        </span>
                                <?php else: ?>
                                    <span class="type-badge system">
                                            <i class="fas fa-cog me-1"></i> Системная
                                        </span>
                                <?php endif; ?>
                            </td>
                            <td class="col-status">
                                <?php if ($habit->is_active): ?>
                                    <span class="status-badge active">
                                            <i class="fas fa-check-circle me-1"></i> Активна
                                        </span>
                                <?php else: ?>
                                    <span class="status-badge inactive">
                                            <i class="fas fa-ban me-1"></i> Отключена
                                        </span>
                                <?php endif; ?>
                            </td>
                            <td class="col-actions">
                                <?= Html::a('<i class="fas fa-edit"></i>', ['habit-edit', 'id' => $habit->id], [
                                    'class' => 'btn-action edit',
                                    'title' => 'Редактировать'
                                ]) ?>
                                <?= Html::a('<i class="fas fa-trash-alt"></i>', ['habit-delete', 'id' => $habit->id], [
                                    'class' => 'btn-action delete',
                                    'title' => 'Удалить',
                                    'data' => [
                                        'confirm' => 'Удалить привычку "' . Html::encode($habit->name) . '"? Все данные о её выполнении будут потеряны!',
                                        'method' => 'post',
                                    ],
                                ]) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="card-footer-custom">
                <div class="pagination-wrapper">
                    <?= LinkPager::widget([
                        'pagination' => $pagination,
                        'options' => ['class' => 'pagination-custom'],
                        'linkOptions' => ['class' => 'page-link-custom'],
                        'activePageCssClass' => 'active',
                        'disabledPageCssClass' => 'disabled',
                        'prevPageLabel' => '<i class="fas fa-chevron-left"></i>',
                        'nextPageLabel' => '<i class="fas fa-chevron-right"></i>',
                    ]) ?>
                </div>
                <div class="table-info">
                    <i class="fas fa-info-circle me-1"></i>
                    Всего: <strong><?= $pagination->totalCount ?></strong> привычек
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .admin-habits {
        background: linear-gradient(135deg, #f5f7fa 0%, #eef2f5 100%);
        min-height: 100vh;
    }

    .stat-card {
        background: white;
        border-radius: 20px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    .stat-icon {
        width: 55px;
        height: 55px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }
    .stat-info {
        flex: 1;
    }
    .stat-label {
        font-size: 13px;
        color: #6c757d;
        display: block;
        margin-bottom: 5px;
    }
    .stat-number {
        font-size: 28px;
        font-weight: 700;
        color: #2c3e2f;
        line-height: 1;
    }

    .data-table-card {
        background: white;
        border-radius: 24px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        overflow: hidden;
    }
    .card-header-custom {
        padding: 20px 24px;
        background: white;
        border-bottom: 1px solid #e9ecef;
    }
    .card-header-custom span {
        font-weight: 600;
        color: #2c3e2f;
    }
    .search-box {
        position: relative;
        width: 250px;
    }
    .search-box i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #adb5bd;
        font-size: 14px;
    }
    .search-box input {
        padding-left: 35px;
        border-radius: 30px;
        border: 1px solid #e9ecef;
        background: #f8f9fa;
        font-size: 14px;
    }
    .search-box input:focus {
        border-color: #27ae60;
        box-shadow: none;
        background: white;
    }

    .habit-table {
        width: 100%;
        border-collapse: collapse;
    }
    .habit-table thead {
        background: #f8f9fa;
    }
    .habit-table th {
        padding: 15px 16px;
        font-size: 13px;
        font-weight: 600;
        color: #495057;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .habit-table td {
        padding: 16px;
        border-bottom: 1px solid #e9ecef;
        vertical-align: middle;
    }
    .habit-row {
        transition: all 0.2s ease;
    }
    .habit-row:hover {
        background: #f8f9fa;
    }

    .col-id {
        width: 60px;
        font-weight: 600;
        color: #6c757d;
    }
    .col-name {
        min-width: 200px;
    }
    .habit-name {
        display: flex;
        align-items: center;
        gap: 12px;
        font-weight: 500;
        color: #2c3e2f;
    }
    .habit-icon {
        width: 36px;
        height: 36px;
        background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        color: #27ae60;
    }
    .col-desc {
        min-width: 250px;
    }
    .habit-description {
        color: #6c757d;
        font-size: 13px;
    }
    .col-xp {
        width: 80px;
    }
    .xp-badge-custom {
        background: #fff3e0;
        color: #ff9800;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
    }
    .col-max {
        width: 100px;
    }
    .limit-badge {
        background: #e9ecef;
        color: #495057;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        display: inline-block;
    }
    .col-type {
        width: 140px;
    }
    .type-badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .type-badge.system {
        background: #e3f2fd;
        color: #1976d2;
    }
    .type-badge.custom {
        background: #f3e5f5;
        color: #7b1fa2;
    }
    .col-status {
        width: 110px;
    }
    .status-badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .status-badge.active {
        background: #e8f5e9;
        color: #27ae60;
    }
    .status-badge.inactive {
        background: #ffebee;
        color: #f44336;
    }
    .col-actions {
        width: 100px;
        text-align: center;
    }
    .btn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 10px;
        margin: 0 3px;
        transition: all 0.2s ease;
        text-decoration: none;
    }
    .btn-action.edit {
        background: #e8f5e9;
        color: #27ae60;
    }
    .btn-action.edit:hover {
        background: #27ae60;
        color: white;
        transform: translateY(-2px);
    }
    .btn-action.delete {
        background: #ffebee;
        color: #f44336;
    }
    .btn-action.delete:hover {
        background: #f44336;
        color: white;
        transform: translateY(-2px);
    }

    .card-footer-custom {
        padding: 20px 24px;
        background: white;
        border-top: 1px solid #e9ecef;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }
    .pagination-custom {
        display: flex;
        gap: 5px;
        margin: 0;
        padding: 0;
        list-style: none;
    }
    .page-link-custom {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border-radius: 12px;
        background: #f8f9fa;
        color: #495057;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .page-link-custom:hover {
        background: #e8f5e9;
        color: #27ae60;
    }
    .pagination-custom .active .page-link-custom {
        background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
        color: white;
    }
    .pagination-custom .disabled .page-link-custom {
        opacity: 0.5;
        cursor: not-allowed;
    }
    .table-info {
        font-size: 13px;
        color: #6c757d;
    }

    .habit-row {
        animation: fadeInUp 0.3s ease backwards;
    }
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 1200px) {
        .col-desc {
            min-width: 180px;
        }
    }
    @media (max-width: 992px) {
        .habit-table {
            min-width: 900px;
        }
    }
    @media (max-width: 768px) {
        .stat-card {
            padding: 15px;
        }
        .stat-icon {
            width: 45px;
            height: 45px;
            font-size: 18px;
        }
        .stat-number {
            font-size: 22px;
        }
        .card-footer-custom {
            flex-direction: column;
            align-items: flex-start;
        }
        .search-box {
            width: 100%;
        }
    }
</style>

<script>
    document.getElementById('habit-search')?.addEventListener('keyup', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const rows = document.querySelectorAll('.habit-row');

        rows.forEach(row => {
            const name = row.getAttribute('data-name') || '';
            if (name.toLowerCase().includes(searchTerm)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>