<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\LinkPager;

$this->title = 'Статьи о здоровье';
?>

<div class="article-index">
    <section class="hero-section">
        <div class="hero-bg-animation">
            <div class="circle circle-1"></div>
            <div class="circle circle-2"></div>
            <div class="circle circle-3"></div>
        </div>
        <div class="container">
            <div class="hero-content text-center">
                <div class="hero-icon mb-4">
                    <i class="fas fa-leaf"></i>
                </div>
                <h1 class="hero-title">Блог о здоровом образе жизни</h1>
                <p class="hero-subtitle">Экспертные статьи, полезные советы и вдохновляющие истории для твоего пути к здоровью</p>
                <div class="hero-buttons">
                    <?= Html::a('<i class="fas fa-pen-fancy me-2"></i> Написать статью', ['article/create'], [
                        'class' => 'btn-hero btn-hero-primary',
                        'style' => 'position: relative; z-index: 10; display: inline-flex; align-items: center; gap: 8px; cursor: pointer;'
                    ]) ?>
                </div>
            </div>
        </div>
        <div class="hero-wave">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 120">
                <path fill="#f8f9fa" fill-opacity="1" d="M0,64L80,69.3C160,75,320,85,480,80C640,75,800,53,960,48C1120,43,1280,53,1360,58.7L1440,64L1440,120L1360,120C1280,120,1120,120,960,120C800,120,640,120,480,120C320,120,160,120,80,120L0,120Z"></path>
            </svg>
        </div>
    </section>

    <div class="container py-5" id="articles">
        <div class="categories-section mb-5">
            <div class="section-header text-center mb-4">
                <span class="section-badge">Категории</span>
                <h2 class="section-title">Выберите тему</h2>
                <p class="section-subtitle">Изучайте статьи по интересующим вас направлениям</p>
            </div>
            <div class="categories-grid">
                <button class="category-card active" data-filter="all">
                    <div class="category-icon">
                        <i class="fas fa-th-large"></i>
                    </div>
                    <div class="category-info">
                        <h4>Все статьи</h4>
                        <span><?= $pagination->totalCount ?> статей</span>
                    </div>
                </button>
                <button class="category-card" data-filter="nutrition">
                    <div class="category-icon">
                        <i class="fas fa-apple-alt"></i>
                    </div>
                    <div class="category-info">
                        <h4>Питание</h4>
                        <span>Здоровое питание</span>
                    </div>
                </button>
                <button class="category-card" data-filter="sport">
                    <div class="category-icon">
                        <i class="fas fa-dumbbell"></i>
                    </div>
                    <div class="category-info">
                        <h4>Спорт</h4>
                        <span>Тренировки</span>
                    </div>
                </button>
                <button class="category-card" data-filter="mental">
                    <div class="category-icon">
                        <i class="fas fa-brain"></i>
                    </div>
                    <div class="category-info">
                        <h4>Ментальное здоровье</h4>
                        <span>Психология</span>
                    </div>
                </button>
                <button class="category-card" data-filter="lifestyle">
                    <div class="category-icon">
                        <i class="fas fa-heartbeat"></i>
                    </div>
                    <div class="category-info">
                        <h4>Лайфстайл</h4>
                        <span>Образ жизни</span>
                    </div>
                </button>
                <button class="category-card" data-filter="wellness">
                    <div class="category-icon">
                        <i class="fas fa-spa"></i>
                    </div>
                    <div class="category-info">
                        <h4>Wellness</h4>
                        <span>Холистик подход</span>
                    </div>
                </button>
            </div>
        </div>

        <div class="search-section mb-5">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" class="search-input" placeholder="Поиск статей по названию, автору или содержанию..." id="searchInput">
                <button class="search-clear" id="searchClear" style="display: none;">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>

        <div class="articles-grid">
            <div class="section-header text-center mb-4">
                <span class="section-badge">Статьи</span>
                <h2 class="section-title">Популярные публикации</h2>
            </div>
            <div class="row g-4" id="articlesContainer">
                <?php foreach ($articles as $index => $article): ?>
                    <div class="col-md-6 col-lg-4 article-item" data-category="<?= $article->category ?? 'lifestyle' ?>">
                        <div class="article-card">
                            <div class="article-image">
                                <?php if ($article->image): ?>
                                    <img src="<?= $article->getImageUrl() ?>" alt="<?= Html::encode($article->name) ?>">
                                <?php else: ?>
                                    <div class="no-image">
                                        <i class="fas fa-newspaper"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="article-category-badge category-<?= $article->category ?? 'lifestyle' ?>">
                                    <?php
                                    $categoryIcons = [
                                        'nutrition' => '🍎',
                                        'sport' => '💪',
                                        'mental' => '🧠',
                                        'lifestyle' => '❤️',
                                        'wellness' => '🌸',
                                        'all' => '📚'
                                    ];
                                    $categoryNames = [
                                        'nutrition' => 'Питание',
                                        'sport' => 'Спорт',
                                        'mental' => 'Ментальное здоровье',
                                        'lifestyle' => 'Лайфстайл',
                                        'wellness' => 'Wellness',
                                        'all' => 'Все'
                                    ];
                                    $cat = $article->category ?? 'lifestyle';
                                    echo ($categoryIcons[$cat] ?? '📚') . ' ' . ($categoryNames[$cat] ?? 'Статья');
                                    ?>
                                </div>
                            </div>
                            <div class="article-content">
                                <div class="article-meta">
                                    <span class="author">
                                        <?php if ($article->user): ?>
                                            <img src="<?= $article->user->getAvatarUrl() ?>" class="author-avatar">
                                            <?= Html::encode($article->user->username) ?>
                                        <?php else: ?>
                                            <img src="/uploads/avatars/default.png" class="author-avatar">
                                            Удалённый пользователь
                                        <?php endif; ?>
                                    </span>
                                    <span class="date">
                                        <i class="far fa-calendar-alt me-1"></i> <?= Yii::$app->formatter->asDate($article->created_at) ?>
                                    </span>
                                </div>
                                <h3 class="article-title"><?= Html::encode($article->name) ?></h3>
                                <p class="article-excerpt"><?= Html::encode($article->getShortContent(120)) ?></p>
                                <div class="article-footer">
                                    <div class="article-stats">
                                        <span><i class="fas fa-heart"></i> <?= $article->likes_count ?></span>
                                        <span><i class="fas fa-comment"></i> <?= $article->comments_count ?></span>
                                        <span><i class="fas fa-eye"></i> <?= $article->views_count ?></span>
                                    </div>
                                    <?= Html::a('Читать далее <i class="fas fa-arrow-right ms-1"></i>', ['article/view', 'id' => $article->id], ['class' => 'read-more']) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="empty-results" id="emptyResults" style="display: none;">
            <div class="empty-icon">
                <i class="fas fa-search"></i>
            </div>
            <h3>Ничего не найдено</h3>
            <p>Попробуйте изменить поисковый запрос или выберите другую категорию</p>
            <button class="btn-reset" id="resetFilters">
                <i class="fas fa-sync-alt me-2"></i> Сбросить фильтры
            </button>
        </div>

        <div class="pagination-wrapper mt-5">
            <?= LinkPager::widget([
                'pagination' => $pagination,
                'options' => ['class' => 'pagination'],
                'linkOptions' => ['class' => 'page-link'],
                'activePageCssClass' => 'active',
                'disabledPageCssClass' => 'disabled',
                'prevPageLabel' => '<i class="fas fa-chevron-left"></i>',
                'nextPageLabel' => '<i class="fas fa-chevron-right"></i>',
            ]) ?>
        </div>
    </div>
