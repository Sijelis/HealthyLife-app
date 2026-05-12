<?php
use yii\helpers\Html;
use yii\widgets\LinkPager;

$this->title = 'Управление статьями';
$this->params['breadcrumbs'][] = ['label' => 'Админ-панель', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="admin-articles">
    <div class="container-fluid py-4">
        <!-- Заголовок -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h1 class="h2 mb-1">
                    <i class="fas fa-newspaper text-primary me-2"></i>
                    Управление статьями
                </h1>
                <p class="text-muted mb-0">Управляйте всеми статьями на платформе</p>
            </div>
            <?= Html::a('<i class="fas fa-plus-circle me-2"></i> Создать статью', ['/article/create'], [
                'class' => 'btn btn-create rounded-pill px-4'
            ]) ?>
        </div>

        <!-- Карточка со статьями -->
        <div class="card border-0 shadow-lg">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h5 class="mb-0">
                            <i class="fas fa-list me-2 text-primary"></i>
                            Список статей
                        </h5>
                    </div>
                    <div class="col-auto">
                        <span class="badge bg-primary rounded-pill px-3 py-2">
                            <i class="fas fa-newspaper me-1"></i> Всего: <?= $pagination->totalCount ?>
                        </span>
                    </div>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table articles-table mb-0">
                        <thead>
                        <tr>
                            <th style="width: 60px">ID</th>
                            <th style="width: 70px">Изображение</th>
                            <th>Название</th>
                            <th>Автор</th>
                            <th>Просмотры</th>
                            <th>Лайки</th>
                            <th>Комментарии</th>
                            <th>Дата</th>
                            <th>Статус</th>
                            <th style="width: 160px">Действия</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($articles as $article): ?>
                            <tr class="article-row">
                                <td class="fw-bold text-muted">#<?= $article->id ?></td>
                                <td>
                                    <?php if ($article->image): ?>
                                        <div class="article-image-wrapper">
                                            <img src="<?= $article->getImageUrl() ?>" class="article-image" alt="<?= Html::encode($article->name) ?>">
                                            <div class="image-overlay">
                                                <i class="fas fa-image"></i>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <div class="article-image-placeholder">
                                            <i class="fas fa-newspaper"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="article-title">
                                        <?= Html::a(Html::encode($article->name), ['/article/view', 'id' => $article->id], [
                                            'class' => 'text-decoration-none fw-semibold',
                                            'target' => '_blank'
                                        ]) ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="article-author">
                                        <div class="author-avatar">
                                            <img src="<?= $article->user->getAvatarUrl() ?>" class="author-img" alt="<?= Html::encode($article->user->username) ?>">
                                        </div>
                                        <span><?= Html::encode($article->user->username) ?></span>
                                    </div>
                                </td>
                                <td>
                                    <div class="stat-badge stat-views">
                                        <i class="fas fa-eye"></i>
                                        <span><?= number_format($article->views_count, 0, ',', ' ') ?></span>
                                    </div>
                                </td>
                                <td>
                                    <div class="stat-badge stat-likes">
                                        <i class="fas fa-heart text-danger"></i>
                                        <span><?= number_format($article->likes_count, 0, ',', ' ') ?></span>
                                    </div>
                                </td>
                                <td>
                                    <div class="stat-badge stat-comments">
                                        <i class="fas fa-comment"></i>
                                        <span><?= number_format($article->comments_count, 0, ',', ' ') ?></span>
                                    </div>
                                </td>
                                <td>
                                    <div class="article-date">
                                        <i class="far fa-calendar-alt me-1 text-muted"></i>
                                        <?= Yii::$app->formatter->asDate($article->created_at, 'dd.MM.yyyy') ?>
                                        <div class="time small text-muted"><?= Yii::$app->formatter->asTime($article->created_at, 'HH:mm') ?></div>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($article->status == 1): ?>
                                        <span class="status-badge status-published">
                                            <i class="fas fa-check-circle me-1"></i> Опубликована
                                        </span>
                                    <?php else: ?>
                                        <span class="status-badge status-hidden">
                                            <i class="fas fa-eye-slash me-1"></i> Скрыта
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <?= Html::a('<i class="fas fa-eye"></i>', ['/article/view', 'id' => $article->id], [
                                            'class' => 'btn-action btn-view',
                                            'target' => '_blank',
                                            'title' => 'Просмотр'
                                        ]) ?>
                                        <?= Html::a('<i class="fas fa-edit"></i>', ['/article/update', 'id' => $article->id], [
                                            'class' => 'btn-action btn-edit',
                                            'title' => 'Редактировать'
                                        ]) ?>
                                        <?= Html::a('<i class="fas ' . ($article->status == 1 ? 'fa-eye-slash' : 'fa-eye') . '"></i>', ['article-toggle', 'id' => $article->id], [
                                            'class' => 'btn-action btn-toggle',
                                            'title' => $article->status == 1 ? 'Скрыть' : 'Опубликовать'
                                        ]) ?>
                                        <?= Html::a('<i class="fas fa-trash-alt"></i>', ['article-delete', 'id' => $article->id], [
                                            'class' => 'btn-action btn-delete',
                                            'title' => 'Удалить',
                                            'data' => [
                                                'confirm' => 'Удалить статью "' . Html::encode($article->name) . '"? Это действие нельзя отменить!',
                                                'method' => 'post',
                                            ],
                                        ]) ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card-footer bg-transparent border-0 pt-3 pb-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div class="text-muted small">
                        <i class="fas fa-info-circle me-1"></i>
                        Показано записей: <?= count($articles) ?> из <?= $pagination->totalCount ?>
                    </div>
                    <?= LinkPager::widget([
                        'pagination' => $pagination,
                        'options' => ['class' => 'pagination custom-pagination mb-0'],
                        'linkOptions' => ['class' => 'page-link'],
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

<style>
    .admin-articles {
        background: linear-gradient(135deg, #f5f7fa 0%, #eef2f5 100%);
        min-height: 100vh;
    }

    /* Кнопка создания */
    .btn-create {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border: none;
        color: white;
        font-weight: 500;
        padding: 8px 24px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(40,167,69,0.2);
    }
    .btn-create:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(40,167,69,0.3);
        color: white;
    }

    /* Таблица */
    .articles-table {
        border-collapse: separate;
        border-spacing: 0;
    }
    .articles-table thead th {
        background: #f8f9fa;
        color: #495057;
        font-weight: 600;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 16px 12px;
        border-bottom: 2px solid #e9ecef;
    }
    .articles-table tbody td {
        padding: 16px 12px;
        vertical-align: middle;
        border-bottom: 1px solid #f0f0f0;
    }
    .article-row {
        transition: all 0.2s ease;
        background: white;
    }
    .article-row:hover {
        background: #f8f9fa;
        transform: scale(1.01);
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    /* Изображение статьи */
    .article-image-wrapper {
        position: relative;
        width: 50px;
        height: 50px;
        border-radius: 12px;
        overflow: hidden;
        cursor: pointer;
    }
    .article-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    .article-image-wrapper:hover .article-image {
        transform: scale(1.1);
    }
    .image-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
        color: white;
    }
    .article-image-wrapper:hover .image-overlay {
        opacity: 1;
    }
    .article-image-placeholder {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #adb5bd;
        font-size: 20px;
    }

    /* Автор */
    .article-author {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .author-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        overflow: hidden;
        background: #e9ecef;
        border: 2px solid #fff;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .author-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Статистика */
    .stat-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 500;
    }
    .stat-views {
        background: #e3f2fd;
        color: #1976d2;
    }
    .stat-likes {
        background: #ffebee;
        color: #c62828;
    }
    .stat-comments {
        background: #e8f5e9;
        color: #2e7d32;
    }

    /* Дата */
    .article-date {
        font-size: 13px;
    }
    .article-date .time {
        font-size: 11px;
        margin-top: 2px;
    }

    /* Статус */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
    }
    .status-published {
        background: #e8f5e9;
        color: #2e7d32;
    }
    .status-hidden {
        background: #ffebee;
        color: #c62828;
    }

    /* Кнопки действий */
    .action-buttons {
        display: flex;
        gap: 6px;
    }
    .btn-action {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        text-decoration: none;
    }
    .btn-view {
        background: #e3f2fd;
        color: #1976d2;
    }
    .btn-view:hover {
        background: #1976d2;
        color: white;
        transform: translateY(-2px);
    }
    .btn-edit {
        background: #fff3e0;
        color: #f57c00;
    }
    .btn-edit:hover {
        background: #f57c00;
        color: white;
        transform: translateY(-2px);
    }
    .btn-toggle {
        background: #e8eaf6;
        color: #3f51b5;
    }
    .btn-toggle:hover {
        background: #3f51b5;
        color: white;
        transform: translateY(-2px);
    }
    .btn-delete {
        background: #ffebee;
        color: #c62828;
    }
    .btn-delete:hover {
        background: #c62828;
        color: white;
        transform: translateY(-2px);
    }

    /* Пагинация */
    .custom-pagination .page-link {
        border: none;
        margin: 0 3px;
        border-radius: 10px;
        color: #495057;
        background: white;
        transition: all 0.2s ease;
        min-width: 38px;
        text-align: center;
    }
    .custom-pagination .page-link:hover {
        background: #28a745;
        color: white;
        transform: translateY(-2px);
    }
    .custom-pagination .active .page-link {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
        box-shadow: 0 4px 10px rgba(40,167,69,0.3);
    }
    .custom-pagination .disabled .page-link {
        background: #f8f9fa;
        color: #dee2e6;
        cursor: not-allowed;
        transform: none;
    }

    /* Анимация при загрузке */
    .article-row {
        animation: fadeInUp 0.3s ease backwards;
        animation-delay: calc(var(--order, 0) * 0.05s);
    }
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Responsive */
    @media (max-width: 992px) {
        .table-responsive {
            overflow-x: auto;
        }
        .action-buttons {
            flex-wrap: wrap;
        }
    }
</style>

<script>
    // Добавляем анимацию для строк таблицы
    document.querySelectorAll('.article-row').forEach((row, index) => {
        row.style.setProperty('--order', index);
    });
</script>