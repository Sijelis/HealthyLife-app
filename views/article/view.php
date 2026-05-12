<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = $article->name;
?>

<div class="article-view">
    <section class="article-hero">
        <div class="hero-bg"></div>
        <div class="hero-particles">
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
        </div>
        <div class="container">
            <div class="hero-content">
                <div class="hero-meta">
                    <span class="hero-category">
                        <i class="fas fa-leaf"></i> ЗОЖ-статья
                    </span>
                    <span class="hero-date">
                        <i class="far fa-calendar-alt"></i> <?= Yii::$app->formatter->asDate($article->created_at) ?>
                    </span>
                </div>
                <h1 class="hero-title"><?= Html::encode($article->name) ?></h1>
                <div class="hero-author">
                    <img src="<?= $article->user->getAvatarUrl() ?>" alt="<?= Html::encode($article->user->username) ?>" class="author-avatar">
                    <div class="author-info">
                        <span class="author-name"><?= Html::encode($article->user->username) ?></span>
                        <span class="author-badge">Автор</span>
                    </div>
                    <div class="hero-stats">
                        <div class="stat">
                            <i class="fas fa-eye"></i>
                            <span><?= $article->views_count ?></span>
                        </div>
                        <div class="stat">
                            <i class="fas fa-heart"></i>
                            <span class="likes-count"><?= $article->likes_count ?></span>
                        </div>
                        <div class="stat">
                            <i class="fas fa-comment"></i>
                            <span class="comments-count"><?= $article->comments_count ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="hero-wave-bottom">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 120">
                <path fill="#f8f9fa" fill-opacity="1" d="M0,64L80,69.3C160,75,320,85,480,80C640,75,800,53,960,48C1120,43,1280,53,1360,58.7L1440,64L1440,120L1360,120C1280,120,1120,120,960,120C800,120,640,120,480,120C320,120,160,120,80,120L0,120Z"></path>
            </svg>
        </div>
    </section>

    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <?php if ($article->image): ?>
                    <div class="article-image wow fadeInUp">
                        <div class="image-wrapper">
                            <?= Html::img($article->getImageUrl(), [
                                'class' => 'img-fluid',
                                'alt' => $article->name
                            ]) ?>
                            <div class="image-caption">
                                <i class="fas fa-camera me-1"></i> Иллюстрация к статье
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($article->description): ?>
                    <div class="article-description wow fadeInUp">
                        <div class="description-box">
                            <i class="fas fa-quote-left"></i>
                            <p><?= Html::encode($article->description) ?></p>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="article-toc wow fadeInUp" id="toc" style="display: none;">
                    <div class="toc-header">
                        <i class="fas fa-list-ul"></i>
                        <span>Содержание</span>
                    </div>
                    <div class="toc-list" id="toc-list"></div>
                </div>

                <div class="article-content wow fadeInUp" id="article-content">
                    <div class="content-wrapper">
                        <?= $article->content ?>
                    </div>
                </div>

                <div class="floating-actions">
                    <button class="floating-btn floating-like <?= $article->isLikedByUser() ? 'liked' : '' ?>" data-id="<?= $article->id ?>">
                        <i class="fas fa-heart"></i>
                        <span class="floating-count likes-count"><?= $article->likes_count ?></span>
                    </button>
                    <button class="floating-btn floating-share" onclick="copyLink()">
                        <i class="fas fa-share-alt"></i>
                    </button>
                </div>

                <div class="reading-progress">
                    <div class="progress-bar" id="readingProgress"></div>
                </div>

                <?php if (Yii::$app->user->id == $article->user_id || Yii::$app->user->identity->is_admin): ?>
                    <div class="article-actions wow fadeInUp">
                        <?= Html::a('<i class="fas fa-edit me-2"></i> Редактировать', ['update', 'id' => $article->id], [
                            'class' => 'btn-action btn-edit'
                        ]) ?>
                        <?= Html::a('<i class="fas fa-trash-alt me-2"></i> Удалить', ['delete', 'id' => $article->id], [
                            'class' => 'btn-action btn-delete',
                            'data' => [
                                'confirm' => 'Вы уверены, что хотите удалить эту статью?',
                                'method' => 'post',
                            ],
                        ]) ?>
                    </div>
                <?php endif; ?>


                <div class="comments-section wow fadeInUp" id="comments-section">
                    <div class="comments-header">
                        <h3>
                            <i class="fas fa-comments"></i>
                            Комментарии
                            <span class="comments-count"><?= $article->comments_count ?></span>
                        </h3>
                        <p>Будьте вежливы и уважайте других пользователей</p>
                    </div>

                    <div class="comment-form">
                        <div class="comment-form-avatar">
                            <img src="<?= Yii::$app->user->identity->getAvatarUrl() ?>" alt="Avatar">
                        </div>
                        <div class="comment-form-body">
                            <textarea id="comment-content" placeholder="Поделитесь своим мнением..."></textarea>
                            <div class="comment-form-footer">
                                <div class="comment-tools">
                                    <button type="button" class="tool-btn" data-format="bold"><i class="fas fa-bold"></i></button>
                                    <button type="button" class="tool-btn" data-format="italic"><i class="fas fa-italic"></i></button>
                                    <button type="button" class="tool-btn" data-format="link"><i class="fas fa-link"></i></button>
                                </div>
                                <button class="btn-submit" id="submit-comment">
                                    <i class="fas fa-paper-plane"></i> Отправить
                                </button>
                            </div>
                        </div>
                    </div>

                    <div id="comments-list" class="comments-list">
                        <?php if (empty($article->comments)): ?>
                            <div class="empty-comments">
                                <i class="fas fa-comment-dots"></i>
                                <h4>Пока нет комментариев</h4>
                                <p>Будьте первым, кто оставит комментарий!</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($article->comments as $comment): ?>
                                <?= $this->render('_comment', ['comment' => $comment, 'article_id' => $article->id]) ?>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .article-view {
        background: #f8f9fa;
        min-height: 100vh;
    }
    .article-hero {
        position: relative;
        background: linear-gradient(135deg, #0f2e1a 0%, #1b5e20 30%, #2e7d32 70%, #43a047 100%);
        padding: 80px 0 100px;
        color: white;
        overflow: hidden;
    }

    .hero-bg {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-image: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" opacity="0.05"><path fill="white" d="M20,20 L30,20 L25,30 Z M60,40 L70,40 L65,50 Z M40,70 L50,70 L45,80 Z"/></svg>');
        background-repeat: repeat;
        background-size: 40px;
    }

    .hero-particles {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        overflow: hidden;
    }

    .particle {
        position: absolute;
        width: 4px;
        height: 4px;
        background: rgba(255,255,255,0.3);
        border-radius: 50%;
        animation: floatParticle 15s infinite linear;
    }

    .particle:nth-child(1) { top: 10%; left: 20%; animation-duration: 12s; }
    .particle:nth-child(2) { top: 30%; left: 70%; animation-duration: 18s; width: 6px; height: 6px; }
    .particle:nth-child(3) { top: 60%; left: 15%; animation-duration: 14s; }
    .particle:nth-child(4) { top: 80%; left: 85%; animation-duration: 20s; width: 3px; height: 3px; }
    .particle:nth-child(5) { top: 20%; left: 50%; animation-duration: 16s; width: 5px; height: 5px; }
    .particle:nth-child(6) { top: 70%; left: 40%; animation-duration: 10s; }

    @keyframes floatParticle {
        0% { transform: translateY(0) translateX(0); opacity: 0; }
        50% { opacity: 1; }
        100% { transform: translateY(-100px) translateX(20px); opacity: 0; }
    }

    .hero-content {
        position: relative;
        z-index: 2;
        text-align: center;
        max-width: 800px;
        margin: 0 auto;
    }

    .hero-meta {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-bottom: 25px;
    }

    .hero-category, .hero-date {
        padding: 6px 18px;
        background: rgba(255,255,255,0.15);
        border-radius: 30px;
        font-size: 13px;
        backdrop-filter: blur(5px);
    }

    .hero-title {
        font-size: 48px;
        font-weight: 800;
        margin-bottom: 30px;
        line-height: 1.2;
        letter-spacing: -0.5px;
    }

    .hero-author {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
        padding: 15px 25px;
        background: rgba(255,255,255,0.1);
        border-radius: 60px;
        backdrop-filter: blur(10px);
        max-width: 400px;
        margin: 0 auto;
    }

    .author-avatar {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        border: 2px solid rgba(255,255,255,0.5);
        object-fit: cover;
    }

    .author-info {
        text-align: left;
    }

    .author-name {
        display: block;
        font-weight: 600;
    }

    .author-badge {
        font-size: 11px;
        opacity: 0.8;
    }

    .hero-stats {
        display: flex;
        gap: 20px;
        margin-left: 20px;
        padding-left: 20px;
        border-left: 1px solid rgba(255,255,255,0.3);
    }

    .stat {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 14px;
    }

    .hero-wave-bottom {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        line-height: 0;
    }

    .article-image {
        margin: 40px 0;
    }

    .image-wrapper {
        position: relative;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }

    .image-wrapper img {
        width: 100%;
        transition: transform 0.5s ease;
    }

    .image-wrapper:hover img {
        transform: scale(1.02);
    }

    .image-caption {
        text-align: center;
        padding: 12px;
        background: #f8f9fa;
        font-size: 13px;
        color: #7f8c8d;
        border-bottom-left-radius: 24px;
        border-bottom-right-radius: 24px;
    }

    .description-box {
        background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
        border-radius: 20px;
        padding: 25px 30px;
        margin: 30px 0;
        border-left: 4px solid #2e7d32;
    }

    .description-box i {
        font-size: 32px;
        color: #2e7d32;
        opacity: 0.5;
        margin-bottom: 15px;
        display: block;
    }

    .description-box p {
        font-size: 1.1rem;
        color: #1b5e20;
        margin: 0;
        line-height: 1.6;
    }

    .article-toc {
        background: white;
        border-radius: 16px;
        padding: 20px;
        margin: 30px 0;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    .toc-header {
        font-weight: 600;
        color: #2e7d32;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 1px solid #e9ecef;
    }

    .toc-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .toc-list a {
        color: #555;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .toc-list a:hover {
        color: #2e7d32;
    }

    .content-wrapper {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #2c3e2f;
    }

    .content-wrapper p {
        margin-bottom: 1.5rem;
    }

    .content-wrapper h2, .content-wrapper h3 {
        color: #2e7d32;
        margin-top: 2rem;
        margin-bottom: 1rem;
    }

    .content-wrapper img {
        max-width: 100%;
        border-radius: 16px;
        margin: 20px 0;
    }

    .article-tags {
        margin: 40px 0;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }

    .tags-label {
        font-weight: 600;
        color: #2c3e2f;
    }

    .tag {
        background: #e9ecef;
        padding: 6px 14px;
        border-radius: 30px;
        font-size: 13px;
        color: #555;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .tag:hover {
        background: #2e7d32;
        color: white;
        transform: translateY(-2px);
    }

    .floating-actions {
        position: fixed;
        right: 30px;
        bottom: 30px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        z-index: 1000;
    }

    .floating-btn {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        border: none;
        background: white;
        box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #555;
    }

    .floating-btn i {
        font-size: 20px;
    }

    .floating-count {
        font-size: 10px;
        font-weight: bold;
    }

    .floating-like {
        color: #dc3545;
    }

    .floating-like.liked {
        background: #dc3545;
        color: white;
    }

    .floating-bookmark {
        color: #ffc107;
    }

    .floating-share {
        color: #17a2b8;
    }

    .floating-btn:hover {
        transform: scale(1.1);
        box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    }

    .reading-progress {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 3px;
        background: transparent;
        z-index: 1001;
    }

    .reading-progress .progress-bar {
        width: 0%;
        height: 100%;
        background: linear-gradient(90deg, #2e7d32 0%, #43a047 100%);
        transition: width 0.3s ease;
    }

    .article-actions {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin: 30px 0;
    }

    .btn-action {
        padding: 12px 28px;
        border-radius: 40px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .btn-edit {
        background: #e9ecef;
        color: #555;
    }

    .btn-edit:hover {
        background: #17a2b8;
        color: white;
        transform: translateY(-2px);
    }

    .btn-delete {
        background: #e9ecef;
        color: #555;
    }

    .btn-delete:hover {
        background: #dc3545;
        color: white;
        transform: translateY(-2px);
    }

    .related-articles {
        margin: 50px 0;
    }

    .related-title {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 25px;
        color: #2c3e2f;
    }

    .related-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .related-card {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        display: flex;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .related-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }

    .related-img {
        width: 100px;
        background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
    }

    .related-info {
        flex: 1;
        padding: 15px;
    }

    .related-info h4 {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 8px;
        color: #2c3e2f;
    }

    .related-info span {
        font-size: 13px;
        color: #2e7d32;
        font-weight: 500;
    }

    .comments-section {
        background: white;
        border-radius: 30px;
        padding: 40px;
        margin: 50px 0;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    }

    .comments-header h3 {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 8px;
        color: #2c3e2f;
    }

    .comments-header p {
        color: #7f8c8d;
        font-size: 14px;
        margin-bottom: 30px;
    }

    .comment-form {
        display: flex;
        gap: 20px;
        margin-bottom: 40px;
    }

    .comment-form-avatar img {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        object-fit: cover;
    }

    .comment-form-body {
        flex: 1;
    }

    .comment-form-body textarea {
        width: 100%;
        border: 2px solid #e9ecef;
        border-radius: 16px;
        padding: 15px;
        font-size: 14px;
        resize: vertical;
        transition: all 0.3s ease;
    }

    .comment-form-body textarea:focus {
        outline: none;
        border-color: #2e7d32;
        box-shadow: 0 0 0 3px rgba(46,125,50,0.1);
    }

    .comment-form-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 15px;
    }

    .comment-tools {
        display: flex;
        gap: 8px;
    }

    .tool-btn {
        background: none;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        padding: 6px 10px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .tool-btn:hover {
        background: #e8f5e9;
        border-color: #2e7d32;
    }

    .btn-submit {
        background: linear-gradient(135deg, #2e7d32 0%, #43a047 100%);
        border: none;
        color: white;
        padding: 10px 24px;
        border-radius: 30px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(46,125,50,0.3);
    }

    .empty-comments {
        text-align: center;
        padding: 50px;
    }

    .empty-comments i {
        font-size: 64px;
        color: #c8e6c9;
        margin-bottom: 20px;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .wow-fadeInUp {
        animation: fadeInUp 0.6s ease-out forwards;
    }

    @media (max-width: 768px) {
        .hero-title {
            font-size: 32px;
        }

        .hero-author {
            flex-direction: column;
            text-align: center;
        }

        .hero-stats {
            border-left: none;
            margin-left: 0;
            padding-left: 0;
        }

        .floating-actions {
            right: 15px;
            bottom: 15px;
        }

        .floating-btn {
            width: 42px;
            height: 42px;
        }

        .comment-form {
            flex-direction: column;
        }

        .comment-form-avatar {
            text-align: center;
        }

        .related-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

<script>
    $(document).ready(function () {
        toastr.options = {
            'closeButton': true,
            'progressBar': true,
            'positionClass': 'toast-top-right',
            'timeOut': 3000,
        };

        var csrfToken = $('meta[name="csrf-token"]').attr('content');

        $(window).on('scroll', function() {
            var scrollTop = $(window).scrollTop();
            var docHeight = $(document).height() - $(window).height();
            var scrollPercent = (scrollTop / docHeight) * 100;
            $('#readingProgress').css('width', scrollPercent + '%');
        });

        window.copyLink = function () {
            var url = window.location.href;
            navigator.clipboard.writeText(url).then(function () {
                toastr.success('Ссылка скопирована в буфер обмена!');
            });
        };

        window.toggleBookmark = function () {
            toastr.info('Функция в разработке');
        };

        function generateTOC() {
            var content = $('#article-content');
            var headers = content.find('h2, h3');
            if (headers.length > 1) {
                var toc = $('#toc');
                var tocList = $('#toc-list');
                headers.each(function(index, header) {
                    var text = $(header).text();
                    var id = 'heading-' + index;
                    $(header).attr('id', id);
                    var level = $(header).prop('tagName').toLowerCase();
                    var padding = level === 'h3' ? '20px' : '0';
                    tocList.append('<a href="#' + id + '" style="padding-left: ' + padding + '">' + text + '</a>');
                });
                toc.show();
            }
        }
        generateTOC();

        $('.floating-like').on('click', function () {
            var btn = $(this);
            var articleId = btn.data('id');

            $.ajax({
                url: '<?= Url::to(["article/like"]) ?>',
                type: 'POST',
                data: {article_id: articleId, _csrf: csrfToken},
                dataType: 'json',
                success: function (response) {
                    $('.likes-count').text(response.count);
                    if (response.liked) {
                        btn.addClass('liked');
                    } else {
                        btn.removeClass('liked');
                    }
                },
                error: function () {
                    toastr.error('Ошибка');
                }
            });
        });

        $('#submit-comment').on('click', function () {
            var content = $('#comment-content').val();
            if (!content.trim()) {
                toastr.warning('Напишите комментарий');
                return;
            }

            var btn = $(this);
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Отправка...');

            $.ajax({
                url: '<?= Url::to(["article/add-comment"]) ?>',
                type: 'POST',
                data: {
                    article_id: <?= $article->id ?>,
                    content: content,
                    parent_id: null,
                    _csrf: csrfToken
                },
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        toastr.success(response.message);
                        if ($('#comments-list .empty-comments').length) {
                            $('#comments-list').empty();
                        }
                        $('#comments-list').prepend(response.comment);
                        $('#comment-content').val('');
                        $('.comments-count').text(response.comments_count);
                    } else {
                        toastr.error(response.message);
                    }
                    btn.prop('disabled', false).html('<i class="fas fa-paper-plane"></i> Отправить');
                },
                error: function () {
                    toastr.error('Ошибка');
                    btn.prop('disabled', false).html('<i class="fas fa-paper-plane"></i> Отправить');
                }
            });
        });

        $(document).on('click', '.reply-btn', function (e) {
            e.stopPropagation();
            var id = $(this).data('id');
            var form = $('#reply-form-' + id);
            $('.reply-form').not(form).slideUp();
            form.find('.reply-input').val('');
            form.slideToggle();
            form.find('.reply-input').focus();
        });

        $(document).on('click', '.send-reply', function () {
            var parentId = $(this).data('id');
            var articleId = $(this).data('article-id');
            var form = $('#reply-form-' + parentId);
            var input = form.find('.reply-input');
            var content = input.val().trim();

            if (!content) {
                toastr.warning('Введите ответ');
                return;
            }

            var btn = $(this);
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');

            $.ajax({
                url: '<?= Url::to(["article/add-comment"]) ?>',
                type: 'POST',
                data: {
                    article_id: articleId,
                    content: content,
                    parent_id: parentId,
                    _csrf: csrfToken
                },
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        toastr.success('Ответ добавлен! +5 XP');
                        var parentComment = $('#comment-' + parentId);
                        var repliesDiv = parentComment.find('.replies-list');
                        if (repliesDiv.length === 0) {
                            parentComment.append('<div class="replies-list mt-3 ps-4 border-start border-success border-2"></div>');
                            repliesDiv = parentComment.find('.replies-list');
                        }
                        repliesDiv.append(response.comment);
                        input.val('');
                        form.slideUp();
                        $('.comments-count').text(response.comments_count);
                    } else {
                        toastr.error(response.message);
                    }
                    btn.prop('disabled', false).html('<i class="fas fa-paper-plane"></i>');
                },
                error: function () {
                    toastr.error('Ошибка');
                    btn.prop('disabled', false).html('<i class="fas fa-paper-plane"></i>');
                }
            });
        });

        $(document).on('keypress', '.reply-input', function (e) {
            if (e.which === 13) {
                e.preventDefault();
                $(this).closest('.reply-form').find('.send-reply').click();
            }
        });
    });
</script>