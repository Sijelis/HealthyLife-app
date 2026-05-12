<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Создать свою привычку';
?>

<div class="habit-create">
    <div class="hero-section text-center">
        <div class="container">
            <div class="hero-icon">
                <i class="fas fa-seedling"></i>
            </div>
            <h1 class="hero-title">Новая привычка</h1>
            <p class="hero-subtitle">Сделай шаг к здоровому образу жизни уже сегодня</p>
            <div class="hero-badges">
                <span class="hero-badge"><i class="fas fa-star"></i> +XP за выполнение</span>
                <span class="hero-badge"><i class="fas fa-chart-line"></i> Отслеживай прогресс</span>
                <span class="hero-badge"><i class="fas fa-medal"></i> Получай достижения</span>
            </div>
        </div>
    </div>

    <div class="container py-5">
        <div class="row">
            <div class="col-lg-7 mx-auto">
                <div class="form-card">
                    <div class="form-card-header">
                        <div class="step-indicator">
                            <div class="step active">1</div>
                            <div class="step-line"></div>
                            <div class="step">2</div>
                            <div class="step-line"></div>
                            <div class="step">3</div>
                        </div>
                        <p class="step-text">Заполните информацию о привычке</p>
                    </div>

                    <div class="form-card-body">
                        <?php $form = ActiveForm::begin([
                            'id' => 'habit-form',
                            'options' => ['class' => 'habit-form']
                        ]); ?>

                        <div class="form-group-custom">
                            <label class="form-label-custom">
                                <i class="fas fa-tag"></i>
                                Название привычки
                            </label>
                            <?= $form->field($habit, 'name', [
                                'options' => ['class' => 'mb-0'],
                                'template' => '{input}'
                            ])->textInput([
                                'maxlength' => true,
                                'placeholder' => 'Например: Утренняя пробежка',
                                'class' => 'form-control-custom'
                            ]) ?>
                            <small class="form-hint">Придумайте короткое и понятное название</small>
                        </div>

                        <div class="form-group-custom">
                            <label class="form-label-custom">
                                <i class="fas fa-align-left"></i>
                                Описание (необязательно)
                            </label>
                            <?= $form->field($habit, 'description', [
                                'options' => ['class' => 'mb-0'],
                                'template' => '{input}'
                            ])->textarea([
                                'rows' => 3,
                                'placeholder' => 'Кратко опишите, что нужно делать...',
                                'class' => 'form-control-custom textarea-custom'
                            ]) ?>
                            <small class="form-hint">Добавьте детали, чтобы легче было следовать привычке</small>
                        </div>

                        <div class="settings-section">
                            <div class="settings-title">
                                <i class="fas fa-sliders-h"></i>
                                Настройки привычки
                            </div>
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="xp-card">
                                        <div class="xp-card-icon">
                                            <i class="fas fa-star"></i>
                                        </div>
                                        <div class="xp-card-content">
                                            <label>Награда XP</label>
                                            <?= $form->field($habit, 'xp_reward', [
                                                'options' => ['class' => 'mb-0'],
                                                'template' => '{input}'
                                            ])->input('number', [
                                                'min' => 1,
                                                'max' => 100,
                                                'value' => 10,
                                                'class' => 'xp-input'
                                            ]) ?>
                                            <small>XP за одно выполнение (1-100)</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="limit-card">
                                        <div class="limit-card-icon">
                                            <i class="fas fa-redo-alt"></i>
                                        </div>
                                        <div class="limit-card-content">
                                            <label>Лимит в день</label>
                                            <?= $form->field($habit, 'max_times_per_day', [
                                                'options' => ['class' => 'mb-0'],
                                                'template' => '{input}'
                                            ])->input('number', [
                                                'min' => 1,
                                                'max' => 20,
                                                'value' => 1,
                                                'class' => 'limit-input'
                                            ]) ?>
                                            <small>Сколько раз в день можно выполнять</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="action-buttons">
                            <?= Html::a('<i class="fas fa-times me-2"></i> Отмена', ['profile/index'], [
                                'class' => 'btn-cancel'
                            ]) ?>
                            <?= Html::submitButton('<i class="fas fa-check-circle me-2"></i> Создать привычку', [
                                'class' => 'btn-submit'
                            ]) ?>
                        </div>

                        <?php ActiveForm::end(); ?>
                    </div>

                    <div class="form-card-footer">
                        <div class="info-tip">
                            <i class="fas fa-lightbulb"></i>
                            <span>Совет: Начинайте с маленьких привычек — их легче выполнять ежедневно!</span>
                        </div>
                    </div>
                </div>

                <div class="motivation-card">
                    <div class="motivation-quote">
                        <i class="fas fa-quote-left"></i>
                        <p>Маленькие шаги каждый день приводят к большим изменениям в жизни.</p>
                        <i class="fas fa-quote-right"></i>
                    </div>
                    <div class="motivation-stats">
                        <div class="stat">
                            <span class="stat-number">80%</span>
                            <span class="stat-label">людей бросают привычки через 2 недели</span>
                        </div>
                        <div class="stat">
                            <span class="stat-number">+25%</span>
                            <span class="stat-label">эффективнее с геймификацией</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .hero-section {
        background: linear-gradient(135deg, #1b5e20 0%, #2e7d32 40%, #43a047 100%);
        padding: 60px 0 80px;
        position: relative;
        overflow: hidden;
    }
    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="rgba(255,255,255,0.1)" fill-opacity="1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,154.7C960,171,1056,181,1152,165.3C1248,149,1344,107,1392,85.3L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom;
        background-size: cover;
        opacity: 0.3;
    }
    .hero-icon {
        width: 80px;
        height: 80px;
        background: rgba(255,255,255,0.2);
        border-radius: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        backdrop-filter: blur(10px);
        animation: float 3s ease-in-out infinite;
    }
    .hero-icon i {
        font-size: 40px;
        color: white;
    }
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    .hero-title {
        font-size: 48px;
        font-weight: 800;
        color: white;
        margin-bottom: 15px;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
    }
    .hero-subtitle {
        font-size: 18px;
        color: rgba(255,255,255,0.9);
        margin-bottom: 30px;
    }
    .hero-badges {
        display: flex;
        justify-content: center;
        gap: 15px;
        flex-wrap: wrap;
    }
    .hero-badge {
        background: rgba(255,255,255,0.2);
        backdrop-filter: blur(5px);
        padding: 8px 20px;
        border-radius: 30px;
        font-size: 14px;
        color: white;
    }
    .hero-badge i {
        margin-right: 8px;
    }

    .form-card {
        background: white;
        border-radius: 30px;
        box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);
        overflow: hidden;
        margin-top: -40px;
        position: relative;
        z-index: 10;
    }
    .form-card-header {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 30px;
        text-align: center;
        border-bottom: 1px solid #e9ecef;
    }
    .step-indicator {
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 15px;
    }
    .step {
        width: 40px;
        height: 40px;
        background: white;
        border: 2px solid #dee2e6;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        color: #adb5bd;
        transition: all 0.3s ease;
    }
    .step.active {
        background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
        border-color: #27ae60;
        color: white;
    }
    .step-line {
        width: 60px;
        height: 2px;
        background: #dee2e6;
        margin: 0 10px;
    }
    .step-text {
        color: #6c757d;
        font-size: 14px;
        margin: 0;
    }
    .form-card-body {
        padding: 40px;
    }
    .form-group-custom {
        margin-bottom: 25px;
    }
    .form-label-custom {
        font-weight: 600;
        margin-bottom: 10px;
        display: block;
        color: #2c3e2f;
    }
    .form-label-custom i {
        color: #2ecc71;
        margin-right: 8px;
    }
    .form-control-custom {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e9ecef;
        border-radius: 16px;
        font-size: 16px;
        transition: all 0.3s ease;
        background: #f8f9fa;
    }
    .form-control-custom:focus {
        outline: none;
        border-color: #2ecc71;
        background: white;
        box-shadow: 0 0 0 4px rgba(46,204,113,0.1);
    }
    .textarea-custom {
        resize: vertical;
        min-height: 100px;
    }
    .form-hint {
        display: block;
        font-size: 12px;
        color: #6c757d;
        margin-top: 6px;
    }
    .settings-section {
        background: #f8f9fa;
        border-radius: 20px;
        padding: 20px;
        margin: 30px 0;
    }
    .settings-title {
        font-size: 16px;
        font-weight: 600;
        color: #2c3e2f;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .settings-title i {
        color: #2ecc71;
    }
    .xp-card, .limit-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .xp-card:hover, .limit-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1);
    }
    .xp-card-icon, .limit-card-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .xp-card-icon i {
        font-size: 24px;
        color: #ff9800;
    }
    .limit-card-icon {
        background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
    }
    .limit-card-icon i {
        font-size: 24px;
        color: #2196f3;
    }
    .xp-card-content, .limit-card-content {
        flex: 1;
    }
    .xp-card-content label, .limit-card-content label {
        font-size: 13px;
        color: #6c757d;
        margin-bottom: 5px;
        display: block;
    }
    .xp-input, .limit-input {
        width: 100%;
        padding: 8px 12px;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        font-size: 18px;
        font-weight: bold;
        text-align: center;
    }
    .xp-input:focus, .limit-input:focus {
        outline: none;
        border-color: #2ecc71;
    }
    .xp-card-content small, .limit-card-content small {
        font-size: 11px;
        color: #adb5bd;
        display: block;
        margin-top: 5px;
    }
    .action-buttons {
        display: flex;
        gap: 15px;
        margin-top: 30px;
    }
    .btn-cancel {
        flex: 1;
        background: #f8f9fa;
        border: 2px solid #e9ecef;
        border-radius: 50px;
        padding: 12px 24px;
        text-align: center;
        color: #6c757d;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    .btn-cancel:hover {
        background: #e9ecef;
        color: #495057;
        transform: translateY(-2px);
    }
    .btn-submit {
        flex: 2;
        background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
        border: none;
        border-radius: 50px;
        padding: 12px 24px;
        color: white;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px -5px rgba(39,174,96,0.4);
    }
    .form-card-footer {
        background: #f8f9fa;
        padding: 20px 40px;
        border-top: 1px solid #e9ecef;
    }
    .info-tip {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 14px;
        color: #6c757d;
    }
    .info-tip i {
        font-size: 20px;
        color: #ffc107;
    }

    .motivation-card {
        margin-top: 30px;
        background: linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%);
        border-radius: 20px;
        padding: 25px;
        text-align: center;
    }
    .motivation-quote {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
    }
    .motivation-quote i {
        font-size: 24px;
        color: #2ecc71;
        opacity: 0.5;
    }
    .motivation-quote p {
        flex: 1;
        font-style: italic;
        color: #2c3e2f;
        margin: 0;
        font-size: 16px;
    }
    .motivation-stats {
        display: flex;
        gap: 20px;
        justify-content: center;
        flex-wrap: wrap;
    }
    .motivation-stats .stat {
        text-align: center;
    }
    .stat-number {
        font-size: 24px;
        font-weight: 800;
        color: #27ae60;
        display: block;
    }
    .stat-label {
        font-size: 12px;
        color: #6c757d;
    }

    @media (max-width: 768px) {
        .hero-title { font-size: 32px; }
        .form-card-body { padding: 25px; }
        .step-line { width: 30px; }
        .action-buttons { flex-direction: column; }
        .hero-badges { flex-direction: column; align-items: center; }
        .motivation-quote { flex-direction: column; text-align: center; }
    }
</style>

<script>
    document.querySelectorAll('.form-control-custom').forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
        });
        input.addEventListener('blur', function() {
            this.parentElement.classList.remove('focused');
        });
    });
</script>