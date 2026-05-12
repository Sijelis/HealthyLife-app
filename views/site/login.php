<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var app\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Авторизация';
?>

<div class="site-login">
    <div class="login-container">
        <div class="login-background">
            <div class="animated-bg"></div>
        </div>

        <div class="container py-5">
            <div class="row min-vh-100 align-items-center justify-content-center">
                <div class="col-lg-4 col-md-6">
                    <div class="text-center mb-4">
                        <div class="logo-wrapper mb-3">
                            <div class="logo-icon">
                                <i class="fas fa-leaf"></i>
                            </div>
                        </div>
                        <h1 class="login-title">Добро пожаловать!</h1>
                        <p class="login-subtitle">Войдите в свой аккаунт, чтобы продолжить путь к здоровью</p>
                    </div>

                    <div class="login-card">
                        <div class="card-body p-4 p-lg-5">
                            <?php $form = ActiveForm::begin([
                                'id' => 'login-form',
                                'fieldConfig' => [
                                    'template' => "{label}\n{input}\n{error}",
                                    'labelOptions' => ['class' => 'form-label fw-semibold'],
                                    'inputOptions' => ['class' => 'form-control login-input'],
                                    'errorOptions' => ['class' => 'invalid-feedback'],
                                ],
                            ]); ?>

                            <div class="mb-4">
                                <?= $form->field($model, 'username')->textInput([
                                    'autofocus' => true,
                                    'placeholder' => 'Введите username',
                                    'class' => 'form-control login-input'
                                ])->label('<i class="fas fa-user me-2"></i>Имя пользователя') ?>
                            </div>

                            <div class="mb-4">
                                <?= $form->field($model, 'password')->passwordInput([
                                    'placeholder' => 'Введите пароль',
                                    'class' => 'form-control login-input'
                                ])->label('<i class="fas fa-lock me-2"></i>Пароль') ?>
                            </div>

                            <div class="d-grid gap-3">
                                <?= Html::submitButton(
                                    '<i class="fas fa-sign-in-alt me-2"></i> Войти',
                                    ['class' => 'btn btn-login', 'name' => 'login-button']
                                ) ?>

                                <div class="text-center">
                                    <span class="text-muted">Нет аккаунта?</span>
                                    <?= Html::a('Создать аккаунт', ['site/register'], [
                                        'class' => 'btn-register-link ms-2'
                                    ]) ?>
                                </div>
                            </div>

                            <?php ActiveForm::end(); ?>
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <p class="motivation-text">
                            <i class="fas fa-quote-left me-2"></i>
                            Каждый день — это новый шаг к здоровой жизни
                            <i class="fas fa-quote-right ms-2"></i>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .site-login {
        min-height: 100vh;
        background: linear-gradient(135deg, #1a5f2a 0%, #2ecc71 50%, #27ae60 100%);
        position: relative;
        overflow-x: hidden;
    }

    .login-background {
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
        background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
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

    .login-title {
        font-size: 32px;
        font-weight: 700;
        color: white;
        text-shadow: 0 2px 10px rgba(0,0,0,0.2);
        margin-bottom: 10px;
    }

    .login-subtitle {
        color: rgba(255,255,255,0.9);
        font-size: 14px;
    }

    .login-card {
        background: rgba(255,255,255,0.98);
        border-radius: 24px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        backdrop-filter: blur(10px);
        transition: all 0.3s ease;
        border: 1px solid rgba(255,255,255,0.2);
    }

    .login-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 25px 50px rgba(0,0,0,0.2);
    }

    .login-input {
        border: 1px solid #e0e0e0;
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 14px;
        transition: all 0.3s ease;
        background: #f8f9fa;
    }

    .login-input:focus {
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
        font-size: 14px;
        cursor: pointer;
    }

    .btn-login {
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

    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(39,174,96,0.4);
        color: white;
    }

    .btn-login::before {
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

    .btn-login:hover::before {
        width: 300px;
        height: 300px;
    }

    .btn-register-link {
        color: #27ae60;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        position: relative;
    }

    .btn-register-link::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 0;
        height: 2px;
        background: #27ae60;
        transition: width 0.3s ease;
    }

    .btn-register-link:hover {
        color: #1e7e34;
    }

    .btn-register-link:hover::after {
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

    .login-input {
        animation: fadeInUp 0.5s ease backwards;
    }

    .login-input:nth-child(1) {
        animation-delay: 0.1s;
    }

    .login-input:nth-child(2) {
        animation-delay: 0.2s;
    }

    .btn-login {
        animation: fadeInUp 0.5s ease 0.3s backwards;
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
        .login-card {
            margin: 0 15px;
        }

        .login-title {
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
    }

    .site-login .row {
        margin: 0;
    }

    .form-control.is-invalid {
        border-color: #dc3545;
    }

    .invalid-feedback {
        font-size: 12px;
        margin-top: 5px;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const bg = document.querySelector('.animated-bg');

        for (let i = 0; i < 20; i++) {
            const leaf = document.createElement('div');
            leaf.innerHTML = '🍃';
            leaf.style.position = 'absolute';
            leaf.style.fontSize = Math.random() * 20 + 10 + 'px';
            leaf.style.left = Math.random() * 100 + '%';
            leaf.style.top = Math.random() * 100 + '%';
            leaf.style.opacity = Math.random() * 0.3 + 0.1;
            leaf.style.animation = `floatLeaf ${Math.random() * 10 + 10}s linear infinite`;
            leaf.style.pointerEvents = 'none';
            document.querySelector('.login-background').appendChild(leaf);
        }
    });

    const style = document.createElement('style');
    style.textContent = `
        @keyframes floatLeaf {
            0% {
                transform: translateY(0) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 0.3;
            }
            90% {
                opacity: 0.3;
            }
            100% {
                transform: translateY(-100vh) rotate(360deg);
                opacity: 0;
            }
        }
    `;
    document.head.appendChild(style);
</script>