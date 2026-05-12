<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Редактирование: ' . $article->name;
?>

<div class="article-update">
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb bg-transparent p-0">
                        <li class="breadcrumb-item"><?= Html::a('<i class="fas fa-home me-1"></i>Главная', ['site/index']) ?></li>
                        <li class="breadcrumb-item"><?= Html::a('Статьи', ['article/index']) ?></li>
                        <li class="breadcrumb-item"><?= Html::a(Html::encode($article->name), ['view', 'id' => $article->id]) ?></li>
                        <li class="breadcrumb-item active" aria-current="page">Редактирование</li>
                    </ol>
                </nav>

                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="card-header p-4" style="background: linear-gradient(135deg, #e67e22 0%, #f39c12 100%);">
                        <div class="d-flex align-items-center">
                            <div class="me-3">
                                <div class="bg-white bg-opacity-25 rounded-circle p-3">
                                    <i class="fas fa-edit fa-2x text-white"></i>
                                </div>
                            </div>
                            <div>
                                <h1 class="h3 mb-1 fw-bold text-white"><?= Html::encode($this->title) ?></h1>
                                <p class="mb-0 text-white opacity-75">Внесите изменения в свою статью</p>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-4 p-lg-5">
                        <?php $form = ActiveForm::begin([
                            'options' => [
                                'enctype' => 'multipart/form-data',
                                'class' => 'article-form',
                                'id' => 'article-form'
                            ]
                        ]); ?>

                        <div class="form-group mb-4">
                            <?= $form->field($article, 'name')->textInput([
                                'maxlength' => true,
                                'placeholder' => 'Например: 10 привычек для здорового утра',
                                'class' => 'form-control form-control-lg rounded-pill border-0 bg-light',
                                'style' => 'padding: 12px 20px;',
                                'id' => 'article-name'
                            ])->label('<i class="fas fa-heading text-success me-2"></i>Название статьи') ?>
                        </div>

                        <div class="form-group mb-4">
                            <?= $form->field($article, 'category')->dropDownList([
                                'nutrition' => '🍎 Питание',
                                'sport' => '💪 Спорт и фитнес',
                                'mental' => '🧠 Ментальное здоровье',
                                'lifestyle' => '❤️ Здоровый образ жизни',
                                'wellness' => '🌸 Wellness и саморазвитие',
                            ], [
                                'prompt' => 'Выберите категорию статьи',
                                'class' => 'form-control form-control-lg rounded-pill border-0 bg-light',
                                'style' => 'padding: 12px 20px; cursor: pointer;',
                                'id' => 'article-category'
                            ])->label('<i class="fas fa-tags text-info me-2"></i>Категория') ?>
                        </div>

                        <div class="form-group mb-4">
                            <?= $form->field($article, 'description')->textarea([
                                'rows' => 3,
                                'placeholder' => 'Краткое описание статьи, которое будет отображаться в карточке...',
                                'class' => 'form-control border-0 bg-light rounded-3',
                                'style' => 'padding: 12px 20px; resize: none;',
                                'id' => 'article-description'
                            ])->label('<i class="fas fa-align-left text-info me-2"></i>Краткое описание') ?>
                        </div>

                        <div class="form-group mb-4">
                            <?= $form->field($article, 'content')->textarea([
                                'rows' => 15,
                                'placeholder' => "Напишите свою статью здесь...\n\nИспользуйте пустые строки для разделения абзацев.\n\nДелитесь полезными советами и личным опытом.",
                                'class' => 'form-control border-0 bg-light rounded-3',
                                'style' => 'padding: 16px 20px; font-size: 16px; line-height: 1.6;',
                                'id' => 'article-content'
                            ])->label('<i class="fas fa-file-alt text-warning me-2"></i>Содержание') ?>
                        </div>

                        <div class="form-group mb-4">
                            <label class="form-label fw-bold mb-3">
                                <i class="fas fa-image text-primary me-2"></i>Изображение статьи
                            </label>

                            <?php if ($article->image): ?>
                                <div class="current-image mb-3 p-3 bg-light rounded-3">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-image text-primary me-2 fa-2x"></i>
                                            <div>
                                                <div class="fw-bold">Текущее изображение</div>
                                                <small class="text-muted"><?= $article->image ?></small>
                                            </div>
                                        </div>
                                        <?= Html::img($article->getImageUrl(), [
                                            'style' => 'max-height: 80px; border-radius: 8px; object-fit: cover;'
                                        ]) ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <div class="image-upload-area" id="image-upload-area">
                                <div class="upload-placeholder text-center <?= $article->image ? '' : '' ?>">
                                    <i class="fas fa-cloud-upload-alt fa-4x text-muted mb-3"></i>
                                    <p class="text-muted mb-2">Перетащите изображение сюда или нажмите для выбора</p>
                                    <p class="text-muted small mb-2">или загрузите новое, чтобы заменить текущее</p>
                                    <small class="text-muted">PNG, JPG, JPEG до 5MB</small>
                                    <?= $form->field($article, 'imageFile')->fileInput([
                                        'accept' => 'image/*',
                                        'class' => 'd-none',
                                        'id' => 'image-input'
                                    ])->label(false) ?>
                                    <button type="button" class="btn btn-outline-warning rounded-pill px-4 mt-3" id="select-image-btn">
                                        <i class="fas fa-folder-open me-1"></i> Выбрать новое изображение
                                    </button>
                                </div>
                                <div class="image-preview d-none text-center">
                                    <img id="image-preview" src="#" alt="Preview" class="img-fluid rounded-3" style="max-height: 250px;">
                                    <div class="mt-2">
                                        <button type="button" class="btn btn-sm btn-outline-danger rounded-pill" id="remove-image">
                                            <i class="fas fa-trash me-1"></i> Удалить новое изображение
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="form-text text-muted mt-2">
                                <i class="fas fa-info-circle me-1"></i>
                                Если загрузить новое изображение, старое будет автоматически удалено
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <div class="alert alert-light border-0 bg-light rounded-3 p-3">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <strong><i class="fas fa-eye me-2"></i>Предпросмотр</strong>
                                    <small class="text-muted">Статья будет выглядеть так:</small>
                                </div>
                                <div class="preview-card p-3 bg-white rounded-3">
                                    <div class="preview-category mb-2">
                                        <span class="badge bg-success" id="preview-category">
                                            <?php if ($article->category): ?>
                                                <?php
                                                $categoryNames = [
                                                    'nutrition' => '🍎 Питание',
                                                    'sport' => '💪 Спорт и фитнес',
                                                    'mental' => '🧠 Ментальное здоровье',
                                                    'lifestyle' => '❤️ Здоровый образ жизни',
                                                    'wellness' => '🌸 Wellness и саморазвитие',
                                                ];
                                                echo $categoryNames[$article->category] ?? $article->category;
                                                ?>
                                            <?php else: ?>
                                                Категория не выбрана
                                            <?php endif; ?>
                                        </span>
                                    </div>
                                    <div class="preview-title fw-bold mb-1" id="preview-title">
                                        <?= Html::encode($article->name) ?>
                                    </div>
                                    <div class="preview-description small text-muted mb-2" id="preview-description">
                                        <?= Html::encode($article->description) ?: 'Краткое описание статьи...' ?>
                                    </div>
                                    <div class="preview-content small text-secondary" id="preview-content">
                                        <i class="fas fa-align-left me-1"></i>
                                        <?php
                                        $contentPreview = strip_tags($article->content);
                                        echo strlen($contentPreview) > 100 ? mb_substr($contentPreview, 0, 100) . '...' : ($contentPreview ?: 'Текст статьи...');
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                            <div>
                                <?= Html::a('<i class="fas fa-arrow-left me-1"></i> Назад к статье', ['view', 'id' => $article->id], [
                                    'class' => 'btn btn-outline-secondary rounded-pill px-4'
                                ]) ?>
                            </div>
                            <div class="d-flex gap-2">
                                <?= Html::a('<i class="fas fa-trash me-1"></i> Удалить', ['delete', 'id' => $article->id], [
                                    'class' => 'btn btn-outline-danger rounded-pill px-4',
                                    'data' => [
                                        'confirm' => 'Вы уверены, что хотите удалить эту статью?',
                                        'method' => 'post',
                                    ],
                                ]) ?>
                                <?= Html::submitButton('<i class="fas fa-save me-1"></i> Сохранить изменения', [
                                    'class' => 'btn btn-warning rounded-pill px-4',
                                    'style' => 'background: linear-gradient(135deg, #e67e22 0%, #f39c12 100%); border: none; color: white;'
                                ]) ?>
                            </div>
                        </div>

                        <?php ActiveForm::end(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-gradient-primary {
        background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
    }

    .article-form .form-label {
        font-weight: 600;
        font-size: 0.95rem;
        margin-bottom: 0.5rem;
        color: #2c3e2f;
    }

    .article-form .form-control:focus {
        box-shadow: 0 0 0 3px rgba(230, 126, 34, 0.15);
        border-color: transparent;
        background-color: #fff;
    }

    .image-upload-area {
        border: 2px dashed #f39c12;
        border-radius: 16px;
        background: #f8f9fa;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .image-upload-area:hover {
        border-color: #e67e22;
        background: #fff8f0;
    }

    .upload-placeholder {
        padding: 40px 20px;
    }

    .image-preview {
        padding: 20px;
    }

    .preview-card {
        transition: all 0.2s ease;
        border-left: 4px solid #e67e22;
    }

    .preview-title {
        color: #2c3e2f;
        font-size: 1.1rem;
    }

    .breadcrumb-item a {
        color: #e67e22;
        text-decoration: none;
    }

    .breadcrumb-item a:hover {
        color: #d35400;
        text-decoration: underline;
    }

    .btn {
        transition: all 0.3s ease;
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .current-image {
        background: linear-gradient(135deg, #fef9e7 0%, #fff8f0 100%);
        border-radius: 12px;
        border-left: 4px solid #f39c12;
    }

    textarea.form-control {
        font-family: 'Courier New', monospace;
    }

    @media (max-width: 768px) {
        .card-body {
            padding: 20px !important;
        }

        .preview-card {
            font-size: 12px;
        }

        .d-flex.justify-content-between {
            flex-direction: column;
            gap: 15px;
        }

        .d-flex.justify-content-between > div {
            width: 100%;
        }

        .d-flex.justify-content-between .btn {
            width: 100%;
        }
    }
</style>

<script>
    const categoryNames = {
        'nutrition': '🍎 Питание',
        'sport': '💪 Спорт и фитнес',
        'mental': '🧠 Ментальное здоровье',
        'lifestyle': '❤️ Здоровый образ жизни',
        'wellness': '🌸 Wellness и саморазвитие'
    };

    const imageInput = document.getElementById('image-input');
    const imageUploadArea = document.getElementById('image-upload-area');
    const uploadPlaceholder = document.querySelector('.upload-placeholder');
    const imagePreview = document.querySelector('.image-preview');
    const previewImg = document.getElementById('image-preview');
    const selectImageBtn = document.getElementById('select-image-btn');
    const removeImageBtn = document.getElementById('remove-image');

    function showImagePreview(file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            uploadPlaceholder.classList.add('d-none');
            imagePreview.classList.remove('d-none');
        };
        reader.readAsDataURL(file);
    }

    imageUploadArea.addEventListener('click', function(e) {
        if (e.target !== removeImageBtn && !removeImageBtn.contains(e.target)) {
            imageInput.click();
        }
    });

    selectImageBtn.addEventListener('click', function() {
        imageInput.click();
    });

    imageInput.addEventListener('change', function(e) {
        if (e.target.files && e.target.files[0]) {
            showImagePreview(e.target.files[0]);
        }
    });

    removeImageBtn.addEventListener('click', function() {
        imageInput.value = '';
        uploadPlaceholder.classList.remove('d-none');
        imagePreview.classList.add('d-none');
    });

    imageUploadArea.addEventListener('dragover', function(e) {
        e.preventDefault();
        imageUploadArea.style.borderColor = '#e67e22';
        imageUploadArea.style.background = '#fff8f0';
    });

    imageUploadArea.addEventListener('dragleave', function(e) {
        e.preventDefault();
        imageUploadArea.style.borderColor = '#f39c12';
        imageUploadArea.style.background = '#f8f9fa';
    });

    imageUploadArea.addEventListener('drop', function(e) {
        e.preventDefault();
        imageUploadArea.style.borderColor = '#f39c12';
        imageUploadArea.style.background = '#f8f9fa';

        const files = e.dataTransfer.files;
        if (files.length > 0 && files[0].type.match('image.*')) {
            imageInput.files = files;
            showImagePreview(files[0]);
        }
    });

    const titleInput = document.querySelector('#article-name');
    const categorySelect = document.querySelector('#article-category');
    const descTextarea = document.querySelector('#article-description');
    const contentTextarea = document.querySelector('#article-content');
    const previewTitle = document.getElementById('preview-title');
    const previewCategory = document.getElementById('preview-category');
    const previewDesc = document.getElementById('preview-description');
    const previewContent = document.getElementById('preview-content');

    function updatePreview() {
        if (titleInput && titleInput.value) {
            previewTitle.textContent = titleInput.value;
        } else {
            previewTitle.textContent = '<?= Html::encode($article->name) ?>';
        }

        if (categorySelect && categorySelect.value) {
            previewCategory.textContent = categoryNames[categorySelect.value] || categorySelect.value;
            previewCategory.className = 'badge bg-success';
        } else {
            previewCategory.textContent = '<?= $article->category ? ($categoryNames[$article->category] ?? $article->category) : 'Категория не выбрана' ?>';
            previewCategory.className = 'badge bg-secondary';
        }

        if (descTextarea && descTextarea.value) {
            let desc = descTextarea.value;
            if (desc.length > 80) desc = desc.substring(0, 80) + '...';
            previewDesc.textContent = desc;
        } else {
            let desc = '<?= Html::encode($article->description) ?>';
            if (desc.length > 80) desc = desc.substring(0, 80) + '...';
            previewDesc.textContent = desc || 'Краткое описание статьи...';
        }

        if (contentTextarea && contentTextarea.value) {
            let content = contentTextarea.value.replace(/<[^>]*>/g, '');
            if (content.length > 100) content = content.substring(0, 100) + '...';
            previewContent.innerHTML = '<i class="fas fa-align-left me-1"></i> ' + content;
        } else {
            let content = '<?= preg_replace('/<[^>]*>/', '', $article->content) ?>';
            if (content.length > 100) content = content.substring(0, 100) + '...';
            previewContent.innerHTML = '<i class="fas fa-align-left me-1"></i> ' + (content || 'Текст статьи...');
        }
    }

    if (titleInput) titleInput.addEventListener('input', updatePreview);
    if (categorySelect) categorySelect.addEventListener('change', updatePreview);
    if (descTextarea) descTextarea.addEventListener('input', updatePreview);
    if (contentTextarea) contentTextarea.addEventListener('input', updatePreview);

    updatePreview();
</script>