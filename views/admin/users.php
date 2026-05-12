<?php
use yii\helpers\Html;
use yii\widgets\LinkPager;

$this->title = 'Управление пользователями';
$this->params['breadcrumbs'][] = ['label' => 'Админ-панель', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="admin-users">
    <div class="container-fluid px-4 py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h2 mb-1">
                    <i class="fas fa-users text-success me-2"></i>
                    Управление пользователями
                </h1>
                <p class="text-muted small mb-0">Всего пользователей: <strong><?= $pagination->totalCount ?></strong></p>
            </div>
            <div class="admin-actions">
                <div class="input-group">
                    <input type="text" class="form-control search-input" placeholder="Поиск пользователей..." id="userSearch">
                    <button class="btn btn-outline-success" type="button">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon bg-primary">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?= $pagination->totalCount ?></h3>
                        <span>Всего пользователей</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon bg-success">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?= \app\models\User::find()->where(['is_admin' => 1])->count() ?></h3>
                        <span>Администраторов</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon bg-warning">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?= number_format(\app\models\User::find()->sum('total_xp'), 0, ',', ' ') ?></h3>
                        <span>Всего XP</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon bg-info">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?= \app\models\User::find()->where(['>=', 'create_date', date('Y-m-d', strtotime('-7 days'))])->count() ?></h3>
                        <span>Новых за неделю</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="users-table-wrapper">
            <div class="table-header">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="btn-group" role="group">
                            <button class="btn-filter active" data-filter="all">Все</button>
                            <button class="btn-filter" data-filter="admin">Админы</button>
                            <button class="btn-filter" data-filter="user">Пользователи</button>
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="export-buttons">
                            <button class="btn-export" onclick="exportToCSV()">
                                <i class="fas fa-file-csv me-1"></i> CSV
                            </button>
                            <button class="btn-export" onclick="window.print()">
                                <i class="fas fa-print me-1"></i> Печать
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="users-table">
                    <thead>
                    <tr>
                        <th><input type="checkbox" id="selectAll"></th>
                        <th>ID</th>
                        <th>Пользователь</th>
                        <th>Email</th>
                        <th>Прогресс</th>
                        <th>XP</th>
                        <th>Активность</th>
                        <th>Статус</th>
                        <th>Действия</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr data-role="<?= $user->is_admin ? 'admin' : 'user' ?>">
                            <td><input type="checkbox" class="user-checkbox" value="<?= $user->id ?>"></td>
                            <td class="fw-bold text-muted">#<?= $user->id ?></td>
                            <td>
                                <div class="user-info">
                                    <img src="<?= $user->getAvatarUrl() ?>" class="user-avatar" alt="avatar">
                                    <div>
                                        <div class="user-name"><?= Html::encode($user->username) ?></div>
                                        <?php if ($user->id == Yii::$app->user->id): ?>
                                            <span class="badge badge-current">Вы</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="user-email">
                                    <i class="fas fa-envelope me-1 text-muted"></i>
                                    <?= Html::encode($user->email) ?>
                                </div>
                            </td>
                            <td>
                                <div class="progress-wrapper">
                                    <div class="progress-label">
                                        <span>Уровень <?= $user->level ?></span>
                                        <span><?= $user->current_xp ?> / <?= $user->getXpNeeded() ?> XP</span>
                                    </div>
                                    <div class="progress-bar-custom">
                                        <div class="progress-fill" style="width: <?= $user->getLevelProgress() ?>%"></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="xp-count">
                                    <i class="fas fa-star text-warning me-1"></i>
                                    <?= number_format($user->total_xp, 0, ',', ' ') ?>
                                </div>
                            </td>
                            <td>
                                <div class="activity-info">
                                    <div class="streak-info">
                                        <i class="fas fa-fire text-danger"></i>
                                        <span><?= $user->streak_days ?> дн.</span>
                                    </div>
                                    <div class="login-time">
                                        <i class="fas fa-clock text-muted"></i>
                                        <?php if ($user->last_login): ?>
                                            <?= Yii::$app->formatter->asRelativeTime($user->last_login) ?>
                                        <?php else: ?>
                                            Никогда
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <?php if ($user->is_admin): ?>
                                    <span class="role-badge admin">
                                            <i class="fas fa-shield-alt me-1"></i> Админ
                                        </span>
                                <?php else: ?>
                                    <span class="role-badge user">
                                            <i class="fas fa-user me-1"></i> Пользователь
                                        </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <?= Html::a('<i class="fas fa-eye"></i>', ['profile/view', 'id' => $user->id], [
                                        'class' => 'action-btn view',
                                        'target' => '_blank'
                                    ]) ?>
                                    <?php if ($user->id != Yii::$app->user->id): ?>
                                        <?= Html::a('<i class="fas fa-trash-alt"></i>', ['user-delete', 'id' => $user->id], [
                                            'class' => 'action-btn delete',
                                            'data' => [
                                                'confirm' => 'Удалить пользователя ' . Html::encode($user->username) . '? Все данные пользователя будут удалены безвозвратно.',
                                                'method' => 'post',
                                            ],
                                        ]) ?>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="table-footer">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <div class="bulk-actions">
                            <button class="btn-bulk" id="bulkDelete" disabled>
                                <i class="fas fa-trash-alt me-1"></i> Удалить выбранные
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6">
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
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .admin-users {
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        min-height: 100vh;
    }

    .stat-card {
        background: white;
        border-radius: 20px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }
    .stat-icon {
        width: 55px;
        height: 55px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: white;
    }
    .stat-icon.bg-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .stat-icon.bg-success { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); }
    .stat-icon.bg-warning { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
    .stat-icon.bg-info { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
    .stat-info h3 {
        font-size: 28px;
        font-weight: 700;
        margin: 0;
        color: #1a2e1f;
    }
    .stat-info span {
        font-size: 13px;
        color: #6c757d;
    }

    .users-table-wrapper {
        background: white;
        border-radius: 24px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        overflow: hidden;
    }
    .table-header {
        padding: 20px 24px;
        border-bottom: 1px solid #e9ecef;
        background: #fafafa;
    }
    .btn-filter {
        background: transparent;
        border: none;
        padding: 6px 16px;
        margin-right: 8px;
        border-radius: 30px;
        font-size: 13px;
        font-weight: 500;
        color: #6c757d;
        transition: all 0.2s ease;
    }
    .btn-filter:hover, .btn-filter.active {
        background: #27ae60;
        color: white;
    }
    .btn-export {
        background: white;
        border: 1px solid #dee2e6;
        padding: 6px 14px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 500;
        color: #495057;
        transition: all 0.2s ease;
    }
    .btn-export:hover {
        background: #f8f9fa;
        border-color: #27ae60;
        color: #27ae60;
    }

    .users-table {
        width: 100%;
        border-collapse: collapse;
    }
    .users-table th {
        padding: 16px 20px;
        background: #f8f9fa;
        font-size: 13px;
        font-weight: 600;
        color: #495057;
        border-bottom: 2px solid #e9ecef;
    }
    .users-table td {
        padding: 16px 20px;
        border-bottom: 1px solid #f0f0f0;
        vertical-align: middle;
    }
    .users-table tr:hover {
        background: #f8f9ff;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .user-avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #e9ecef;
    }
    .user-name {
        font-weight: 600;
        color: #2c3e2f;
    }
    .badge-current {
        background: #e8f5e9;
        color: #27ae60;
        font-size: 10px;
        padding: 2px 8px;
        border-radius: 20px;
    }

    .progress-wrapper {
        min-width: 180px;
    }
    .progress-label {
        display: flex;
        justify-content: space-between;
        font-size: 11px;
        margin-bottom: 5px;
        color: #6c757d;
    }
    .progress-bar-custom {
        background: #e9ecef;
        border-radius: 20px;
        height: 6px;
        overflow: hidden;
    }
    .progress-fill {
        background: linear-gradient(90deg, #27ae60 0%, #2ecc71 100%);
        height: 100%;
        border-radius: 20px;
        transition: width 0.5s ease;
    }

    .xp-count {
        font-weight: 700;
        color: #f39c12;
    }

    .activity-info {
        font-size: 13px;
    }
    .streak-info {
        margin-bottom: 4px;
    }
    .streak-info i {
        margin-right: 4px;
    }
    .login-time {
        font-size: 11px;
        color: #adb5bd;
    }

    .role-badge {
        display: inline-flex;
        align-items: center;
        padding: 5px 12px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 500;
    }
    .role-badge.admin {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    .role-badge.user {
        background: #e9ecef;
        color: #495057;
    }

    .action-buttons {
        display: flex;
        gap: 8px;
    }
    .action-btn {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        text-decoration: none;
    }
    .action-btn.view {
        background: #e8f5e9;
        color: #27ae60;
    }
    .action-btn.view:hover {
        background: #27ae60;
        color: white;
    }
    .action-btn.edit {
        background: #fff3e0;
        color: #ff9800;
    }
    .action-btn.edit:hover {
        background: #ff9800;
        color: white;
    }
    .action-btn.delete {
        background: #ffe0e0;
        color: #dc3545;
    }
    .action-btn.delete:hover {
        background: #dc3545;
        color: white;
    }

    .table-footer {
        padding: 20px 24px;
        background: #fafafa;
        border-top: 1px solid #e9ecef;
    }
    .bulk-actions {
        display: flex;
        gap: 12px;
    }
    .btn-bulk {
        background: white;
        border: 1px solid #dee2e6;
        padding: 8px 16px;
        border-radius: 30px;
        font-size: 13px;
        font-weight: 500;
        color: #495057;
        transition: all 0.2s ease;
    }
    .btn-bulk:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
    .btn-bulk:not(:disabled):hover {
        background: #dc3545;
        border-color: #dc3545;
        color: white;
    }

    .pagination-custom {
        display: flex;
        gap: 8px;
        justify-content: flex-end;
        margin: 0;
        padding: 0;
        list-style: none;
    }
    .page-link-custom {
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: white;
        border: 1px solid #e9ecef;
        color: #495057;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .page-link-custom:hover, .pagination-custom .active .page-link-custom {
        background: #27ae60;
        border-color: #27ae60;
        color: white;
    }

    .search-input {
        border-radius: 30px;
        border: 1px solid #e9ecef;
        padding: 10px 18px;
        width: 250px;
    }
    .search-input:focus {
        border-color: #27ae60;
        box-shadow: none;
    }

    @media (max-width: 768px) {
        .stat-card { padding: 15px; }
        .stat-icon { width: 45px; height: 45px; font-size: 20px; }
        .stat-info h3 { font-size: 22px; }
        .users-table th, .users-table td { padding: 12px; }
        .user-avatar { width: 32px; height: 32px; }
        .action-buttons { gap: 4px; }
        .action-btn { width: 28px; height: 28px; }
        .table-header .row { flex-direction: column; gap: 10px; }
        .search-input { width: 100%; }
        .pagination-custom { justify-content: center; margin-top: 15px; }
    }
</style>

<script>
    document.querySelectorAll('.btn-filter').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.btn-filter').forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            const filter = this.dataset.filter;
            const rows = document.querySelectorAll('.users-table tbody tr');

            rows.forEach(row => {
                if (filter === 'all') {
                    row.style.display = '';
                } else if (filter === 'admin' && row.dataset.role === 'admin') {
                    row.style.display = '';
                } else if (filter === 'user' && row.dataset.role === 'user') {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    });

    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.user-checkbox');
    const bulkDelete = document.getElementById('bulkDelete');
    const bulkExport = document.getElementById('bulkExport');

    function updateBulkButtons() {
        const checked = document.querySelectorAll('.user-checkbox:checked').length;
        bulkDelete.disabled = checked === 0;
        bulkExport.disabled = checked === 0;
    }

    if (selectAll) {
        selectAll.addEventListener('change', function() {
            checkboxes.forEach(cb => cb.checked = this.checked);
            updateBulkButtons();
        });
    }

    checkboxes.forEach(cb => {
        cb.addEventListener('change', updateBulkButtons);
    });

    function updateBulkButtons() {
        const checked = document.querySelectorAll('.user-checkbox:checked').length;
        if (bulkDelete) bulkDelete.disabled = checked === 0;
        if (bulkExport) bulkExport.disabled = checked === 0;
    }

    const searchInput = document.getElementById('userSearch');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('.users-table tbody tr');

            rows.forEach(row => {
                const name = row.querySelector('.user-name')?.innerText.toLowerCase() || '';
                const email = row.querySelector('.user-email')?.innerText.toLowerCase() || '';

                if (name.includes(searchTerm) || email.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }

    function exportToCSV() {
        const rows = [];
        const headers = ['ID', 'Username', 'Email', 'Уровень', 'Всего XP', 'Стрик', 'Статус'];
        rows.push(headers.join(','));

        document.querySelectorAll('.users-table tbody tr').forEach(row => {
            if (row.style.display !== 'none') {
                const cells = [];
                cells.push(row.querySelector('td:nth-child(2)')?.innerText || '');
                cells.push(row.querySelector('.user-name')?.innerText || '');
                cells.push(row.querySelector('.user-email')?.innerText.replace(/[^@\w\s.]/g, '').trim() || '');
                cells.push(row.querySelector('.progress-label span:first-child')?.innerText.match(/\d+/)?.[0] || '');
                cells.push(row.querySelector('.xp-count')?.innerText.replace(/[^\d]/g, '') || '');
                cells.push(row.querySelector('.streak-info span')?.innerText || '');
                cells.push(row.querySelector('.role-badge')?.innerText.trim() || '');
                rows.push(cells.join(','));
            }
        });

        const blob = new Blob([rows.join('\n')], {type: 'text/csv'});
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = 'users_export.csv';
        link.click();
    }

    window.exportToCSV = exportToCSV;
</script>