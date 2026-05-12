<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = $isNew ? 'Создание привычки' : 'Редактирование привычки';
$this->params['breadcrumbs'][] = ['label' => 'Админ-панель', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => 'Привычки', 'url' => ['habits']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="habit-form-container">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="text-center mb-4">
                    <div class="form-icon mb-3">
                        <div class="icon-circle">
                            <i class="fas fa-<?= $isNew ? 'plus-circle' : 'edit' ?> fa-3x"></i>
                        </div>
                    </div>
                    <h1 class="display-5 fw-bold mb-2">
                        <?= $isNew ? 'Создание привычки' : 'Редактирование привычки' ?>
                    </h1>
                    <p class="text-muted">
                        <?= $isNew ? 'Добавьте новую привычку для пользователей' : 'Измените параметры существующей привычки' ?>
                    </p>
                </div>

                <div class="habit-card">
                    <div class="card-body p-4 p-lg-5">
                        <?php $form = ActiveForm::begin([
                            'id' => 'habit-form',
                            'options' => ['class' => 'habit-form'],
                            'fieldConfig' => [
                                'template' => "{label}\n{input}\n{error}",
                                'labelOptions' => ['class' => 'form-label fw-semibold'],
                                'inputOptions' => ['class' => 'form-control habit-input'],
                                'errorOptions' => ['class' => 'invalid-feedback'],
                            ],
                        ]); ?>

                        <div class="habit-preview mb-4">
                            <div class="preview-card">
                                <div class="preview-header">
                                    <div class="preview-icon">
                                        <i class="fas fa-heartbeat"></i>
                                    </div>
                                    <div class="preview-title" id="preview-name">
                                        <?= $habit->name ?: 'Название привычки' ?>
                                    </div>
                                </div>
                                <div class="preview-description" id="preview-desc">
                                    <?= $habit->description ?: 'Описание привычки будет здесь...' ?>
                                </div>
                                <div class="preview-footer">
                                    <div class="preview-xp">
                                        <i class="fas fa-star"></i>
                                        <span id="preview-xp"><?= $habit->xp_reward ?: 10 ?></span> XP
                                    </div>
                                    <div class="preview-limit">
                                        <i class="fas fa-redo-alt"></i>
                                        <span id="preview-max"><?= $habit->max_times_per_day ?: 1 ?></span> раз/день
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <?= $form->field($habit, 'name')->textInput([
                                'maxlength' => true,
                                'placeholder' => 'Например: Утренняя пробежка',
                                'class' => 'form-control habit-input',
                                'id' => 'habit-name'
                            ])->label('<i class="fas fa-tag me-2"></i>Название привычки') ?>
                        </div>

                        <div class="form-group mb-4">
                            <?= $form->field($habit, 'description')->textarea([
                                'rows' => 3,
                                'placeholder' => 'Опишите, что нужно делать...',
                                'class' => 'form-control habit-input',
                                'id' => 'habit-desc'
                            ])->label('<i class="fas fa-align-left me-2"></i>Описание') ?>
                        </div>

                        <div class="settings-section mb-4">
                            <h6 class="section-title mb-3">
                                <i class="fas fa-sliders-h me-2"></i>Настройки награды
                            </h6>
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <?= $form->field($habit, 'xp_reward')->input('number', [
                                        'min' => 1,
                                        'max' => 100,
                                        'class' => 'form-control habit-input',
                                        'id' => 'habit-xp'
                                    ])->label('<i class="fas fa-star text-warning me-2"></i>Награда XP') ?>
                                    <div class="form-text">Сколько XP получит пользователь за выполнение (1-100)</div>
                                </div>
                                <div class="col-md-6">
                                    <?= $form->field($habit, 'max_times_per_day')->input('number', [
                                        'min' => 1,
                                        'max' => 20,
                                        'class' => 'form-control habit-input',
                                        'id' => 'habit-max'
                                    ])->label('<i class="fas fa-redo-alt text-info me-2"></i>Максимум в день') ?>
                                    <div class="form-text">Сколько раз в день можно выполнять (1-20)</div>
                                </div>
                            </div>
                        </div>

                        <div class="settings-section mb-4">
                            <h6 class="section-title mb-3">
                                <i class="fas fa-cog me-2"></i>Дополнительные настройки
                            </h6>
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <?= $form->field($habit, 'is_active')->dropDownList(
                                        [1 => '✅ Активна', 0 => '❌ Отключена'],
                                        ['class' => 'form-select habit-select']
                                    )->label('<i class="fas fa-power-off me-2"></i>Статус') ?>
                                </div>
                                <div class="col-md-6">
                                    <?= $form->field($habit, 'is_custom')->dropDownList(
                                        [0 => '🏆 Системная', 1 => '👤 Пользовательская'],
                                        ['class' => 'form-select habit-select']
                                    )->label('<i class="fas fa-layer-group me-2"></i>Тип привычки') ?>
                                </div>
                            </div>
                        </div>

                        <div class="form-actions mt-4">
                            <div class="d-flex gap-3 justify-content-between flex-wrap">
                                <?= Html::submitButton(
                                    '<i class="fas fa-save me-2"></i> ' . ($isNew ? 'Создать привычку' : 'Сохранить изменения'),
                                    ['class' => 'btn btn-save px-5 py-2']
                                ) ?>
                                <?= Html::a(
                                    '<i class="fas fa-times me-2"></i> Отмена',
                                    ['habits'],
                                    ['class' => 'btn btn-cancel px-4 py-2']
                                ) ?>
                            </div>
                        </div>

                        <?php ActiveForm::end(); ?>
                    </div>
                </div>

                <div class="info-tip mt-4 text-center">
                    <i class="fas fa-lightbulb me-2"></i>
                    <small class="text-muted">
                        Системные привычки видны всем пользователям. Пользовательские привычки создаются самими пользователями.
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .habit-form-container {
        background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
        min-height: 100vh;
        padding: 20px 0;
    }

    .form-icon {
        text-align: center;
    }

    .icon-circle {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: white;
        box-shadow: 0 10px 30px rgba(39,174,96,0.3);
        animation: float 3s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }

    .habit-card {
        background: rgba(255,255,255,0.98);
        border-radius: 24px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        backdrop-filter: blur(10px);
        transition: all 0.3s ease;
        border: 1px solid rgba(255,255,255,0.2);
        overflow: hidden;
    }

    .habit-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 25px 50px rgba(0,0,0,0.15);
    }

    .habit-preview {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 20px;
        padding: 20px;
        margin-bottom: 30px;
    }

    .preview-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        border-left: 4px solid #27ae60;
    }

    .preview-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 12px;
    }

    .preview-icon {
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #27ae60;
        font-size: 22px;
    }

    .preview-title {
        font-size: 18px;
        font-weight: 700;
        color: #2c3e2f;
        flex: 1;
    }

    .preview-description {
        color: #6c757d;
        font-size: 14px;
        margin-bottom: 15px;
        padding-left: 57px;
    }

    .preview-footer {
        display: flex;
        gap: 20px;
        padding-left: 57px;
    }

    .preview-xp, .preview-limit {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
    }

    .preview-xp {
        background: #fff3e0;
        color: #ff9800;
    }

    .preview-limit {
        background: #e3f2fd;
        color: #2196f3;
    }

    .habit-input {
        border: 1px solid #e0e0e0;
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 14px;
        transition: all 0.3s ease;
        background: #f8f9fa;
    }

    .habit-input:focus {
        border-color: #27ae60;
        box-shadow: 0 0 0 3px rgba(39,174,96,0.1);
        background: white;
    }

    .habit-select {
        border: 1px solid #e0e0e0;
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 14px;
        transition: all 0.3s ease;
        background: #f8f9fa;
    }

    .habit-select:focus {
        border-color: #27ae60;
        box-shadow: 0 0 0 3px rgba(39,174,96,0.1);
    }

    .form-label {
        color: #2c3e2f;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .form-label i {
        color: #27ae60;
        width: 24px;
    }

    .section-title {
        font-size: 16px;
        font-weight: 600;
        color: #2c3e2f;
        padding-bottom: 10px;
        border-bottom: 2px solid #e8f5e9;
    }

    .form-text {
        font-size: 11px;
        color: #6c757d;
        margin-top: 5px;
    }

    .btn-save {
        background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
        border: none;
        color: white;
        border-radius: 30px;
        font-weight: 600;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(39,174,96,0.4);
        color: white;
    }

    .btn-save::before {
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

    .btn-save:hover::before {
        width: 300px;
        height: 300px;
    }

    .btn-cancel {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        color: #6c757d;
        border-radius: 30px;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn-cancel:hover {
        background: #e9ecef;
        border-color: #adb5bd;
        color: #495057;
        transform: translateY(-2px);
    }

    .info-tip {
        background: rgba(255,255,255,0.8);
        backdrop-filter: blur(5px);
        padding: 12px 20px;
        border-radius: 50px;
        display: inline-block;
        width: auto;
    }

    .habit-input, .habit-select {
        animation: fadeInUp 0.4s ease backwards;
    }

    .habit-input:nth-child(1) { animation-delay: 0.05s; }
    .habit-input:nth-child(2) { animation-delay: 0.1s; }
    .habit-input:nth-child(3) { animation-delay: 0.15s; }
    .habit-input:nth-child(4) { animation-delay: 0.2s; }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(15px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(-20px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .habit-card {
        animation: slideIn 0.5s ease-out;
    }

    @media (max-width: 768px) {
        .preview-footer {
            flex-direction: column;
            gap: 8px;
            padding-left: 0;
            margin-top: 10px;
        }

        .preview-description {
            padding-left: 0;
        }

        .preview-header {
            flex-wrap: wrap;
        }

        .form-actions .d-flex {
            flex-direction: column;
            gap: 10px;
        }

        .btn-save, .btn-cancel {
            width: 100%;
            text-align: center;
        }

        .icon-circle {
            width: 60px;
            height: 60px;
        }

        .icon-circle i {
            font-size: 28px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const nameInput = document.getElementById('habit-name');
        const descInput = document.getElementById('habit-desc');
        const xpInput = document.getElementById('habit-xp');
        const maxInput = document.getElementById('habit-max');

        const previewName = document.getElementById('preview-name');
        const previewDesc = document.getElementById('preview-desc');
        const previewXp = document.getElementById('preview-xp');
        const previewMax = document.getElementById('preview-max');

        if (nameInput) {
            nameInput.addEventListener('input', function() {
                previewName.textContent = this.value || 'Название привычки';
            });
        }

        if (descInput) {
            descInput.addEventListener('input', function() {
                previewDesc.textContent = this.value || 'Описание привычки будет здесь...';
            });
        }

        if (xpInput) {
            xpInput.addEventListener('input', function() {
                previewXp.textContent = this.value || 10;
            });
        }

        if (maxInput) {
            maxInput.addEventListener('input', function() {
                previewMax.textContent = this.value || 1;
            });
        }
    });
</script>