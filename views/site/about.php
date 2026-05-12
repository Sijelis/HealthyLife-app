<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'О нас';
?>

<div class="site-about">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h1 class="display-4 fw-bold mb-3">
                <i class="fas fa-heartbeat text-success me-2"></i>
                О платформе HealthyLife
            </h1>
            <p class="lead text-muted mx-auto" style="max-width: 700px;">
                Мы создаём сообщество людей, которые хотят изменить свою жизнь к лучшему через здоровые привычки
            </p>
        </div>

        <div class="row align-items-center mb-5">
            <div class="col-lg-6">
                <div class="p-4">
                    <h2 class="h3 mb-3">Наша миссия</h2>
                    <p class="text-muted">Сделать здоровый образ жизни доступным, увлекательным и мотивирующим для каждого. Мы верим, что маленькие шаги каждый день приводят к большим изменениям.</p>
                    <div class="mt-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-success bg-opacity-10 rounded-circle p-3 me-3">
                                <i class="fas fa-check-circle text-success fa-2x"></i>
                            </div>
                            <div>
                                <strong>75%</strong> пользователей отмечают улучшение самочувствия
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-success bg-opacity-10 rounded-circle p-3 me-3">
                                <i class="fas fa-fire text-success fa-2x"></i>
                            </div>
                            <div>
                                <strong>10 000+</strong> выполненных привычек
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="bg-success bg-opacity-10 rounded-circle p-3 me-3">
                                <i class="fas fa-trophy text-success fa-2x"></i>
                            </div>
                            <div>
                                <strong>500+</strong> полученных достижений
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <?= Html::img('https://cdn-icons-png.flaticon.com/512/2910/2910791.png', [
                    'alt' => 'Здоровый образ жизни',
                    'style' => 'max-width: 100%; height: auto;',
                    'class' => 'img-fluid'
                ]) ?>
            </div>
        </div>

        <div class="bg-white rounded-4 p-5 mb-5 shadow-sm">
            <h2 class="text-center mb-4">Наши ценности</h2>
            <div class="row g-4">
                <div class="col-md-4 text-center">
                    <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex p-3 mb-3">
                        <i class="fas fa-star text-success fa-3x"></i>
                    </div>
                    <h5>Геймификация</h5>
                    <p class="text-muted small">Превращаем полезные привычки в увлекательную игру с уровнями и достижениями</p>
                </div>
                <div class="col-md-4 text-center">
                    <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex p-3 mb-3">
                        <i class="fas fa-users text-success fa-3x"></i>
                    </div>
                    <h5>Сообщество</h5>
                    <p class="text-muted small">Поддержка единомышленников и здоровая конкуренция</p>
                </div>
                <div class="col-md-4 text-center">
                    <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex p-3 mb-3">
                        <i class="fas fa-chart-line text-success fa-3x"></i>
                    </div>
                    <h5>Прогресс</h5>
                    <p class="text-muted small">Отслеживай свой рост и радуйся каждому достижению</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .site-about .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .site-about .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1) !important;
    }
</style>