</div>

<style>
    .hero-section {
        background: linear-gradient(135deg, #0f2e1a 0%, #1b5e20 30%, #2e7d32 70%, #43a047 100%);
        padding: 80px 0 100px;
        position: relative;
        color: white;
        overflow: hidden;
    }

    .hero-bg-animation {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        overflow: hidden;
    }

    .circle {
        position: absolute;
        border-radius: 50%;
        background: rgba(255,255,255,0.05);
        animation: float 20s infinite linear;
    }

    .circle-1 {
        width: 300px;
        height: 300px;
        top: -100px;
        left: -100px;
        animation-duration: 25s;
    }

    .circle-2 {
        width: 500px;
        height: 500px;
        bottom: -150px;
        right: -150px;
        animation-duration: 35s;
    }

    .circle-3 {
        width: 200px;
        height: 200px;
        top: 50%;
        left: 50%;
        animation-duration: 15s;
    }

    @keyframes float {
        0% { transform: translate(0, 0) rotate(0deg); }
        50% { transform: translate(30px, 30px) rotate(180deg); }
        100% { transform: translate(0, 0) rotate(360deg); }
    }

    .hero-icon {
        width: 90px;
        height: 90px;
        background: rgba(255,255,255,0.15);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        font-size: 42px;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.3);
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(255,255,255,0.4); }
        50% { transform: scale(1.05); box-shadow: 0 0 0 20px rgba(255,255,255,0); }
    }

    .hero-title {
        font-size: 52px;
        font-weight: 800;
        margin-bottom: 20px;
        background: linear-gradient(135deg, #fff 0%, #e8f5e9 50%, #a5d6a7 100%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        letter-spacing: -0.5px;
    }

    .hero-subtitle {
        font-size: 18px;
        opacity: 0.9;
        max-width: 600px;
        margin: 0 auto 35px;
        line-height: 1.6;
    }

    .hero-buttons {
        display: flex;
        gap: 20px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .btn-hero {
        padding: 14px 36px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 16px;
        transition: all 0.3s ease;
        display: inline-block;
        text-decoration: none;
        cursor: pointer;
        border: none;
    }

    .btn-hero-primary {
        background: white;
        color: #2e7d32;
        box-shadow: 0 5px 20px rgba(0,0,0,0.2);
    }

    .btn-hero-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        color: #1b5e20;
    }

    .btn-hero-outline {
        background: transparent;
        color: white;
        border: 2px solid white;
    }

    .btn-hero-outline:hover {
        background: rgba(255,255,255,0.1);
        transform: translateY(-3px);
    }

    .hero-wave {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        line-height: 0;
    }

    /* ========== Категории ========== */
    .categories-section {
        background: white;
        border-radius: 30px;
        padding: 35px;
        box-shadow: 0 10px 35px rgba(0,0,0,0.05);
    }

    .section-header {
        margin-bottom: 30px;
    }

    .section-badge {
        display: inline-block;
        background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
        color: #2e7d32;
        padding: 6px 16px;
        border-radius: 30px;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 12px;
    }

    .section-title {
        font-size: 32px;
        font-weight: 700;
        color: #2c3e2f;
        margin-bottom: 10px;
    }

    .section-subtitle {
        color: #7f8c8d;
        font-size: 16px;
        max-width: 500px;
        margin: 0 auto;
    }

    .categories-grid {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 15px;
    }

    .category-card {
        background: #f8f9fa;
        border: none;
        border-radius: 20px;
        padding: 20px 15px;
        text-align: center;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .category-card:hover {
        transform: translateY(-5px);
        background: #e8f5e9;
    }

    .category-card.active {
        background: linear-gradient(135deg, #2e7d32 0%, #43a047 100%);
        color: white;
    }

    .category-card.active .category-info h4,
    .category-card.active .category-info span {
        color: white;
    }

    .category-icon {
        width: 55px;
        height: 55px;
        background: white;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 12px;
        font-size: 24px;
        color: #2e7d32;
        transition: all 0.3s ease;
    }

    .category-card.active .category-icon {
        background: rgba(255,255,255,0.2);
        color: white;
    }

    .category-info h4 {
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 4px;
        color: #2c3e2f;
    }

    .category-info span {
        font-size: 11px;
        color: #7f8c8d;
    }

    .search-section {
        max-width: 600px;
        margin: 0 auto;
    }

    .search-box {
        position: relative;
    }

    .search-box i {
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: #aaa;
        font-size: 18px;
    }

    .search-input {
        width: 100%;
        padding: 16px 50px 16px 55px;
        border: 2px solid #e9ecef;
        border-radius: 60px;
        font-size: 15px;
        transition: all 0.3s ease;
    }

    .search-input:focus {
        outline: none;
        border-color: #2e7d32;
        box-shadow: 0 0 0 4px rgba(46,125,50,0.1);
    }

    .search-clear {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #aaa;
        cursor: pointer;
        font-size: 16px;
        padding: 5px;
    }

    .search-clear:hover {
        color: #dc3545;
    }

    .article-card {
        background: white;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 5px 25px rgba(0,0,0,0.05);
        transition: all 0.4s ease;
        height: 100%;
    }

    .article-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.12);
    }

    .article-image {
        position: relative;
        height: 200px;
        overflow: hidden;
    }

    .article-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .article-card:hover .article-image img {
        transform: scale(1.05);
    }

    .no-image {
        height: 100%;
        background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 48px;
        color: #2e7d32;
    }

    .article-category-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        padding: 6px 14px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 600;
        color: white;
        background: rgba(0,0,0,0.7);
        backdrop-filter: blur(5px);
    }

    .article-badge {
        position: absolute;
        bottom: 15px;
        right: 15px;
        background: rgba(0,0,0,0.7);
        backdrop-filter: blur(5px);
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 11px;
        color: white;
    }

    .article-content {
        padding: 20px;
    }

    .article-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
        font-size: 12px;
    }

    .author {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #555;
    }

    .author-avatar {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        object-fit: cover;
    }

    .date {
        color: #aaa;
    }

    .article-title {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 12px;
        line-height: 1.4;
        color: #2c3e2f;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .article-excerpt {
        font-size: 14px;
        color: #7f8c8d;
        line-height: 1.55;
        margin-bottom: 18px;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .article-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 15px;
        border-top: 1px solid #f0f0f0;
    }

    .article-stats {
        display: flex;
        gap: 12px;
        font-size: 12px;
        color: #aaa;
    }

    .article-stats i {
        margin-right: 4px;
    }

    .read-more {
        font-size: 13px;
        font-weight: 600;
        color: #2e7d32;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .read-more:hover {
        color: #1b5e20;
    }

    .read-more i {
        transition: transform 0.3s ease;
    }

    .read-more:hover i {
        transform: translateX(5px);
    }

    .empty-results {
        text-align: center;
        padding: 60px 20px;
        background: white;
        border-radius: 30px;
    }

    .empty-icon {
        width: 100px;
        height: 100px;
        background: #f0f2f5;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 25px;
        font-size: 48px;
        color: #aaa;
    }

    .btn-reset {
        background: linear-gradient(135deg, #2e7d32 0%, #43a047 100%);
        border: none;
        color: white;
        padding: 12px 28px;
        border-radius: 40px;
        font-weight: 600;
        margin-top: 20px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-reset:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(46,125,50,0.3);
    }

    .pagination-wrapper {
        text-align: center;
    }

    .pagination {
        gap: 10px;
        flex-wrap: wrap;
        justify-content: center;
    }

    .pagination .page-item .page-link {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #555;
        border: 1px solid #e9ecef;
        border-radius: 14px;
        transition: all 0.3s ease;
        font-weight: 500;
    }

    .pagination .page-item.active .page-link {
        background: linear-gradient(135deg, #2e7d32 0%, #43a047 100%);
        border-color: #2e7d32;
        color: white;
    }

    .pagination .page-item:not(.active):not(.disabled) .page-link:hover {
        background: #e8f5e9;
        border-color: #2e7d32;
        color: #2e7d32;
        transform: translateY(-2px);
    }

    @media (max-width: 1200px) {
        .categories-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media (max-width: 768px) {
        .hero-title {
            font-size: 36px;
        }

        .hero-subtitle {
            font-size: 16px;
        }

        .hero-buttons {
            flex-direction: column;
            align-items: center;
        }

        .categories-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .section-title {
            font-size: 26px;
        }
    }

    @media (max-width: 576px) {
        .categories-grid {
            grid-template-columns: 1fr;
        }

        .category-card {
            display: flex;
            align-items: center;
            gap: 15px;
            text-align: left;
        }

        .category-icon {
            margin: 0;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const searchClear = document.getElementById('searchClear');
        const emptyResults = document.getElementById('emptyResults');
        const resetFiltersBtn = document.getElementById('resetFilters');
        const categoryCards = document.querySelectorAll('.category-card');
        let currentCategory = 'all';

        categoryCards.forEach(card => {
            card.addEventListener('click', function() {
                categoryCards.forEach(c => c.classList.remove('active'));
                this.classList.add('active');
                currentCategory = this.dataset.filter;
                filterArticles();
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', function() {
                if (this.value.length > 0) {
                    searchClear.style.display = 'block';
                } else {
                    searchClear.style.display = 'none';
                }
                filterArticles();
            });
        }

        if (searchClear) {
            searchClear.addEventListener('click', function() {
                searchInput.value = '';
                searchClear.style.display = 'none';
                filterArticles();
            });
        }

        if (resetFiltersBtn) {
            resetFiltersBtn.addEventListener('click', function() {
                if (searchInput) searchInput.value = '';
                if (searchClear) searchClear.style.display = 'none';
                categoryCards.forEach(c => c.classList.remove('active'));
                document.querySelector('.category-card[data-filter="all"]').classList.add('active');
                currentCategory = 'all';
                filterArticles();
            });
        }

        function filterArticles() {
            const searchTerm = searchInput ? searchInput.value.toLowerCase() : '';
            const articles = document.querySelectorAll('.article-item');
            let visibleCount = 0;

            articles.forEach(article => {
                const title = article.querySelector('.article-title')?.innerText.toLowerCase() || '';
                const excerpt = article.querySelector('.article-excerpt')?.innerText.toLowerCase() || '';
                const author = article.querySelector('.author')?.innerText.toLowerCase() || '';
                const category = article.dataset.category;

                const matchesSearch = title.includes(searchTerm) || excerpt.includes(searchTerm) || author.includes(searchTerm);
                const matchesFilter = currentCategory === 'all' || category === currentCategory;

                if (matchesSearch && matchesFilter) {
                    article.style.display = '';
                    visibleCount++;
                } else {
                    article.style.display = 'none';
                }
            });

            if (emptyResults) {
                emptyResults.style.display = visibleCount === 0 ? 'block' : 'none';
            }
        }
    });
</script>