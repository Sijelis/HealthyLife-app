<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'HealthyLife - ЗОЖ платформа с геймификацией';
?>

<div class="site-index">

    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center min-vh-100">
                <div class="col-lg-6">
                    <div class="hero-content">
                        <div class="hero-badge mb-3">
                            <span class="badge bg-white text-success rounded-pill px-3 py-2">
                                <i class="fas fa-heartbeat me-1"></i> Ваше здоровье - наша миссия
                            </span>
                        </div>
                        <h1 class="display-3 fw-bold mb-3">
                            Преврати <span class="gradient-text">здоровые привычки</span> в увлекательную игру
                        </h1>
                        <p class="lead text-muted mb-4">
                            Выполняй задания, получай XP, повышай уровень и соревнуйся с друзьями.
                            Здоровый образ жизни теперь никогда не будет скучным!
                        </p>
                        <div class="hero-buttons">
                            <?php if (Yii::$app->user->isGuest): ?>
                                <?= Html::a('<i class="fas fa-user-plus me-2"></i> Начать путь к здоровью', ['site/register'], ['class' => 'btn btn-success btn-lg rounded-pill px-5 me-3']) ?>
                            <?php else: ?>
                                <?= Html::a('<i class="fas fa-chart-line me-2"></i> Перейти к профилю', ['profile/index'], ['class' => 'btn btn-success btn-lg rounded-pill px-5 me-3']) ?>
                                <?= Html::a('<i class="fas fa-trophy me-2"></i> Рейтинг', ['leaderboard/index'], ['class' => 'btn btn-outline-success btn-lg rounded-pill px-5']) ?>
                            <?php endif; ?>
                        </div>
                        <div class="hero-stats mt-5">
                            <div class="row">
                                <div class="col-4">
                                    <div class="stat-item">
                                        <h3 class="mb-0 fw-bold text-success"><?= \app\models\User::find()->count() ?>+</h3>
                                        <small class="text-muted">Активных пользователей</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="stat-item">
                                        <h3 class="mb-0 fw-bold text-success"><?= \app\models\UserHabitLog::find()->count() ?>+</h3>
                                        <small class="text-muted">Выполненных привычек</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="stat-item">
                                        <h3 class="mb-0 fw-bold text-success"><?= \app\models\Achievement::find()->count() ?></h3>
                                        <small class="text-muted">Доступных достижений</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-illustration">
                        <div class="main-illustration">
                            <img src="https://cdn-icons-png.flaticon.com/512/2910/2910791.png" alt="Health" class="img-fluid">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="hero-wave">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320" preserveAspectRatio="none">
                <path fill="#ffffff" fill-opacity="1" d="M0,192L48,197.3C96,203,192,213,288,208C384,203,480,181,576,181.3C672,181,768,203,864,213.3C960,224,1056,224,1152,213.3C1248,203,1344,181,1392,170.7L1440,160L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
            </svg>
        </div>
    </section>

    <section class="how-it-works section-padding">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold mb-3">Как это <span class="gradient-text">работает?</span></h2>
                <p class="lead text-muted mx-auto" style="max-width: 600px;">Три простых шага к здоровой и активной жизни</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="step-card text-center">
                        <div class="step-number">01</div>
                        <div class="step-icon">
                            <i class="fas fa-clipboard-list"></i>
                        </div>
                        <h4>Выбери привычки</h4>
                        <p class="text-muted">Выбери из списка полезных привычек или создай свои персональные задания</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-card text-center">
                        <div class="step-number">02</div>
                        <div class="step-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <h4>Выполняй ежедневно</h4>
                        <p class="text-muted">Отмечай выполненные привычки и получай XP за каждое действие</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-card text-center">
                        <div class="step-number">03</div>
                        <div class="step-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h4>Прокачивай уровень</h4>
                        <p class="text-muted">Набирай очки, открывай достижения и становись лучшим в рейтинге</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="features-section section-padding bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold mb-3">Почему <span class="gradient-text">HealthyLife?</span></h2>
                <p class="lead text-muted mx-auto" style="max-width: 600px;">Всё, что нужно для формирования здоровых привычек</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-gamepad"></i>
                        </div>
                        <h4>Геймификация</h4>
                        <p class="text-muted">Система уровней, достижений и наград превращает заботу о здоровье в увлекательное приключение</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-chart-simple"></i>
                        </div>
                        <h4>Отслеживание прогресса</h4>
                        <p class="text-muted">Наглядная статистика и графики показывают твой рост и мотивируют двигаться дальше</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h4>Сообщество</h4>
                        <p class="text-muted">Соревнуйся с друзьями, делись достижениями и поддерживай друг друга</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-newspaper"></i>
                        </div>
                        <h4>База знаний</h4>
                        <p class="text-muted">Полезные статьи о здоровье, питании и fitness от экспертов</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-calendar-week"></i>
                        </div>
                        <h4>Ежедневные челленджи</h4>
                        <p class="text-muted">Новые задания каждый день для поддержания мотивации</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h4>Адаптивный дизайн</h4>
                        <p class="text-muted">Удобный интерфейс на любом устройстве - компьютере, планшете или телефоне</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="benefits-slider-section section-padding">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold mb-3">
                    <i class="fas fa-gem text-success me-2"></i>
                    Преимущества <span class="gradient-text">платформы</span>
                </h2>
                <p class="lead text-muted mx-auto" style="max-width: 600px;">Всё, что нужно для твоего здорового будущего</p>
            </div>

            <div class="slider-container">
                <div class="slider-wrapper">
                    <div class="slider-track" id="sliderTrack">
                        <div class="slide-card">
                            <div class="slide-image">
                                <img src="https://cdn-icons-png.flaticon.com/512/2910/2910791.png" alt="Здоровое питание">
                            </div>
                            <div class="slide-content">
                                <div class="slide-icon">
                                    <i class="fas fa-apple-alt"></i>
                                </div>
                                <h3>Правильное питание</h3>
                                <p>Сбалансированные рекомендации по питанию и полезные рецепты для поддержания здоровья</p>
                                <div class="slide-stats">
                                    <span><i class="fas fa-check-circle"></i> 150+ рецептов</span>
                                    <span><i class="fas fa-users"></i> 500+ пользователей</span>
                                </div>
                            </div>
                        </div>
                        <div class="slide-card">
                            <div class="slide-image">
                                <img src="https://cdn-icons-png.flaticon.com/512/2964/2964306.png" alt="Фитнес">
                            </div>
                            <div class="slide-content">
                                <div class="slide-icon">
                                    <i class="fas fa-running"></i>
                                </div>
                                <h3>Активный образ жизни</h3>
                                <p>Ежедневные тренировки, зарядка и физическая активность для поддержания тонуса</p>
                                <div class="slide-stats">
                                    <span><i class="fas fa-check-circle"></i> 50+ упражнений</span>
                                    <span><i class="fas fa-fire"></i> 10 000+ сожжено калорий</span>
                                </div>
                            </div>
                        </div>
                        <div class="slide-card">
                            <div class="slide-image">
                                <img src="https://cdn-icons-png.flaticon.com/512/3014/3014579.png" alt="Медитация">
                            </div>
                            <div class="slide-content">
                                <div class="slide-icon">
                                    <i class="fas fa-peace"></i>
                                </div>
                                <h3>Ментальное здоровье</h3>
                                <p>Практики медитации, дыхательные упражнения и советы для гармонии</p>
                                <div class="slide-stats">
                                    <span><i class="fas fa-check-circle"></i> 30+ медитаций</span>
                                    <span><i class="fas fa-smile"></i> 95% довольны</span>
                                </div>
                            </div>
                        </div>
                        <div class="slide-card">
                            <div class="slide-image">
                                <img src="https://cdn-icons-png.flaticon.com/512/2920/2920244.png" alt="Сон">
                            </div>
                            <div class="slide-content">
                                <div class="slide-icon">
                                    <i class="fas fa-moon"></i>
                                </div>
                                <h3>Здоровый сон</h3>
                                <p>Советы по улучшению качества сна и режиму дня для восстановления энергии</p>
                                <div class="slide-stats">
                                    <span><i class="fas fa-check-circle"></i> 8 часов норма</span>
                                    <span><i class="fas fa-chart-line"></i> +40% энергии</span>
                                </div>
                            </div>
                        </div>
                        <div class="slide-card">
                            <div class="slide-image">
                                <img src="https://cdn-icons-png.flaticon.com/512/3094/3094792.png" alt="Вода">
                            </div>
                            <div class="slide-content">
                                <div class="slide-icon">
                                    <i class="fas fa-tint"></i>
                                </div>
                                <h3>Водный баланс</h3>
                                <p>Контроль потребления воды и напоминания для поддержания водного баланса</p>
                                <div class="slide-stats">
                                    <span><i class="fas fa-check-circle"></i> 2 литра в день</span>
                                    <span><i class="fas fa-heart"></i> Здоровье почек</span>
                                </div>
                            </div>
                        </div>
                        <div class="slide-card">
                            <div class="slide-image">
                                <img src="https://cdn-icons-png.flaticon.com/512/2103/2103745.png" alt="Мотивация">
                            </div>
                            <div class="slide-content">
                                <div class="slide-icon">
                                    <i class="fas fa-star"></i>
                                </div>
                                <h3>Мотивация</h3>
                                <p>Ежедневные цитаты, достижения и система наград для поддержания духа</p>
                                <div class="slide-stats">
                                    <span><i class="fas fa-check-circle"></i> 50+ достижений</span>
                                    <span><i class="fas fa-trophy"></i> 1000+ наград выдано</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="slider-pagination" id="sliderPagination"></div>

                <button class="slider-nav prev" id="sliderPrev">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="slider-nav next" id="sliderNext">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </section>

    <style>
        .benefits-slider-section {
            background: linear-gradient(135deg, #f8fff8 0%, #e8f5e9 100%);
            position: relative;
            overflow: hidden;
        }

        .benefits-slider-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -30%;
            width: 80%;
            height: 200%;
            background: radial-gradient(circle, rgba(46,125,50,0.03) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .slider-container {
            position: relative;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px 60px;
            user-select: none;
        }

        .slider-wrapper {
            overflow: hidden;
            border-radius: 30px;
        }

        .slider-track {
            display: flex;
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            gap: 24px;
        }

        .slide-card {
            flex: 0 0 calc(33.333% - 16px);
            min-width: 0;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.4s ease;
            cursor: pointer;
            border: 1px solid rgba(46, 125, 50, 0.1);
        }

        .slide-card:hover {
            transform: translateY(-8px);
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 20px 40px rgba(46, 125, 50, 0.15);
            border-color: rgba(46, 125, 50, 0.3);
        }

        .slide-image {
            height: 200px;
            overflow: hidden;
            background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .slide-image img {
            width: 120px;
            height: 120px;
            object-fit: contain;
            transition: transform 0.4s ease;
        }

        .slide-card:hover .slide-image img {
            transform: scale(1.1) rotate(5deg);
        }

        .slide-content {
            padding: 24px;
            text-align: center;
        }

        .slide-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #2e7d32 0%, #66bb6a 100%);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: -44px auto 16px;
            position: relative;
            box-shadow: 0 10px 20px rgba(46, 125, 50, 0.3);
        }

        .slide-icon i {
            font-size: 28px;
            color: white;
        }

        .slide-content h3 {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 12px;
            color: #2e7d32;
        }

        .slide-content p {
            color: #666;
            font-size: 0.9rem;
            line-height: 1.5;
            margin-bottom: 16px;
        }

        .slide-stats {
            display: flex;
            justify-content: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .slide-stats span {
            font-size: 0.8rem;
            color: #2e7d32;
            background: rgba(46, 125, 50, 0.1);
            padding: 5px 12px;
            border-radius: 20px;
            transition: all 0.3s ease;
        }

        .slide-stats span i {
            margin-right: 5px;
            font-size: 0.75rem;
        }

        .slide-card:hover .slide-stats span {
            background: rgba(46, 125, 50, 0.2);
        }

        .slider-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 44px;
            height: 44px;
            background: white;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .slider-nav i {
            font-size: 20px;
            color: #2e7d32;
        }

        .slider-nav:hover {
            background: #2e7d32;
            transform: translateY(-50%) scale(1.1);
        }

        .slider-nav:hover i {
            color: white;
        }

        .slider-nav.prev {
            left: 0;
        }

        .slider-nav.next {
            right: 0;
        }

        .slider-pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 30px;
        }

        .pagination-dot {
            width: 10px;
            height: 10px;
            background: rgba(46, 125, 50, 0.3);
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .pagination-dot.active {
            width: 28px;
            background: #2e7d32;
            border-radius: 10px;
        }

        .pagination-dot:hover {
            background: #2e7d32;
        }

        @media (max-width: 1024px) {
            .slide-card {
                flex: 0 0 calc(50% - 12px);
            }

            .slider-container {
                padding: 20px 50px;
            }
        }

        @media (max-width: 768px) {
            .slide-card {
                flex: 0 0 100%;
            }

            .slider-container {
                padding: 20px 40px;
            }

            .slider-nav {
                width: 36px;
                height: 36px;
            }

            .slider-nav i {
                font-size: 16px;
            }
        }

        @keyframes autoPlayProgress {
            from {
                transform: scaleX(1);
            }
            to {
                transform: scaleX(0);
            }
        }

        .slider-container.auto-playing .slider-track {
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const track = document.getElementById('sliderTrack');
            const cards = document.querySelectorAll('.slide-card');
            const prevBtn = document.getElementById('sliderPrev');
            const nextBtn = document.getElementById('sliderNext');
            const pagination = document.getElementById('sliderPagination');

            let currentIndex = 0;
            let autoPlayInterval;
            let cardsPerView = 3;
            let totalCards = cards.length;
            let isAnimating = false;

            function updateCardsPerView() {
                if (window.innerWidth <= 768) {
                    cardsPerView = 1;
                } else if (window.innerWidth <= 1024) {
                    cardsPerView = 2;
                } else {
                    cardsPerView = 3;
                }
                updateSlider();
            }

            function updateSlider() {
                const cardWidth = cards[0]?.offsetWidth + 24 || 0; // 24 - gap
                const offset = -(currentIndex * cardWidth);
                track.style.transform = `translateX(${offset}px)`;
                updatePagination();
            }

            function updatePagination() {
                const totalDots = Math.ceil(totalCards / cardsPerView);
                const activeDot = Math.floor(currentIndex / cardsPerView);

                document.querySelectorAll('.pagination-dot').forEach((dot, i) => {
                    dot.classList.toggle('active', i === activeDot);
                });
            }

            function createPagination() {
                const totalDots = Math.ceil(totalCards / cardsPerView);
                pagination.innerHTML = '';
                for (let i = 0; i < totalDots; i++) {
                    const dot = document.createElement('div');
                    dot.classList.add('pagination-dot');
                    if (i === 0) dot.classList.add('active');
                    dot.addEventListener('click', () => goToSlide(i * cardsPerView));
                    pagination.appendChild(dot);
                }
            }

            function goToSlide(index, animate = true) {
                if (isAnimating) return;

                const maxIndex = Math.ceil(totalCards / cardsPerView) * cardsPerView - cardsPerView;
                if (index < 0) index = 0;
                if (index > maxIndex) index = maxIndex;

                currentIndex = index;

                if (animate) {
                    isAnimating = true;
                    setTimeout(() => {
                        isAnimating = false;
                    }, 600);
                }

                updateSlider();
                resetAutoPlay();
            }

            function nextSlide() {
                let nextIndex = currentIndex + cardsPerView;
                const maxIndex = Math.ceil(totalCards / cardsPerView) * cardsPerView;
                if (nextIndex >= maxIndex) {
                    nextIndex = 0;
                }
                goToSlide(nextIndex);
            }

            function prevSlide() {
                let prevIndex = currentIndex - cardsPerView;
                if (prevIndex < 0) {
                    const maxIndex = Math.ceil(totalCards / cardsPerView) * cardsPerView - cardsPerView;
                    prevIndex = maxIndex;
                }
                goToSlide(prevIndex);
            }

            function startAutoPlay() {
                stopAutoPlay();
                autoPlayInterval = setInterval(() => {
                    if (!isAnimating) {
                        nextSlide();
                    }
                }, 5000);
            }

            function stopAutoPlay() {
                if (autoPlayInterval) {
                    clearInterval(autoPlayInterval);
                    autoPlayInterval = null;
                }
            }

            function resetAutoPlay() {
                stopAutoPlay();
                startAutoPlay();
            }

            prevBtn.addEventListener('click', () => {
                prevSlide();
                resetAutoPlay();
            });

            nextBtn.addEventListener('click', () => {
                nextSlide();
                resetAutoPlay();
            });

            const container = document.querySelector('.slider-container');
            container.addEventListener('mouseenter', stopAutoPlay);
            container.addEventListener('mouseleave', startAutoPlay);

            let resizeTimeout;
            window.addEventListener('resize', () => {
                clearTimeout(resizeTimeout);
                resizeTimeout = setTimeout(() => {
                    updateCardsPerView();
                    createPagination();
                    const maxIndex = Math.ceil(totalCards / cardsPerView) * cardsPerView - cardsPerView;
                    if (currentIndex > maxIndex) {
                        currentIndex = maxIndex;
                        updateSlider();
                    }
                }, 200);
            });

            updateCardsPerView();
            createPagination();
            startAutoPlay();

            cards.forEach(card => {
                card.addEventListener('click', function() {
                    const title = this.querySelector('h3').textContent;
                    const description = this.querySelector('p').textContent;
                    toastr.info(`${title}\n${description}`, 'Узнайте больше!', {
                        timeOut: 4000,
                        closeButton: true,
                        progressBar: true
                    });
                });
            });
        });
    </script>
    <section class="top-users-section section-padding">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold mb-3">🏆 Лидеры <span class="gradient-text">рейтинга</span></h2>
                <p class="lead text-muted mx-auto" style="max-width: 600px;">Лучшие участники нашего сообщества</p>
            </div>
            <div class="row justify-content-center">
                <?php
                $topUsers = \app\models\User::find()
                    ->orderBy(['total_xp' => SORT_DESC])
                    ->limit(3)
                    ->all();
                ?>
                <div class="col-md-10">
                    <div class="top-users-grid">
                        <?php foreach ($topUsers as $index => $user): ?>
                            <div class="top-user-card <?= $index == 0 ? 'first' : ($index == 1 ? 'second' : 'third') ?>">
                                <div class="position-badge"><?= $index + 1 ?></div>
                                <img src="<?= $user->getAvatarUrl() ?>" class="top-user-avatar" alt="<?= Html::encode($user->username) ?>">
                                <h5 class="mt-2 mb-0"><?= Html::encode($user->username) ?></h5>
                                <small class="text-muted">Уровень <?= $user->level ?></small>
                                <div class="mt-2">
                                    <strong class="text-success"><?= number_format($user->total_xp, 0, ',', ' ') ?></strong> XP
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <div class="text-center mt-4">
                <?= Html::a('Смотреть полный рейтинг →', ['leaderboard/index'], ['class' => 'btn btn-outline-success rounded-pill px-4']) ?>
            </div>
        </div>
    </section>
    <section class="cta-section">
        <div class="container">
            <div class="cta-card text-center">
                <h2 class="display-5 fw-bold mb-3">Готов начать свой путь к здоровью?</h2>
                <p class="lead mb-4 opacity-75">Присоединяйся к сообществу здоровых и активных людей прямо сейчас!</p>
                <?php if (Yii::$app->user->isGuest): ?>
                    <?= Html::a('<i class="fas fa-user-plus me-2"></i> Создать аккаунт', ['site/register'], ['class' => 'btn btn-light btn-lg rounded-pill px-5']) ?>
                <?php else: ?>
                    <?= Html::a('<i class="fas fa-check-circle me-2"></i> Перейти к привычкам', ['profile/index'], ['class' => 'btn btn-light btn-lg rounded-pill px-5']) ?>
                <?php endif; ?>
            </div>
        </div>
    </section>
</div>

<style>
    .site-index {
        overflow-x: hidden;
    }

    .section-padding {
        padding: 80px 0;
    }

    .gradient-text {
        background: linear-gradient(135deg, #2e7d32 0%, #66bb6a 100%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .hero-section {
        background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
        position: relative;
        min-height: 100vh;
        display: flex;
        align-items: center;
    }

    .hero-wave {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        line-height: 0;
    }

    .hero-wave svg {
        width: 100%;
        height: auto;
    }

    .hero-content {
        animation: fadeInUp 0.8s ease-out;
        position: relative;
        z-index: 2;
    }

    .hero-badge .badge {
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    .hero-illustration {
        position: relative;
        min-height: 400px;
        animation: fadeInRight 0.8s ease-out;
        z-index: 1;
    }

    .main-illustration {
        text-align: center;
        animation: floatAnimation 3s ease-in-out infinite;
    }

    .main-illustration img {
        max-width: 350px;
        filter: drop-shadow(0 20px 30px rgba(0,0,0,0.1));
        position: relative;
        z-index: 2;
    }

    .step-card {
        background: white;
        border-radius: 30px;
        padding: 40px 30px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    }

    .step-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }

    .step-number {
        position: absolute;
        top: 20px;
        right: 20px;
        font-size: 48px;
        font-weight: 800;
        opacity: 0.1;
        color: #2e7d32;
    }

    .step-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
    }

    .step-icon i {
        font-size: 36px;
        color: #2e7d32;
    }

    .feature-card {
        background: white;
        border-radius: 20px;
        padding: 30px;
        text-align: center;
        transition: all 0.3s ease;
        height: 100%;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    .feature-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    }

    .feature-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #2e7d32 0%, #66bb6a 100%);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
    }

    .feature-icon i {
        font-size: 32px;
        color: white;
    }

    .top-users-grid {
        display: flex;
        justify-content: center;
        align-items: flex-end;
        gap: 30px;
        flex-wrap: wrap;
    }

    .top-user-card {
        text-align: center;
        padding: 20px;
        border-radius: 30px;
        background: white;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        position: relative;
        flex: 1;
        max-width: 250px;
    }

    .top-user-card.first {
        transform: scale(1.05);
        background: linear-gradient(135deg, #fff 0%, #fff8e7 100%);
        border: 2px solid #ffd700;
    }

    .top-user-card .position-badge {
        position: absolute;
        top: -15px;
        left: 50%;
        transform: translateX(-50%);
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 20px;
        color: #856404;
    }

    .top-user-card.second .position-badge {
        background: linear-gradient(135deg, #c0c0c0 0%, #e0e0e0 100%);
        color: #495057;
    }

    .top-user-card.third .position-badge {
        background: linear-gradient(135deg, #cd7f32 0%, #ffb347 100%);
        color: white;
    }

    .top-user-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #2e7d32;
        margin-top: 10px;
    }

    .cta-section {
        padding: 60px 0 80px;
    }

    .cta-card {
        background: linear-gradient(135deg, #2e7d32 0%, #43a047 100%);
        border-radius: 40px;
        padding: 60px 40px;
        color: white;
        box-shadow: 0 20px 40px rgba(46,125,50,0.3);
        position: relative;
        z-index: 2;
    }

    .cta-card .btn-light {
        background: white;
        color: #2e7d32;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .cta-card .btn-light:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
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

    @keyframes fadeInRight {
        from {
            opacity: 0;
            transform: translateX(30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes floatAnimation {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(-15px);
        }
    }

    .hero-stats {
        position: relative;
        z-index: 10;
        background: transparent;
    }

    .hero-stats .stat-item {
        background: rgba(255,255,255,0.9);
        border-radius: 15px;
        padding: 10px;
        backdrop-filter: blur(5px);
    }

    @media (max-width: 768px) {
        .section-padding {
            padding: 50px 0;
        }

        .hero-section {
            min-height: auto;
            padding: 60px 0;
        }

        .hero-content {
            text-align: center;
            margin-bottom: 40px;
        }

        .display-3 {
            font-size: 36px;
        }

        .hero-stats .stat-item {
            background: white;
        }

        .top-user-card.first {
            transform: scale(1);
            order: -1;
        }

        .top-users-grid {
            flex-direction: column;
            align-items: center;
        }

        .step-card, .feature-card {
            margin: 0 15px;
        }

        .cta-card {
            padding: 40px 20px;
        }

        .cta-card h2 {
            font-size: 28px;
        }
    }

    @media (max-width: 576px) {
        .hero-buttons .btn {
            display: block;
            width: 100%;
            margin: 10px 0;
        }

        .hero-stats .stat-item {
            text-align: center;
        }

        .main-illustration img {
            max-width: 250px;
        }

        .hero-illustration {
            min-height: 300px;
        }
    }
</style>