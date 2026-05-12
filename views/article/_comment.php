<?php
use yii\helpers\Html;
use yii\helpers\Url;

if (!isset($article_id)) {
    $article_id = $comment->article_id;
}
?>

<div class="comment-item mb-3 p-3 bg-light rounded-3" id="comment-<?= $comment->id ?>" data-comment-id="<?= $comment->id ?>">
    <div class="d-flex justify-content-between align-items-start mb-2">
        <div>
            <strong><i class="fas fa-user-circle me-1"></i> <?= Html::encode($comment->user->username) ?></strong>
            <small class="text-muted ms-2">
                <?= Yii::$app->formatter->asRelativeTime($comment->created_at) ?>
                <span class="mx-1">•</span>
                <?= date('H:i', strtotime($comment->created_at)) ?>
            </small>
        </div>
        <small class="text-muted">
            <i class="far fa-clock me-1"></i> <?= date('d.m.Y H:i', strtotime($comment->created_at)) ?>
        </small>
    </div>
    <div class="comment-content mb-2">
        <?= nl2br(Html::encode($comment->content)) ?>
    </div>
    <div class="comment-actions">
        <button class="btn btn-sm btn-link text-muted reply-btn" data-id="<?= $comment->id ?>" data-name="<?= Html::encode($comment->user->username) ?>">
            <i class="fas fa-reply"></i> Ответить
        </button>
    </div>

    <div class="reply-form mt-2" id="reply-form-<?= $comment->id ?>" style="display: none;">
        <div class="input-group input-group-sm">
            <input type="text" class="form-control reply-input" placeholder="Ответить <?= Html::encode($comment->user->username) ?>...">
            <button class="btn btn-success send-reply" data-id="<?= $comment->id ?>" data-article-id="<?= $article_id ?>">
                <i class="fas fa-paper-plane"></i>
            </button>
        </div>
    </div>

    <?php if ($comment->replies && count($comment->replies) > 0): ?>
        <div class="replies-list mt-3 ps-4 border-start border-success border-2">
            <?php foreach ($comment->replies as $reply): ?>
                <?= $this->render('_comment', ['comment' => $reply, 'article_id' => $article_id]) ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<style>
    .comment-item {
        transition: all 0.2s ease;
    }
    .comment-item:hover {
        background: #e8f5e9 !important;
    }
    .reply-form input:focus {
        box-shadow: none;
        border-color: #28a745;
    }
    .replies-list .comment-item {
        background: #fff !important;
    }
    .replies-list .comment-item:hover {
        background: #f8f9fa !important;
    }
</style>