<?php
use yii\helpers\Html;
use yii\widgets\LinkPager;

$this->title = 'Логи действий';
$this->params['breadcrumbs'][] = ['label' => 'Админ-панель', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="admin-logs">
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h1 class="h2 mb-1">
                    <i class="fas fa-history text-primary me-2"></i>
                    Логи действий
                </h1>
                <p class="text-muted mb-0">История всех действий администраторов в системе</p>
            </div>
            <div class="d-flex gap-2">
                <div class="btn-group">
                    <button class="btn btn-outline-secondary btn-sm rounded-pill filter-btn active" data-filter="all">
                        <i class="fas fa-list me-1"></i> Все
                    </button>
                    <button class="btn btn-outline-secondary btn-sm rounded-pill filter-btn" data-filter="user">
                        <i class="fas fa-user me-1"></i> Пользователи
                    </button>
                    <button class="btn btn-outline-secondary btn-sm rounded-pill filter-btn" data-filter="article">
                        <i class="fas fa-newspaper me-1"></i> Статьи
                    </button>
                    <button class="btn btn-outline-secondary btn-sm rounded-pill filter-btn" data-filter="habit">
                        <i class="fas fa-check-circle me-1"></i> Привычки
                    </button>
                    <button class="btn btn-outline-secondary btn-sm rounded-pill filter-btn" data-filter="achievement">
                        <i class="fas fa-trophy me-1"></i> Достижения
                    </button>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-icon bg-primary bg-opacity-10">
                        <i class="fas fa-history text-primary"></i>
                    </div>
                    <div class="stats-info">
                        <h3 class="mb-0"><?= number_format($pagination->totalCount) ?></h3>
                        <small class="text-muted">Всего действий</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-icon bg-success bg-opacity-10">
                        <i class="fas fa-users text-success"></i>
                    </div>
                    <div class="stats-info">
                        <h3 class="mb-0">
                            <?php
                            $uniqueAdmins = array_unique(array_column($logs, 'user_id'));
                            echo count($uniqueAdmins);
                            ?>
                        </h3>
                        <small class="text-muted">Администраторов</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-icon bg-warning bg-opacity-10">
                        <i class="fas fa-calendar-week text-warning"></i>
                    </div>
                    <div class="stats-info">
                        <h3 class="mb-0">
                            <?php
                            $today = date('Y-m-d');
                            $todayLogs = array_filter($logs, function($log) use ($today) {
                                return substr($log->created_at, 0, 10) == $today;
                            });
                            echo count($todayLogs);
                            ?>
                        </h3>
                        <small class="text-muted">Сегодня</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-icon bg-info bg-opacity-10">
                        <i class="fas fa-chart-line text-info"></i>
                    </div>
                    <div class="stats-info">
                        <h3 class="mb-0">
                            <?php
                            $lastWeek = date('Y-m-d', strtotime('-7 days'));
                            $weekLogs = array_filter($logs, function($log) use ($lastWeek) {
                                return $log->created_at >= $lastWeek;
                            });
                            echo count($weekLogs);
                            ?>
                        </h3>
                        <small class="text-muted">За неделю</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <h5 class="mb-0">
                        <i class="fas fa-table me-2 text-muted"></i>
                        Детальная история
                    </h5>
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" id="log-search" class="form-control form-control-sm" placeholder="Поиск по логам...">
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table logs-table mb-0" id="logs-table">
                        <thead>
                        <tr>
                            <th style="width: 60px">#</th>
                            <th style="width: 180px">Администратор</th>
                            <th style="width: 140px">Действие</th>
                            <th>Описание</th>
                            <th style="width: 130px">IP адрес</th>
                            <th style="width: 180px">Дата и время</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($logs as $log):
                            $actionClass = match($log->action) {
                                'create_user', 'create_habit', 'create_achievement' => 'badge-success',
                                'edit_user', 'edit_habit', 'edit_achievement' => 'badge-warning',
                                'delete_user', 'delete_habit', 'delete_achievement', 'delete_article', 'delete_comment' => 'badge-danger',
                                'toggle_article' => 'badge-info',
                                default => 'badge-secondary'
                            };

                            $actionIcon = match($log->action) {
                                'create_user', 'create_habit', 'create_achievement' => 'fa-plus-circle',
                                'edit_user', 'edit_habit', 'edit_achievement' => 'fa-edit',
                                'delete_user', 'delete_habit', 'delete_achievement', 'delete_article', 'delete_comment' => 'fa-trash-alt',
                                'toggle_article' => 'fa-toggle-on',
                                default => 'fa-terminal'
                            };
                            ?>
                            <tr class="log-row" data-action-type="<?= explode('_', $log->action)[0] ?? 'other' ?>">
                                <td class="text-muted">#<?= $log->id ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="admin-avatar">
                                            <img src="<?= $log->user->getAvatarUrl() ?>" alt="avatar">
                                        </div>
                                        <div class="ms-2">
                                            <div class="fw-semibold"><?= Html::encode($log->user->username) ?></div>
                                            <small class="text-muted">ID: <?= $log->user_id ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge <?= $actionClass ?>">
                                        <i class="fas <?= $actionIcon ?> me-1"></i>
                                        <?= Html::encode($log->action) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="log-description">
                                        <i class="fas fa-quote-left text-muted me-1" style="font-size: 10px;"></i>
                                        <?= Html::encode($log->description) ?>
                                    </div>
                                </td>
                                <td>
                                    <code class="ip-address"><?= Html::encode($log->ip_address) ?></code>
                                </td>
                                <td>
                                    <div class="time-info">
                                        <div class="date"><?= date('d.m.Y', strtotime($log->created_at)) ?></div>
                                        <div class="time"><?= date('H:i:s', strtotime($log->created_at)) ?></div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-3 pb-4 px-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div class="text-muted small">
                        <i class="fas fa-info-circle me-1"></i>
                        Показано <?= count($logs) ?> из <?= $pagination->totalCount ?> записей
                    </div>
                    <?= LinkPager::widget([
                        'pagination' => $pagination,
                        'options' => ['class' => 'pagination pagination-sm justify-content-center mb-0'],
                        'linkOptions' => ['class' => 'page-link rounded-pill mx-1'],
                        'activePageCssClass' => 'active',
                        'disabledPageCssClass' => 'disabled',
                    ]) ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .admin-logs {
        background: linear-gradient(135deg, #f5f7fa 0%, #eef2f5 100%);
        min-height: 100vh;
    }

    .stats-card {
        background: white;
        border-radius: 20px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }
    .stats-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    .stats-icon {
        width: 55px;
        height: 55px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }
    .stats-info h3 {
        font-size: 28px;
        font-weight: 700;
        color: #2c3e2f;
    }

    .search-box {
        position: relative;
    }
    .search-box i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #aaa;
        font-size: 14px;
    }
    .search-box input {
        padding-left: 35px;
        border-radius: 30px;
        border: 1px solid #e0e0e0;
        width: 250px;
        transition: all 0.3s ease;
    }
    .search-box input:focus {
        border-color: #27ae60;
        box-shadow: 0 0 0 3px rgba(39,174,96,0.1);
        outline: none;
    }

    .logs-table {
        font-size: 14px;
    }
    .logs-table thead th {
        background: #f8f9fa;
        padding: 15px;
        font-weight: 600;
        color: #495057;
        border-bottom: 2px solid #e9ecef;
    }
    .logs-table tbody td {
        padding: 15px;
        vertical-align: middle;
        border-bottom: 1px solid #f0f0f0;
    }
    .log-row {
        transition: all 0.2s ease;
    }
    .log-row:hover {
        background: #f8f9fa;
    }

    .admin-avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        overflow: hidden;
        background: #e8f5e9;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .admin-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .badge-success {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 500;
    }
    .badge-warning {
        background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);
        color: #856404;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 500;
    }
    .badge-danger {
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        color: white;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 500;
    }
    .badge-info {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        color: white;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 500;
    }
    .badge-secondary {
        background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
        color: white;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 500;
    }

    .log-description {
        color: #555;
        max-width: 350px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .ip-address {
        background: #f1f3f4;
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 12px;
        color: #27ae60;
        font-family: monospace;
    }

    .time-info {
        line-height: 1.4;
    }
    .time-info .date {
        font-weight: 500;
        color: #2c3e2f;
        font-size: 13px;
    }
    .time-info .time {
        font-size: 11px;
        color: #888;
        font-family: monospace;
    }

    .pagination .page-link {
        border-radius: 30px !important;
        margin: 0 3px;
        color: #27ae60;
        border: 1px solid #e0e0e0;
        transition: all 0.2s ease;
    }
    .pagination .page-link:hover {
        background: #27ae60;
        color: white;
        border-color: #27ae60;
    }
    .pagination .active .page-link {
        background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
        border-color: #27ae60;
        color: white;
    }

    .filter-btn {
        transition: all 0.2s ease;
    }
    .filter-btn.active {
        background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
        color: white;
        border-color: #27ae60;
    }

    .log-row {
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

    @media (max-width: 768px) {
        .stats-card {
            padding: 15px;
        }
        .stats-icon {
            width: 45px;
            height: 45px;
            font-size: 20px;
        }
        .stats-info h3 {
            font-size: 22px;
        }
        .search-box input {
            width: 100%;
        }
        .logs-table {
            font-size: 12px;
        }
        .logs-table tbody td {
            padding: 10px;
        }
        .admin-avatar {
            width: 30px;
            height: 30px;
        }
        .log-description {
            max-width: 200px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('log-search');
        const rows = document.querySelectorAll('.log-row');

        searchInput.addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        const filterBtns = document.querySelectorAll('.filter-btn');
        filterBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                filterBtns.forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                const filter = this.dataset.filter;
                rows.forEach(row => {
                    if (filter === 'all') {
                        row.style.display = '';
                    } else {
                        const actionType = row.dataset.actionType;
                        if (actionType === filter) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    }
                });
            });
        });
    });
</script>