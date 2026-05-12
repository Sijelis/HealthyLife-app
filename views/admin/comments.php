<?php
use yii\helpers\Html;
use yii\widgets\LinkPager;

$this->title = 'Управление комментариями';
$this->params['breadcrumbs'][] = ['label' => 'Админ-панель', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="admin-comments">
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div class="d-flex gap-2">
                <div class="btn-group">
                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3" id="refreshBtn">
                        <i class="fas fa-sync-alt me-1"></i> Обновить
                    </button>
                    <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-3" id="deleteAllBtn" style="display: none;">
                        <i class="fas fa-trash-alt me-1"></i> Удалить выбранные
                    </button>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon bg-primary">
                        <i class="fas fa-comments"></i>
                    </div>
                    <div class="stat-info">
                        <h3 class="mb-0"><?= number_format($pagination->totalCount) ?></h3>
                        <span class="text-muted">Всего комментариев</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon bg-success">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <div class="stat-info">
                        <h3 class="mb-0"><?= number_format(count(array_unique(array_column($comments, 'user_id')))) ?></h3>
                        <span class="text-muted">Авторов</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon bg-info">
                        <i class="fas fa-newspaper"></i>
                    </div>
                    <div class="stat-info">
                        <h3 class="mb-0"><?= number_format(count(array_unique(array_column($comments, 'article_id')))) ?></h3>
                        <span class="text-muted">Статей с комментариями</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon bg-warning">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="stat-info">
                        <h3 class="mb-0"><?= date('d.m.Y') ?></h3>
                        <span class="text-muted">Актуально на сегодня</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <h5 class="mb-0">
                        <i class="fas fa-list me-2 text-primary"></i>
                        Список комментариев
                    </h5>
                    <div class="d-flex gap-2">
                        <div class="input-group" style="width: 250px;">
                            <span class="input-group-text bg-transparent border-end-0">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text" class="form-control border-start-0" id="searchComment" placeholder="Поиск комментариев...">
                        </div>
                        <select class="form-select" id="filterArticle" style="width: 150px;">
                            <option value="">Все статьи</option>
                            <?php
                            $articles = \app\models\Article::find()->select(['id', 'name'])->all();
                            foreach ($articles as $article): ?>
                                <option value="<?= $article->id ?>"><?= Html::encode(mb_substr($article->name, 0, 30)) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table comments-table mb-0" id="commentsTable">
                        <thead class="table-light">
                        <tr>
                            <th style="width: 40px;">
                                <input type="checkbox" id="selectAll" class="form-check-input">
                            </th>
                            <th style="width: 60px;">ID</th>
                            <th>Пользователь</th>
                            <th>Статья</th>
                            <th>Комментарий</th>
                            <th style="width: 160px;">Дата</th>
                            <th style="width: 120px;">Действия</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($comments as $comment): ?>
                            <tr class="comment-row" data-id="<?= $comment->id ?>" data-article-id="<?= $comment->article_id ?>">
                                <td>
                                    <input type="checkbox" class="form-check-input comment-checkbox" data-id="<?= $comment->id ?>">
                                </td>
                                <td class="fw-bold text-muted">#<?= $comment->id ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="<?= $comment->user->getAvatarUrl() ?>" class="rounded-circle me-2" style="width: 32px; height: 32px; object-fit: cover;">
                                        <div>
                                            <div class="fw-bold"><?= Html::encode($comment->user->username) ?></div>
                                            <small class="text-muted">Уровень <?= $comment->user->level ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?= Html::a(
                                        '<i class="fas fa-newspaper me-1"></i> ' . Html::encode(mb_substr($comment->article->name, 0, 40)),
                                        ['/article/view', 'id' => $comment->article_id],
                                        ['target' => '_blank', 'class' => 'text-decoration-none']
                                    ) ?>
                                </td>
                                <td class="comment-content-cell">
                                    <div class="comment-preview">
                                        <i class="fas fa-quote-left text-muted me-1" style="font-size: 10px;"></i>
                                        <?= Html::encode(mb_substr($comment->content, 0, 80)) ?>
                                        <?php if (mb_strlen($comment->content) > 80): ?>
                                            <a href="#" class="expand-comment text-muted ms-1" data-id="<?= $comment->id ?>">
                                                <i class="fas fa-ellipsis-h"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                    <div class="comment-full mt-2 p-2 bg-light rounded" id="full-comment-<?= $comment->id ?>" style="display: none;">
                                        <i class="fas fa-quote-left text-muted me-1"></i>
                                        <?= nl2br(Html::encode($comment->content)) ?>
                                        <div class="mt-2">
                                            <a href="#" class="collapse-comment text-muted small" data-id="<?= $comment->id ?>">
                                                <i class="fas fa-chevron-up me-1"></i> Свернуть
                                            </a>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <small class="text-muted">
                                            <i class="far fa-calendar-alt me-1"></i>
                                            <?= Yii::$app->formatter->asDate($comment->created_at) ?>
                                        </small>
                                        <small class="text-muted">
                                            <i class="far fa-clock me-1"></i>
                                            <?= Yii::$app->formatter->asTime($comment->created_at) ?>
                                        </small>
                                    </div>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <?= Html::a('<i class="fas fa-eye"></i>', ['/article/view', 'id' => $comment->article_id, '_fragment' => 'comment-' . $comment->id], [
                                            'class' => 'btn btn-sm btn-outline-info',
                                            'target' => '_blank',
                                            'title' => 'Просмотреть в статье'
                                        ]) ?>
                                        <?= Html::a('<i class="fas fa-trash-alt"></i>', ['comment-delete', 'id' => $comment->id], [
                                            'class' => 'btn btn-sm btn-outline-danger',
                                            'data' => [
                                                'confirm' => 'Удалить комментарий пользователя ' . Html::encode($comment->user->username) . '?',
                                                'method' => 'post',
                                            ],
                                            'title' => 'Удалить комментарий'
                                        ]) ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-3 pb-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div class="text-muted small">
                        <i class="fas fa-info-circle me-1"></i>
                        Показано <?= count($comments) ?> из <?= $pagination->totalCount ?> комментариев
                    </div>
                    <?= LinkPager::widget([
                        'pagination' => $pagination,
                        'options' => ['class' => 'pagination pagination-sm justify-content-center m-0'],
                        'linkOptions' => ['class' => 'page-link'],
                        'activePageCssClass' => 'active',
                        'disabledPageCssClass' => 'disabled',
                    ]) ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .admin-comments {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        min-height: 100vh;
    }

    .stat-card {
        background: white;
        border-radius: 16px;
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
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 24px;
    }
    .stat-info h3 {
        font-size: 28px;
        font-weight: 700;
    }
    .stat-info span {
        font-size: 13px;
    }

    .comments-table {
        font-size: 14px;
    }
    .comments-table thead th {
        font-weight: 600;
        color: #495057;
        border-bottom: 2px solid #dee2e6;
        padding: 12px 16px;
    }
    .comments-table tbody td {
        padding: 16px;
        vertical-align: middle;
        border-bottom: 1px solid #f0f0f0;
    }
    .comment-row {
        transition: all 0.2s ease;
    }
    .comment-row:hover {
        background: #f8f9fa;
    }
    .comment-content-cell {
        max-width: 300px;
    }
    .comment-preview {
        color: #6c757d;
        line-height: 1.4;
    }
    .comment-full {
        font-size: 13px;
        line-height: 1.5;
        max-height: 200px;
        overflow-y: auto;
    }
    .expand-comment, .collapse-comment {
        text-decoration: none;
        font-size: 12px;
    }
    .expand-comment:hover, .collapse-comment:hover {
        color: #28a745 !important;
    }

    .form-check-input:checked {
        background-color: #28a745;
        border-color: #28a745;
    }

    .btn-group .btn {
        padding: 5px 10px;
        transition: all 0.2s ease;
    }
    .btn-group .btn:hover {
        transform: translateY(-1px);
    }
    .btn-outline-info:hover {
        background: #0dcaf0;
        border-color: #0dcaf0;
    }
    .btn-outline-danger:hover {
        background: #dc3545;
        border-color: #dc3545;
    }

    @keyframes fadeOut {
        to {
            opacity: 0;
            transform: translateX(20px);
        }
    }
    .comment-row.deleting {
        animation: fadeOut 0.3s ease forwards;
    }

    @media (max-width: 768px) {
        .stat-card {
            padding: 15px;
        }
        .stat-icon {
            width: 45px;
            height: 45px;
            font-size: 20px;
        }
        .stat-info h3 {
            font-size: 22px;
        }
        .comments-table {
            font-size: 12px;
        }
        .comment-content-cell {
            max-width: 200px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.expand-comment').forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                var id = this.dataset.id;
                var preview = this.closest('.comment-preview');
                var full = document.getElementById('full-comment-' + id);
                preview.style.display = 'none';
                full.style.display = 'block';
            });
        });

        document.querySelectorAll('.collapse-comment').forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                var id = this.dataset.id;
                var preview = this.closest('.comment-full').previousElementSibling;
                var full = this.closest('.comment-full');
                preview.style.display = 'block';
                full.style.display = 'none';
            });
        });

        var selectAll = document.getElementById('selectAll');
        if (selectAll) {
            selectAll.addEventListener('change', function() {
                var checkboxes = document.querySelectorAll('.comment-checkbox');
                checkboxes.forEach(function(cb) {
                    cb.checked = selectAll.checked;
                });
                updateDeleteAllButton();
            });
        }

        function updateDeleteAllButton() {
            var checked = document.querySelectorAll('.comment-checkbox:checked').length;
            var deleteBtn = document.getElementById('deleteAllBtn');
            if (deleteBtn) {
                deleteBtn.style.display = checked > 0 ? 'inline-block' : 'none';
                deleteBtn.textContent = checked > 0 ? '🗑️ Удалить выбранные (' + checked + ')' : '🗑️ Удалить выбранные';
            }
        }

        document.querySelectorAll('.comment-checkbox').forEach(function(cb) {
            cb.addEventListener('change', updateDeleteAllButton);
        });

        var searchInput = document.getElementById('searchComment');
        if (searchInput) {
            searchInput.addEventListener('keyup', function() {
                var searchText = this.value.toLowerCase();
                var rows = document.querySelectorAll('.comment-row');
                rows.forEach(function(row) {
                    var text = row.innerText.toLowerCase();
                    if (text.includes(searchText)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        }
        var filterArticle = document.getElementById('filterArticle');
        if (filterArticle) {
            filterArticle.addEventListener('change', function() {
                var articleId = this.value;
                var rows = document.querySelectorAll('.comment-row');
                rows.forEach(function(row) {
                    if (articleId === '' || row.dataset.articleId == articleId) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        }

        var refreshBtn = document.getElementById('refreshBtn');
        if (refreshBtn) {
            refreshBtn.addEventListener('click', function() {
                location.reload();
            });
        }

        var deleteAllBtn = document.getElementById('deleteAllBtn');
        if (deleteAllBtn) {
            deleteAllBtn.addEventListener('click', function() {
                var checked = document.querySelectorAll('.comment-checkbox:checked');
                if (checked.length === 0) return;

                if (confirm('Удалить ' + checked.length + ' комментариев?')) {
                    var ids = [];
                    checked.forEach(function(cb) {
                        ids.push(cb.dataset.id);
                    });

                    fetch('<?= \yii\helpers\Url::to(["admin/comments-bulk-delete"]) ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-Token': '<?= Yii::$app->request->csrfToken ?>'
                        },
                        body: JSON.stringify({ids: ids})
                    }).then(function(response) {
                        return response.json();
                    }).then(function(data) {
                        if (data.success) {
                            location.reload();
                        } else {
                            alert('Ошибка при удалении');
                        }
                    });
                }
            });
        }
    });
</script>