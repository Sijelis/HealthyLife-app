<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = $isNew ? 'Создание достижения' : 'Редактирование достижения';
$this->params['breadcrumbs'][] = ['label' => 'Админ-панель', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => 'Достижения', 'url' => ['achievements']];
$this->params['breadcrumbs'][] = $this->title;

$habits = \app\models\Habit::find()->all();
$habitList = [null => '-- Не выбрано --'];
foreach ($habits as $habit) {
    $habitList[$habit->id] = $habit->name;
}
?>

<div class="achievement-form-container">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="text-center mb-4">
                    <div class="title-icon mb-3">
                        <i class="fas fa-medal"></i>
                    </div>
                    <h1 class="display-5 fw-bold mb-2"><?= Html::encode($this->title) ?></h1>
                    <p class="text-muted">Настрой параметры достижения, которое будут получать пользователи</p>
                </div>

                <div class="achievement-card">
                    <div class="card-body p-4 p-lg-5">
                        <?php $form = ActiveForm::begin([
                            'id' => 'achievement-form',
                            'options' => ['class' => 'achievement-form'],
                            'fieldConfig' => [
                                'template' => "{label}\n{input}\n{error}",
                                'labelOptions' => ['class' => 'form-label fw-semibold'],
                                'inputOptions' => ['class' => 'form-control achievement-input'],
                                'errorOptions' => ['class' => 'invalid-feedback'],
                            ],
                        ]); ?>

                        <div class="preview-card mb-4">
                            <div class="preview-header">
                                <i class="fas fa-eye me-2"></i>
                                <span>Предпросмотр достижения</span>
                            </div>
                            <div class="preview-content text-center">
                                <div class="preview-icon" id="previewIcon">
                                    <i class="<?= $achievement->icon ?: 'fas fa-medal' ?>"></i>
                                </div>
                                <h4 class="preview-name" id="previewName"><?= Html::encode($achievement->name ?: 'Название достижения') ?></h4>
                                <p class="preview-desc" id="previewDesc"><?= Html::encode($achievement->description ?: 'Описание достижения') ?></p>
                                <div class="preview-reward">
                                    <i class="fas fa-star me-1"></i>
                                    <span id="previewReward"><?= $achievement->xp_reward ?: 0 ?></span> XP
                                </div>
                            </div>
                        </div>

                        <div class="row g-4">
                            <div class="col-md-7">
                                <div class="form-section">
                                    <div class="section-title">
                                        <i class="fas fa-info-circle"></i>
                                        <span>Основная информация</span>
                                    </div>

                                    <?= $form->field($achievement, 'name')->textInput([
                                        'maxlength' => true,
                                        'placeholder' => 'Например: Мастер здоровья',
                                        'class' => 'achievement-input',
                                        'id' => 'achievement-name'
                                    ])->label('<i class="fas fa-tag me-1"></i> Название') ?>

                                    <?= $form->field($achievement, 'description')->textarea([
                                        'rows' => 3,
                                        'placeholder' => 'Опишите, за что даётся это достижение',
                                        'class' => 'achievement-input',
                                        'id' => 'achievement-desc'
                                    ])->label('<i class="fas fa-align-left me-1"></i> Описание') ?>

                                    <?= $form->field($achievement, 'icon')->textInput([
                                        'maxlength' => true,
                                        'placeholder' => 'fas fa-medal',
                                        'class' => 'achievement-input',
                                        'id' => 'achievement-icon'
                                    ])->label('<i class="fas fa-icons me-1"></i> Иконка (Font Awesome)') ?>

                                    <div class="icon-hint">
                                        <small class="text-muted">
                                            <i class="fas fa-info-circle me-1"></i>
                                            Примеры: fas fa-trophy, fas fa-crown, fas fa-star, fas fa-fire, fas fa-dumbbell
                                        </small>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-5">
                                <div class="form-section">
                                    <div class="section-title">
                                        <i class="fas fa-cogs"></i>
                                        <span>Условия получения</span>
                                    </div>

                                    <?= $form->field($achievement, 'requirement_type')->dropDownList([
                                        'streak' => '🔥 Дней подряд (streak)',
                                        'level' => '⭐ Уровень (level)',
                                        'total_habits' => '✅ Всего привычек (total_habits)',
                                        'login_days' => '📅 Дней активности (login_days)',
                                        'habit_count' => '🔄 Выполнений привычки (habit_count)',
                                    ], [
                                        'class' => 'achievement-input form-select',
                                        'id' => 'requirement-type'
                                    ])->label('<i class="fas fa-clipboard-list me-1"></i> Тип условия') ?>

                                    <?= $form->field($achievement, 'requirement_value')->input('number', [
                                        'min' => 1,
                                        'max' => 9999,
                                        'placeholder' => 'Сколько нужно?',
                                        'class' => 'achievement-input',
                                        'id' => 'requirement-value'
                                    ])->label('<i class="fas fa-hashtag me-1"></i> Необходимое значение') ?>

                                    <div class="habit-select-wrapper" id="habit-select-wrapper" style="display: <?= $achievement->requirement_type == 'habit_count' ? 'block' : 'none' ?>">
                                        <?= $form->field($achievement, 'requirement_habit_id')->dropDownList($habitList, [
                                            'class' => 'achievement-input form-select',
                                        ])->label('<i class="fas fa-check-circle me-1"></i> Привычка') ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-4 mt-2">
                            <div class="col-md-6">
                                <div class="form-section">
                                    <div class="section-title">
                                        <i class="fas fa-gift"></i>
                                        <span>Награда</span>
                                    </div>

                                    <?= $form->field($achievement, 'xp_reward')->input('number', [
                                        'min' => 10,
                                        'max' => 1000,
                                        'step' => 10,
                                        'placeholder' => '50',
                                        'class' => 'achievement-input',
                                        'id' => 'achievement-reward'
                                    ])->label('<i class="fas fa-star me-1"></i> XP за достижение') ?>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-section">
                                    <div class="section-title">
                                        <i class="fas fa-sort-amount-down"></i>
                                        <span>Порядок</span>
                                    </div>

                                    <?= $form->field($achievement, 'sort_order')->input('number', [
                                        'min' => 0,
                                        'max' => 999,
                                        'placeholder' => '0',
                                        'class' => 'achievement-input'
                                    ])->label('<i class="fas fa-list-ol me-1"></i> Порядок сортировки') ?>

                                    <div class="form-text text-muted small">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Меньшее число — выше в списке
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-actions mt-4">
                            <?= Html::submitButton('<i class="fas fa-save me-2"></i> ' . ($isNew ? 'Создать достижение' : 'Сохранить изменения'), [
                                'class' => 'btn btn-primary btn-submit',
                                'id' => 'submit-btn'
                            ]) ?>
                            <?= Html::a('<i class="fas fa-times me-2"></i> Отмена', ['achievements'], [
                                'class' => 'btn btn-secondary btn-cancel ms-2'
                            ]) ?>
                        </div>

                        <?php ActiveForm::end(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .achievement-form-container {
        background: linear-gradient(135deg, #f5f7fa 0%, #eef2f5 100%);
        min-height: 100vh;
        padding: 20px 0;
    }

    .title-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        box-shadow: 0 10px 25px rgba(255,215,0,0.3);
        animation: pulse 2s infinite;
    }

    .title-icon i {
        font-size: 32px;
        color: #856404;
    }

    @keyframes pulse {
        0%, 100% {
            transform: scale(1);
            box-shadow: 0 10px 25px rgba(255,215,0,0.3);
        }
        50% {
            transform: scale(1.05);
            box-shadow: 0 15px 35px rgba(255,215,0,0.5);
        }
    }

    .achievement-card {
        background: rgba(255,255,255,0.98);
        border-radius: 24px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        backdrop-filter: blur(10px);
        transition: all 0.3s ease;
        overflow: hidden;
    }

    .achievement-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 25px 50px rgba(0,0,0,0.15);
    }

    .preview-card {
        background: linear-gradient(135deg, #1a5f2a 0%, #2ecc71 100%);
        border-radius: 20px;
        overflow: hidden;
        margin-bottom: 30px;
    }

    .preview-header {
        background: rgba(0,0,0,0.1);
        padding: 10px 20px;
        color: white;
        font-size: 14px;
        font-weight: 500;
    }

    .preview-content {
        padding: 30px 20px;
    }

    .preview-icon {
        width: 80px;
        height: 80px;
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 15px;
        transition: all 0.3s ease;
    }

    .preview-icon i {
        font-size: 40px;
        color: white;
    }

    .preview-name {
        color: white;
        margin-bottom: 8px;
        font-weight: 700;
    }

    .preview-desc {
        color: rgba(255,255,255,0.85);
        font-size: 14px;
        margin-bottom: 15px;
    }

    .preview-reward {
        background: rgba(255,255,255,0.2);
        display: inline-block;
        padding: 5px 15px;
        border-radius: 20px;
        color: white;
        font-size: 14px;
        font-weight: 500;
    }

    .form-section {
        background: #f8f9fa;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 20px;
    }

    .section-title {
        font-size: 16px;
        font-weight: 600;
        color: #2c3e2f;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 2px solid #e0e0e0;
        display: flex;
        align-items: center;
    }

    .section-title i {
        width: 28px;
        height: 28px;
        background: #e8f5e9;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #27ae60;
        margin-right: 10px;
    }

    .achievement-input {
        border: 1px solid #e0e0e0;
        border-radius: 12px;
        padding: 10px 15px;
        font-size: 14px;
        transition: all 0.3s ease;
        background: white;
    }

    .achievement-input:focus {
        border-color: #27ae60;
        box-shadow: 0 0 0 3px rgba(39,174,96,0.1);
        background: white;
    }

    select.achievement-input {
        cursor: pointer;
    }

    .form-label {
        color: #2c3e2f;
        font-size: 13px;
        font-weight: 500;
        margin-bottom: 6px;
    }

    .form-label i {
        width: 20px;
        color: #27ae60;
    }

    .icon-hint {
        margin-top: -10px;
        margin-bottom: 15px;
    }

    .btn-submit {
        background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
        border: none;
        padding: 12px 30px;
        border-radius: 30px;
        font-size: 16px;
        font-weight: 600;
        transition: all 0.3s ease;
        color: white;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(39,174,96,0.4);
        color: white;
    }

    .btn-cancel {
        background: #6c757d;
        border: none;
        padding: 12px 25px;
        border-radius: 30px;
        font-size: 16px;
        font-weight: 500;
        transition: all 0.3s ease;
        color: white;
    }

    .btn-cancel:hover {
        background: #5a6268;
        transform: translateY(-2px);
        color: white;
    }

    .form-actions {
        text-align: center;
        padding-top: 20px;
        border-top: 1px solid #e9ecef;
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

    .achievement-card {
        animation: fadeInUp 0.5s ease-out;
    }

    .invalid-feedback {
        font-size: 11px;
        margin-top: 5px;
        color: #dc3545;
    }

    .has-error .achievement-input {
        border-color: #dc3545;
    }

    @media (max-width: 768px) {
        .achievement-card .card-body {
            padding: 20px !important;
        }

        .preview-icon {
            width: 60px;
            height: 60px;
        }

        .preview-icon i {
            font-size: 30px;
        }

        .preview-name {
            font-size: 20px;
        }

        .form-section {
            padding: 15px;
        }

        .btn-submit, .btn-cancel {
            width: 100%;
            margin: 5px 0;
        }

        .btn-cancel {
            margin-left: 0 !important;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const nameInput = document.getElementById('achievement-name');
        const descInput = document.getElementById('achievement-desc');
        const iconInput = document.getElementById('achievement-icon');
        const rewardInput = document.getElementById('achievement-reward');
        const typeSelect = document.getElementById('requirement-type');
        const habitWrapper = document.getElementById('habit-select-wrapper');

        const previewName = document.getElementById('previewName');
        const previewDesc = document.getElementById('previewDesc');
        const previewIcon = document.getElementById('previewIcon');
        const previewReward = document.getElementById('previewReward');

        function updatePreview() {
            if (nameInput) previewName.textContent = nameInput.value || 'Название достижения';
            if (descInput) previewDesc.textContent = descInput.value || 'Описание достижения';
            if (iconInput && iconInput.value) {
                previewIcon.innerHTML = '<i class="' + iconInput.value + '"></i>';
            } else {
                previewIcon.innerHTML = '<i class="fas fa-medal"></i>';
            }
            if (rewardInput) previewReward.textContent = rewardInput.value || 0;
        }

        nameInput?.addEventListener('input', updatePreview);
        descInput?.addEventListener('input', updatePreview);
        iconInput?.addEventListener('input', updatePreview);
        rewardInput?.addEventListener('input', updatePreview);

        function toggleHabitSelect() {
            if (typeSelect && habitWrapper) {
                habitWrapper.style.display = typeSelect.value === 'habit_count' ? 'block' : 'none';
            }
        }

        typeSelect?.addEventListener('change', toggleHabitSelect);
        toggleHabitSelect();

        const inputs = document.querySelectorAll('.achievement-input');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
            });
            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('focused');
            });
        });
    });
</script>

<style>
    .form-section {
        transition: all 0.3s ease;
    }

    .form-section:hover {
        background: #ffffff;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    }

    .achievement-input {
        transition: all 0.3s ease;
    }

    .achievement-input:focus {
        transform: translateY(-1px);
    }

    .form-group {
        margin-bottom: 20px;
    }

    select.achievement-input {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23666' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
        padding-right: 35px;
    }

    .habit-select-wrapper {
        transition: all 0.3s ease;
        overflow: hidden;
    }
</style>