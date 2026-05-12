<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Контакты';
?>

<div class="site-contact">
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-3">
                    <i class="fas fa-envelope text-success me-2"></i>
                    Свяжитесь с нами
                </h1>
                <p class="lead text-muted mb-4">
                    Есть вопросы, предложения или нужна помощь? Мы всегда рады услышать вас!
                </p>

                <div class="mb-5">
                    <h5 class="mb-3"><i class="fas fa-map-marker-alt text-success me-2"></i> Адрес</h5>
                    <p class="text-muted">г. Москва, ул. Здоровья, д. 15<br>Бизнес-центр "HealthyLife", офис 305</p>

                    <h5 class="mb-3 mt-4"><i class="fas fa-phone text-success me-2"></i> Телефон</h5>
                    <p class="text-muted">+7 (495) 123-45-67<br>+7 (800) 555-35-35 (бесплатно по России)</p>

                    <h5 class="mb-3 mt-4"><i class="fas fa-envelope text-success me-2"></i> Email</h5>
                    <p class="text-muted">info@healthylife.ru<br>support@healthylife.ru</p>

                    <h5 class="mb-3 mt-4"><i class="fas fa-clock text-success me-2"></i> Режим работы</h5>
                    <p class="text-muted">Пн-Пт: 9:00 - 20:00<br>Сб: 10:00 - 18:00<br>Вс: выходной</p>
                </div>

                <div class="d-flex gap-3">
                    <a href="#" class="btn btn-outline-success rounded-pill px-4">
                        <i class="fab fa-vk me-1"></i> VK
                    </a>
                    <a href="#" class="btn btn-outline-success rounded-pill px-4">
                        <i class="fab fa-telegram me-1"></i> Telegram
                    </a>
                    <a href="#" class="btn btn-outline-success rounded-pill px-4">
                        <i class="fab fa-instagram me-1"></i> Instagram
                    </a>
                </div>
            </div>
        <div class="mt-5">
            <div class="card border-0 shadow-sm overflow-hidden">
                <iframe
                        src="https://yandex.ru/map-widget/v1/?um=constructor%3A1&source=constructor"
                        width="100%"
                        height="300"
                        frameborder="0"
                        style="border:0;">
                </iframe>
            </div>
        </div>
    </div>
</div>

<style>
    .site-contact .form-control:focus {
        border-color: #2ecc71;
        box-shadow: 0 0 0 0.2rem rgba(46,204,113,0.25);
    }
    .site-contact .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .site-contact .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1) !important;
    }
</style>