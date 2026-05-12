<?php
use yii\helpers\Html;
use yii\widgets\LinkPager;

$this->title = 'Мои статьи';
?>

<div class="article-my">
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="display-5 fw-bold mb-2">
                    <i class="fas fa-user-edit text-success me-2"></i>
                    Мои статьи
                </h1>
                <p class="lead text-muted">Управление вашими публикациями</p>
            </div>
            <?= Html::a('<i class="fas fa-plus me-1"></i> Новая статья', ['create'], ['class' => 'btn btn-success rounded-pill px-4']) ?>
        </div>

        <?php if (empty($articles)): ?>
            <div class="card border-0 shadow-sm text-center p-5">
                <i class="fas fa-newspaper fa-4x text-muted mb-3"></i>
                <h4>У вас пока нет статей</h4>
                <p class="text-muted">Напишите свою первую статью и поделитесь знаниями!</p>
                <?= Html::a('Написать статью', ['create'], ['class' => 'btn btn-success rounded-pill px-4']) ?>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                    <tr>
                        <th>Название</th>
                        <th>Просмотры</th>
                        <th>Лайки</th>
                        <th>Комментарии</th>
                        <th>Дата</th>
                        <th>Статус</th>
                        <th>Действия</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($articles as $article): ?>
                        <tr>
                            <td>
                                <?= Html::a(Html::encode($article->name), ['view', 'id' => $article->id]) ?>
                            </td>
                            <td><?= $article->views_count ?></td>
                            <td><?= $article->likes_count ?></td>
                            <td><?= $article->comments_count ?></td>
                            <td><?= Yii::$app->formatter->asDate($article->created_at) ?></td>
                            <td><?= $article->getStatusLabel() ?></td>
                            <td>
                                <?= Html::a('<i class="fas fa-edit"></i>', ['update', 'id' => $article->id], ['class' => 'btn btn-sm btn-outline-primary me-1']) ?>
                                <?= Html::a('<i class="fas fa-trash"></i>', ['delete', 'id' => $article->id], [
                                    'class' => 'btn btn-sm btn-outline-danger',
                                    'data' => [
                                        'confirm' => 'Удалить статью?',
                                        'method' => 'post',
                                    ],
                                ]) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                <?= LinkPager::widget([
                    'pagination' => $pagination,
                    'options' => ['class' => 'pagination justify-content-center'],
                ]) ?>
            </div>
        <?php endif; ?>
    </div>
</div>