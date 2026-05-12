<?php
use yii\helpers\Html;

$this->title = 'Правила использования';
?>

<div class="site-rules">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h1 class="display-4 fw-bold mb-3">
                <i class="fas fa-file-alt text-success me-2"></i>
                Правила платформы
            </h1>
            <p class="lead text-muted mx-auto" style="max-width: 700px;">
                Пожалуйста, ознакомьтесь с правилами использования нашего сервиса
            </p>
            <div class="alert alert-success bg-opacity-25 border-0 mt-3">
                <i class="fas fa-calendar-alt me-2"></i> Последнее обновление: <?= date('d.m.Y') ?>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-3 mb-4">
                <div class="list-group sticky-top" style="top: 100px;">
                    <a href="#section1" class="list-group-item list-group-item-action border-0 rounded-pill mb-2">
                        <i class="fas fa-check-circle text-success me-2"></i> 1. Общие положения
                    </a>
                    <a href="#section2" class="list-group-item list-group-item-action border-0 rounded-pill mb-2">
                        <i class="fas fa-user text-success me-2"></i> 2. Регистрация и аккаунт
                    </a>
                    <a href="#section3" class="list-group-item list-group-item-action border-0 rounded-pill mb-2">
                        <i class="fas fa-gamepad text-success me-2"></i> 3. Геймификация
                    </a>
                    <a href="#section4" class="list-group-item list-group-item-action border-0 rounded-pill mb-2">
                        <i class="fas fa-shield-alt text-success me-2"></i> 4. Запрещенные действия
                    </a>
                    <a href="#section5" class="list-group-item list-group-item-action border-0 rounded-pill mb-2">
                        <i class="fas fa-database text-success me-2"></i> 5. Конфиденциальность
                    </a>
                    <a href="#section6" class="list-group-item list-group-item-action border-0 rounded-pill mb-2">
                        <i class="fas fa-gavel text-success me-2"></i> 6. Ответственность
                    </a>
                </div>
            </div>

            <div class="col-lg-9">
                <div class="bg-white rounded-4 p-5 shadow-sm mb-4" id="section1">
                    <h2 class="h3 mb-4">1. Общие положения</h2>
                    <p>1.1. Настоящие Правила являются официальным документом, регламентирующим использование платформы HealthyLife.</p>
                    <p>1.2. Используя сервис, вы соглашаетесь с данными Правилами.</p>
                    <p>1.3. Администрация оставляет за собой право вносить изменения в Правила без предварительного уведомления.</p>
                    <p>1.4. Платформа предназначена для пользователей старше 14 лет.</p>
                </div>

                <div class="bg-white rounded-4 p-5 shadow-sm mb-4" id="section2">
                    <h2 class="h3 mb-4">2. Регистрация и аккаунт</h2>
                    <p>2.1. Для использования всех функций платформы необходима регистрация.</p>
                    <p>2.2. Пользователь обязуется предоставлять достоверную информацию при регистрации.</p>
                    <p>2.3. Один пользователь может иметь только один аккаунт.</p>
                    <p>2.4. Пользователь несет ответственность за сохранность своих учетных данных.</p>
                    <p>2.5. Администрация имеет право заблокировать аккаунт при нарушении Правил.</p>
                </div>

                <div class="bg-white rounded-4 p-5 shadow-sm mb-4" id="section3">
                    <h2 class="h3 mb-4">3. Геймификация и начисление XP</h2>
                    <p>3.1. Очки опыта (XP) начисляются за выполнение привычек.</p>
                    <p>3.2. Запрещается искусственное накручивание показателей.</p>
                    <p>3.3. Администрация может аннулировать нечестно полученные очки.</p>
                    <p>3.4. Уровни и достижения не подлежат передаче другим пользователям.</p>
                    <p>3.5. В случае обнаружения ошибок в начислении, просьба сообщить в поддержку.</p>
                </div>

                <div class="bg-white rounded-4 p-5 shadow-sm mb-4" id="section4">
                    <h2 class="h3 mb-4">4. Запрещенные действия</h2>
                    <p>4.1. Запрещено использовать несколько аккаунтов для накрутки.</p>
                    <p>4.2. Запрещена публикация оскорбительного или неуместного контента.</p>
                    <p>4.3. Запрещены любые попытки взлома или несанкционированного доступа.</p>
                    <p>4.4. Запрещено распространение спама и рекламы без согласования.</p>
                    <p>4.5. Запрещено вводить пользователей в заблуждение относительно здоровья.</p>
                </div>

                <div class="bg-white rounded-4 p-5 shadow-sm mb-4" id="section5">
                    <h2 class="h3 mb-4">5. Конфиденциальность</h2>
                    <p>5.1. Мы не передаем личные данные третьим лицам без согласия пользователя.</p>
                    <p>5.2. Данные о прогрессе могут быть использованы в обезличенном виде для статистики.</p>
                    <p>5.3. Пользователь может удалить свой аккаунт и все данные в любой момент.</p>
                    <p>5.4. Мы использует cookies для улучшения работы сайта.</p>
                </div>

                <div class="bg-white rounded-4 p-5 shadow-sm" id="section6">
                    <h2 class="h3 mb-4">6. Ответственность</h2>
                    <p>6.1. Администрация не несет ответственности за результаты использования платформы.</p>
                    <p>6.2. Перед изменением образа жизни рекомендуется консультация специалиста.</p>
                    <p>6.3. Администрация не гарантирует бесперебойную работу сервиса.</p>
                    <p>6.4. Пользователь несет ответственность за достоверность вносимых данных.</p>
                    <p>6.5. Спорные вопросы решаются через обращение в службу поддержки.</p>
                </div>

                <div class="alert alert-success mt-4">
                    <i class="fas fa-heart me-2"></i>
                    Будьте здоровы и счастливы вместе с HealthyLife!
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.list-group-item').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });
</script>

<style>
    .site-rules .bg-white {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .site-rules .bg-white:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1) !important;
    }
    .site-rules .list-group-item {
        transition: all 0.3s ease;
    }
    .site-rules .list-group-item:hover {
        background: #e8f5e9;
        transform: translateX(5px);
    }
</style>