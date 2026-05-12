<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var app\models\RegisterForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Регистрация';
?>

<div class="site-register">
    <div class="register-background">
        <div class="animated-bg"></div>
    </div>

    <div class="container py-5">
        <div class="row min-vh-100 align-items-center justify-content-center">
            <div class="col-lg-5 col-md-7">
                <div class="text-center mb-4">
                    <div class="logo-wrapper mb-3">
                        <div class="logo-icon">
                            <i class="fas fa-seedling"></i>
                        </div>
                    </div>
                    <h1 class="register-title">Начни свой путь!</h1>
                    <p class="register-subtitle">Присоединяйся к сообществу здоровых людей</p>
                </div>

                <div class="register-card">
                    <div class="card-body p-4 p-lg-5">
                        <div class="benefits-banner mb-4">
                            <div class="row text-center">
                                <div class="col-4">
                                    <i class="fas fa-trophy"></i>
                                    <small>Уровни</small>
                                </div>
                                <div class="col-4">
                                    <i class="fas fa-fire"></i>
                                    <small>Стрики</small>
                                </div>
                                <div class="col-4">
                                    <i class="fas fa-medal"></i>
                                    <small>Ачивки</small>
                                </div>
                            </div>
                        </div>

                        <?php $form = ActiveForm::begin([
                            'id' => 'register-form',
                            'fieldConfig' => [
                                'template' => "{label}\n{input}\n{error}",
                                'labelOptions' => ['class' => 'form-label fw-semibold'],
                                'inputOptions' => ['class' => 'form-control register-input'],
                                'errorOptions' => ['class' => 'invalid-feedback'],
                            ],
                        ]); ?>

                        <div class="mb-3">
                            <?= $form->field($model, 'username')->textInput([
                                'autofocus' => true,
                                'placeholder' => 'Как к вам обращаться?',
                                'class' => 'form-control register-input'
                            ])->label('<i class="fas fa-user me-2"></i>Имя пользователя') ?>
                        </div>

                        <div class="mb-3">
                            <?= $form->field($model, 'email')->textInput([
                                'placeholder' => 'example@mail.com',
                                'class' => 'form-control register-input'
                            ])->label('<i class="fas fa-envelope me-2"></i>Email') ?>
                        </div>

                        <div class="mb-4">
                            <?= $form->field($model, 'password')->passwordInput([
                                'placeholder' => 'Минимум 6 символов',
                                'class' => 'form-control register-input'
                            ])->label('<i class="fas fa-lock me-2"></i>Пароль') ?>
                        </div>

                        <div class="form-group mb-4">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="agreeTerms" required>
                                <label class="form-check-label" for="agreeTerms">
                                    Я согласен с <a href="#" class="terms-link">условиями использования</a>
                                </label>
                            </div>
                        </div>

                        <div class="d-grid gap-3">
                            <?= Html::submitButton(
                                '<i class="fas fa-user-plus me-2"></i> Зарегистрироваться',
                                ['class' => 'btn btn-register', 'name' => 'register-button']
                            ) ?>

                            <div class="text-center">
                                <span class="text-muted">Уже есть аккаунт?</span>
                                <?= Html::a('Войти', ['site/login'], [
                                    'class' => 'btn-login-link ms-2'
                                ]) ?>
                            </div>
                        </div>

                        <?php ActiveForm::end(); ?>
                    </div>
                </div>

                <!-- Мотивационная цитата -->
                <div class="text-center mt-4">
                    <p class="motivation-text">
                        <i class="fas fa-quote-left me-2"></i>
                        Лучший момент начать здоровую жизнь — СЕЙЧАС
                        <i class="fas fa-quote-right ms-2"></i>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .site-register {
        min-height: 100vh;
        background: linear-gradient(135deg, #0d3b1f 0%, #1e8a3e 50%, #2ecc71 100%);
        position: relative;
        overflow-x: hidden;
    }

    .register-background {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 0;
        overflow: hidden;
    }

    .animated-bg {
        position: absolute;
        width: 200%;
        height: 200%;
        top: -50%;
        left: -50%;
        background: radial-gradient(circle, rgba(255,255,255,0.08) 1px, transparent 1px);
        background-size: 50px 50px;
        animation: moveBackground 20s linear infinite;
    }

    @keyframes moveBackground {
        0% {
            transform: translate(0, 0);
        }
        100% {
            transform: translate(100px, 100px);
        }
    }

    .logo-wrapper {
        text-align: center;
    }

    .logo-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #fff 0%, #e8f5e9 100%);
        border-radius: 50%;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        animation: float 3s ease-in-out infinite;
    }

    .logo-icon i {
        font-size: 40px;
        color: #27ae60;
    }

    @keyframes float {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(-10px);
        }
    }

    .register-title {
        font-size: 32px;
        font-weight: 700;
        color: white;
        text-shadow: 0 2px 10px rgba(0,0,0,0.2);
        margin-bottom: 10px;
    }

    .register-subtitle {
        color: rgba(255,255,255,0.9);
        font-size: 14px;
    }

    .register-card {
        background: rgba(255,255,255,0.98);
        border-radius: 24px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        backdrop-filter: blur(10px);
        transition: all 0.3s ease;
        border: 1px solid rgba(255,255,255,0.2);
    }

    .register-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 25px 50px rgba(0,0,0,0.2);
    }

    .benefits-banner {
        background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
        border-radius: 16px;
        padding: 12px;
    }

    .benefits-banner i {
        font-size: 20px;
        color: #27ae60;
        margin-bottom: 4px;
        display: block;
    }

    .benefits-banner small {
        font-size: 11px;
        color: #2c3e2f;
        font-weight: 500;
    }

    .register-input {
        border: 1px solid #e0e0e0;
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 14px;
        transition: all 0.3s ease;
        background: #f8f9fa;
    }

    .register-input:focus {
        border-color: #27ae60;
        box-shadow: 0 0 0 3px rgba(39,174,96,0.1);
        background: white;
    }

    .form-label {
        color: #2c3e2f;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .form-label i {
        color: #27ae60;
        width: 20px;
    }

    .form-check-input {
        width: 18px;
        height: 18px;
        margin-top: 2px;
        cursor: pointer;
    }

    .form-check-input:checked {
        background-color: #27ae60;
        border-color: #27ae60;
    }

    .form-check-label {
        font-size: 13px;
        cursor: pointer;
        color: #555;
    }

    .terms-link {
        color: #27ae60;
        text-decoration: none;
        font-weight: 500;
    }

    .terms-link:hover {
        text-decoration: underline;
    }

    .btn-register {
        background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
        border: none;
        color: white;
        padding: 12px;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 600;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .btn-register:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(39,174,96,0.4);
        color: white;
    }

    .btn-register::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }

    .btn-register:hover::before {
        width: 300px;
        height: 300px;
    }

    .btn-login-link {
        color: #27ae60;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        position: relative;
    }

    .btn-login-link::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 0;
        height: 2px;
        background: #27ae60;
        transition: width 0.3s ease;
    }

    .btn-login-link:hover {
        color: #1e7e34;
    }

    .btn-login-link:hover::after {
        width: 100%;
    }

    .motivation-text {
        color: rgba(255,255,255,0.9);
        font-size: 14px;
        font-style: italic;
        background: rgba(0,0,0,0.1);
        display: inline-block;
        padding: 10px 20px;
        border-radius: 50px;
        backdrop-filter: blur(5px);
    }

    .register-input {
        animation: fadeInUp 0.5s ease backwards;
    }

    .register-input:nth-child(1) {
        animation-delay: 0.1s;
    }

    .register-input:nth-child(2) {
        animation-delay: 0.2s;
    }

    .register-input:nth-child(3) {
        animation-delay: 0.3s;
    }

    .btn-register {
        animation: fadeInUp 0.5s ease 0.4s backwards;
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

    @media (max-width: 768px) {
        .register-card {
            margin: 0 15px;
        }

        .register-title {
            font-size: 28px;
        }

        .logo-icon {
            width: 60px;
            height: 60px;
        }

        .logo-icon i {
            font-size: 30px;
        }

        .card-body {
            padding: 25px !important;
        }

        .benefits-banner i {
            font-size: 16px;
        }

        .benefits-banner small {
            font-size: 9px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.querySelector('.register-background');

        for (let i = 0; i < 25; i++) {
            const leaf = document.createElement('div');
            leaf.innerHTML = ['🍃', '🌿', '🍀', '🌱'][Math.floor(Math.random() * 4)];
            leaf.style.position = 'absolute';
            leaf.style.fontSize = Math.random() * 20 + 10 + 'px';
            leaf.style.left = Math.random() * 100 + '%';
            leaf.style.opacity = Math.random() * 0.4 + 0.1;
            leaf.style.animation = `floatLeaf ${Math.random() * 12 + 8}s linear infinite`;
            leaf.style.animationDelay = Math.random() * 10 + 's';
            leaf.style.pointerEvents = 'none';
            container.appendChild(leaf);
        }
    });

    const style = document.createElement('style');
    style.textContent = `
        @keyframes floatLeaf {
            0% {
                transform: translateY(-10vh) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 0.4;
            }
            90% {
                opacity: 0.4;
            }
            100% {
                transform: translateY(110vh) rotate(360deg);
                opacity: 0;
            }
        }
    `;
    document.head.appendChild(style);
</script>