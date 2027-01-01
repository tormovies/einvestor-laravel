@extends('layouts.app')

@section('title', 'Редактировать пост - Админ-панель - EInvestor')

@section('content')
<div class="content">
    @include('admin.partials.navigation')
    <h1>Редактировать пост: {{ $post->title }}</h1>
    
    <style>
        .post-form {
            max-width: 1000px;
            margin: 0 auto;
            padding: 1.5rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }

        @media (min-width: 768px) {
            .form-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .form-grid .full-width {
                grid-column: 1 / -1;
            }
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #374151;
            font-size: 0.875rem;
        }

        .form-group input[type="text"],
        .form-group input[type="number"],
        .form-group input[type="file"],
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 0.875rem;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .form-group input:disabled {
            background: #f3f4f6;
            color: #6b7280;
            cursor: not-allowed;
        }

        .form-group .help-text {
            font-size: 0.75rem;
            color: #6b7280;
            margin-top: 0.25rem;
        }

        .form-group .error {
            color: #dc2626;
            font-size: 0.75rem;
            margin-top: 0.25rem;
        }

        /* Чипсы для категорий и тегов */
        .chips-wrapper {
            position: relative;
        }

        .chips-container {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            padding: 0.5rem;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            min-height: 48px;
            background: #fff;
            align-items: center;
        }

        .chip {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.375rem 0.75rem;
            background: #2563eb;
            color: #fff;
            border-radius: 9999px;
            font-size: 0.875rem;
        }

        .chip .chip-remove {
            cursor: pointer;
            margin-left: 0.25rem;
            font-weight: bold;
            opacity: 0.8;
        }

        .chip .chip-remove:hover {
            opacity: 1;
        }

        .chips-input-wrapper {
            position: relative;
            flex: 1;
            min-width: 150px;
        }

        .chips-input {
            width: 100%;
            border: none;
            outline: none;
            padding: 0.5rem;
            font-size: 0.875rem;
            background: transparent;
        }

        .chips-dropdown {
            position: absolute;
            top: calc(100% + 0.25rem);
            left: 0;
            right: 0;
            background: #fff;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            max-height: 400px;
            overflow-y: auto;
            z-index: 1000;
            display: none;
        }

        .chips-dropdown.show {
            display: block;
        }

        .chips-dropdown-item {
            padding: 0.75rem;
            cursor: pointer;
            border-bottom: 1px solid #f3f4f6;
        }

        .chips-dropdown-item:hover {
            background: #f3f4f6;
        }

        .chips-dropdown-item:last-child {
            border-bottom: none;
        }

        .chips-dropdown-item.disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .chips-dropdown-item.create-new {
            background: #eff6ff;
            color: #2563eb;
            font-weight: 500;
        }

        .chips-dropdown-item.create-new:hover {
            background: #dbeafe;
        }

        /* Визуальный редактор */
        .editor-container {
            border: 1px solid #d1d5db;
            border-radius: 6px;
            overflow: hidden;
            background: #fff;
        }

        .editor-content {
            min-height: 300px;
            max-height: 480px;
            overflow: hidden;
        }

        .editor-content .ql-editor {
            min-height: 300px;
            max-height: 480px;
            font-size: 0.875rem;
            line-height: 1.6;
            overflow-y: auto;
            padding: 1rem;
        }

        .editor-content .ql-editor ol,
        .editor-content .ql-editor ul {
            padding-left: 1.5em;
            margin: 1em 0;
        }

        .editor-content .ql-editor ol {
            list-style-type: decimal;
        }

        .editor-content .ql-editor ul {
            list-style-type: disc;
        }

        .editor-content .ql-editor li {
            margin: 0.5em 0;
        }

        .editor-content .ql-editor ol li,
        .editor-content .ql-editor ul li {
            display: list-item;
            padding-left: 0.25em;
        }

        .editor-content .ql-container {
            font-family: inherit;
        }

        .editor-content .ql-snow .ql-stroke {
            stroke: #374151;
        }

        .editor-content .ql-snow .ql-fill {
            fill: #374151;
        }

        /* Кнопки формы */
        .form-actions {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            flex-wrap: wrap;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 6px;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: #2563eb;
            color: #fff;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .btn-secondary {
            background: #6b7280;
            color: #fff;
        }

        .btn-secondary:hover {
            background: #4b5563;
        }

        /* Стили для файлов */
        .files-section {
            background: #f9fafb;
            padding: 1rem;
            border-radius: 6px;
            margin-bottom: 1rem;
        }

        .file-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.5rem;
            background: white;
            border-radius: 4px;
            margin-bottom: 0.25rem;
            border: 1px solid #e5e7eb;
        }

        @media (max-width: 767px) {
            .post-form {
                padding: 1rem;
            }

            .form-grid {
                gap: 1rem;
            }

            .chips-container {
                min-height: 56px;
            }
        }
    </style>

    <form action="{{ route('admin.posts.update', $post->id) }}" method="POST" enctype="multipart/form-data" class="post-form">
        @csrf
        @method('PUT')
        
        <div class="form-grid">
            <div class="form-group full-width">
                <label for="title">Заголовок *</label>
                <input type="text" name="title" id="title" value="{{ old('title', $post->title) }}" required>
                @error('title') <span class="error">{{ $message }}</span> @enderror
            </div>
            
            <div class="form-group full-width">
                <label for="slug">Slug (URL)</label>
                <input type="text" name="slug" id="slug" value="{{ old('slug', $post->slug) }}">
                @error('slug') <span class="error">{{ $message }}</span> @enderror
            </div>
            
            <div class="form-group full-width">
                <label for="excerpt">Краткое описание</label>
                <textarea name="excerpt" id="excerpt" rows="3">{{ old('excerpt', $post->excerpt) }}</textarea>
                @error('excerpt') <span class="error">{{ $message }}</span> @enderror
            </div>
            
            <div class="form-group full-width">
                <label for="content">Содержание</label>
                <div style="margin-bottom: 0.5rem;">
                    <button type="button" class="btn" id="ds-format-btn" style="background: #7c3aed; color: #fff;">Форматировать DeepSeek</button>
                    <button type="button" class="btn" id="insert-code-btn" style="background: #374151; color: #fff; margin-left: 0.5rem;">&lt;/&gt; Вставить код</button>
                    <button type="button" class="btn" id="insert-table-btn" style="background: #374151; color: #fff; margin-left: 0.5rem;">Таблица</button>
                    <span class="help-text" style="margin-left: 0.5rem;">AI улучшит структуру текста; картинки, код и таблицы не изменятся (предпросмотр со сверкой).</span>
                </div>
                <div class="editor-container">
                    <div id="editor-content" class="editor-content"></div>
                </div>
                <textarea name="content" id="content" style="display: none;">{{ old('content', $post->content) }}</textarea>
                @error('content') <span class="error">{{ $message }}</span> @enderror
            </div>
            
            <div class="form-group">
                <label for="status">Статус *</label>
                <select name="status" id="status" required>
                    <option value="publish" {{ old('status', $post->status) === 'publish' ? 'selected' : '' }}>Опубликовано</option>
                    <option value="draft" {{ old('status', $post->status) === 'draft' ? 'selected' : '' }}>Черновик</option>
                </select>
                @error('status') <span class="error">{{ $message }}</span> @enderror
            </div>
            
            <!-- Категории (чипсы с поиском) -->
            <div class="form-group full-width">
                <label>Категории</label>
                <div class="chips-wrapper">
                    <div class="chips-container" id="categories-container">
                        <div class="chips-input-wrapper">
                            <input type="text" class="chips-input" id="categories-input" placeholder="Начните вводить для поиска...">
                            <div class="chips-dropdown" id="categories-dropdown"></div>
                        </div>
                    </div>
                </div>
                <div id="categories-hidden-inputs"></div>
                @error('categories') <span class="error">{{ $message }}</span> @enderror
            </div>
            
            <!-- Теги (чипсы с поиском) -->
            <div class="form-group full-width">
                <label>Теги</label>
                <div class="chips-wrapper">
                    <div class="chips-container" id="tags-container">
                        <div class="chips-input-wrapper">
                            <input type="text" class="chips-input" id="tags-input" placeholder="Начните вводить для поиска...">
                            <div class="chips-dropdown" id="tags-dropdown"></div>
                        </div>
                    </div>
                </div>
                <div id="tags-hidden-inputs"></div>
                @error('tags') <span class="error">{{ $message }}</span> @enderror
            </div>
            
            <!-- Прикрепленные файлы -->
            <div class="form-group full-width" style="margin-top: 2rem; padding-top: 2rem; border-top: 2px solid #e5e7eb;">
                <h2 style="font-size: 1.25rem; margin-bottom: 1rem; color: #374151;">Прикрепленные файлы</h2>
                
                <!-- Список существующих файлов -->
                @if($post->files && $post->files->count() > 0)
                <div class="files-section">
                    <strong style="display: block; margin-bottom: 0.5rem;">
                        Загруженные файлы ({{ $post->files->sum('download_count') }} скачиваний всего):
                    </strong>
                    @foreach($post->files as $file)
                        <div class="file-item">
                            <div style="flex: 1;">
                                <strong>{{ $file->file_name }}</strong>
                                @if($file->file_size)
                                    <span style="color: #6b7280; font-size: 0.875rem;">({{ $file->formatted_size }})</span>
                                @endif
                                <span style="color: #6b7280; font-size: 0.875rem; margin-left: 0.5rem;">
                                    | Скачиваний: <strong>{{ $file->download_count }}</strong>
                                </span>
                            </div>
                            <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; margin: 0;">
                                <input type="checkbox" name="delete_files[]" value="{{ $file->id }}" 
                                       style="width: 1.25rem; height: 1.25rem;">
                                <span style="color: #dc2626; font-size: 0.875rem;">Удалить</span>
                            </label>
                        </div>
                    @endforeach
                </div>
                @endif
                
                <div class="form-group">
                    <label for="files">Загрузить новые файлы</label>
                    <input type="file" name="files[]" id="files" multiple accept=".mq4,.ex4,.mq5,.ex5,.zip,.rar,.7z">
                    <span class="help-text">Можно выбрать несколько файлов. Типы: MQ4, EX4, MQ5, EX5, архивы (ZIP, RAR, 7Z). Максимум 10MB каждый.</span>
                    @error('files.*') <span class="error">{{ $message }}</span> @enderror
                </div>
            </div>
            
            <!-- SEO настройки -->
            <div class="form-group full-width" style="margin-top: 2rem; padding-top: 2rem; border-top: 2px solid #e5e7eb;">
                <h2 style="font-size: 1.25rem; margin-bottom: 1rem; color: #374151; display: inline-block;">SEO настройки</h2>
                <button type="button" class="btn" id="ds-seo-btn" style="background: #7c3aed; color: #fff; margin-left: 1rem;">Помощь DeepSeek</button>
            </div>
            
            <div class="form-group full-width">
                <label for="seo_title">SEO Title (Meta Title)</label>
                <input type="text" name="seo_title" id="seo_title" value="{{ old('seo_title', $post->seo_title) }}" maxlength="255">
                <span class="help-text">Заголовок страницы для поисковых систем (50-60 символов). Если не указан, будет использован заголовок статьи.</span>
                @error('seo_title') <span class="error">{{ $message }}</span> @enderror
            </div>
            
            <div class="form-group full-width">
                <label for="seo_description">SEO Description (Meta Description)</label>
                <textarea name="seo_description" id="seo_description" rows="3" maxlength="320">{{ old('seo_description', $post->seo_description) }}</textarea>
                <span class="help-text">Описание страницы для поисковых систем (150-160 символов). Если не указано, будет использовано краткое описание.</span>
                @error('seo_description') <span class="error">{{ $message }}</span> @enderror
            </div>
            
            <div class="form-group full-width">
                <label for="seo_h1">H1 Заголовок</label>
                <input type="text" name="seo_h1" id="seo_h1" value="{{ old('seo_h1', $post->seo_h1) }}" maxlength="255">
                <span class="help-text">Основной заголовок страницы (H1). Если не указан, будет использован заголовок статьи.</span>
                @error('seo_h1') <span class="error">{{ $message }}</span> @enderror
            </div>
            
            <div class="form-group full-width">
                <label for="seo_intro_text">Текст под H1</label>
                <textarea name="seo_intro_text" id="seo_intro_text" rows="3">{{ old('seo_intro_text', $post->seo_intro_text) }}</textarea>
                <span class="help-text">Вводный текст, который будет отображаться сразу под основным заголовком H1.</span>
                @error('seo_intro_text') <span class="error">{{ $message }}</span> @enderror
            </div>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Сохранить изменения</button>
            <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary">Отмена</a>
        </div>
    </form>
</div>

<!-- Quill.js для визуального редактора (локально, без CDN) -->
<link href="{{ asset('vendor/quill/quill.snow.css') }}" rel="stylesheet">
<script src="{{ asset('vendor/quill/quill.js') }}"></script>

<style>
    .code-modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 11000;
        align-items: center;
        justify-content: center;
        padding: 1rem;
    }
    .code-modal-overlay.active {
        display: flex;
    }
    .code-modal {
        background: #fff;
        border-radius: 10px;
        width: 100%;
        max-width: 760px;
        max-height: 90vh;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    }
    .code-modal-header {
        padding: 1rem 1.25rem;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .code-modal-header h3 {
        margin: 0;
        font-size: 1.05rem;
        color: #1f2937;
    }
    .code-modal-close {
        background: none;
        border: none;
        font-size: 1.5rem;
        line-height: 1;
        cursor: pointer;
        color: #6b7280;
        padding: 0.25rem 0.5rem;
    }
    .code-modal-close:hover {
        color: #374151;
    }
    .code-modal-body {
        padding: 1rem 1.25rem;
        overflow-y: auto;
    }
    .code-modal-body .code-lang-row {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 0.75rem;
    }
    .code-modal-body label {
        font-size: 0.875rem;
        font-weight: 500;
        color: #374151;
    }
    .code-modal-body select {
        padding: 0.5rem;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 0.875rem;
    }
    .code-modal-body textarea {
        width: 100%;
        min-height: 260px;
        padding: 0.75rem;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-family: Consolas, Monaco, 'Courier New', monospace;
        font-size: 0.8125rem;
        line-height: 1.5;
        resize: vertical;
        white-space: pre;
        tab-size: 4;
    }
    .code-modal-body textarea:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }
    .code-modal-body .code-hint {
        font-size: 0.75rem;
        color: #6b7280;
        margin-top: 0.5rem;
    }
    .code-modal-footer {
        padding: 0.875rem 1.25rem;
        border-top: 1px solid #e5e7eb;
        display: flex;
        justify-content: flex-end;
        gap: 0.75rem;
    }
    .table-grid-editor {
        border-collapse: collapse;
        width: 100%;
    }
    .table-grid-editor td {
        border: 1px solid #cbd5e1;
        padding: 0.375rem 0.5rem;
        min-width: 90px;
        font-size: 0.8125rem;
    }
    .table-grid-editor td:focus {
        outline: 2px solid #2563eb;
        outline-offset: -2px;
        background: #eff6ff;
    }
</style>

<!-- Модалка вставки кода -->
<div class="code-modal-overlay" id="code-modal-overlay">
    <div class="code-modal">
        <div class="code-modal-header">
            <h3>Вставить код</h3>
            <button type="button" class="code-modal-close" id="code-modal-close">&times;</button>
        </div>
        <div class="code-modal-body">
            <div class="code-lang-row">
                <label for="code-lang">Язык:</label>
                <select id="code-lang">
                    <option value="mql4">MQL4</option>
                    <option value="mql5">MQL5</option>
                    <option value="php">PHP</option>
                    <option value="js">JavaScript</option>
                    <option value="html">HTML</option>
                    <option value="css">CSS</option>
                    <option value="bash">Bash</option>
                    <option value="plain">Простой текст</option>
                </select>
            </div>
            <textarea id="code-input" placeholder="Вставьте исходный код..." spellcheck="false"></textarea>
            <div class="code-hint">Код сохранит переносы строк и отступы. Для выхода из блока кода нажмите Enter на пустой строке внизу блока.</div>
        </div>
        <div class="code-modal-footer">
            <button type="button" class="btn btn-secondary" id="code-modal-cancel">Отмена</button>
            <button type="button" class="btn btn-primary" id="code-modal-insert">Вставить</button>
        </div>
        <input type="hidden" id="code-edit-pre" value="">
    </div>
</div>

<!-- Модалка вставки таблицы -->
<div class="code-modal-overlay" id="table-modal-overlay">
    <div class="code-modal">
        <div class="code-modal-header">
            <h3>Вставить таблицу</h3>
            <button type="button" class="code-modal-close" id="table-modal-close">&times;</button>
        </div>
        <div class="code-modal-body">
            <div class="code-lang-row" style="margin-bottom: 1rem;">
                <label for="table-rows">Строк:</label>
                <input type="number" id="table-rows" value="3" min="1" max="30" style="width: 70px; padding: 0.5rem; border: 1px solid #d1d5db; border-radius: 6px;">
                <label for="table-cols" style="margin-left: 1rem;">Колонок:</label>
                <input type="number" id="table-cols" value="3" min="1" max="10" style="width: 70px; padding: 0.5rem; border: 1px solid #d1d5db; border-radius: 6px;">
                <button type="button" class="btn" id="table-gen-btn" style="background: #2563eb; color: #fff;">Создать сетку</button>
            </div>
            <div id="table-editor-wrap" style="margin-bottom: 1rem; overflow-x: auto;"></div>
            <label style="display: block; margin-bottom: 0.25rem;">Или вставить готовый HTML таблицы:</label>
            <textarea id="table-html-input" style="min-height: 140px;" placeholder="<table><thead>...</thead><tbody><tr><td>...</td></tr></tbody></table>" spellcheck="false"></textarea>
            <div class="code-hint">Двойной клик по таблице в тексте — редактирование. Ячейки: Enter — новая строка, Tab — следующая ячейка.</div>
        </div>
        <div class="code-modal-footer">
            <button type="button" class="btn btn-secondary" id="table-modal-cancel">Отмена</button>
            <button type="button" class="btn btn-primary" id="table-modal-insert">Вставить</button>
        </div>
        <input type="hidden" id="table-edit-el" value="">
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Инициализация визуального редактора
        const quill = new Quill('#editor-content', {
            theme: 'snow',
            modules: {
                toolbar: [
                    [{ 'header': [1, 2, 3, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                    [{ 'color': [] }, { 'background': [] }],
                    ['code-block'],
                    ['link', 'image'],
                    ['clean']
                ]
            }
        });

        // Загрузка существующего контента
        const contentTextarea = document.getElementById('content');
        if (contentTextarea && contentTextarea.value) {
            try {
                quill.setText('');
                quill.clipboard.dangerouslyPasteHTML(0, contentTextarea.value);
            } catch (e) {
                console.error('Error loading content:', e);
                quill.root.innerHTML = contentTextarea.value;
            }
        }

        // Блот таблицы: атомарный блок по тегу TABLE (сохраняет верстку при загрузке и вставке)
        const BlockEmbed = Quill.import('blots/block/embed');
        class TableBlot extends BlockEmbed {
            static create(value) {
                const node = super.create();
                node.innerHTML = typeof value === 'string' && value.trim() !== '' ? value : '<tbody><tr><td>&nbsp;</td></tr></tbody>';
                return node;
            }
            static value(node) {
                return node.innerHTML;
            }
        }
        TableBlot.blotName = 'table';
        TableBlot.tagName = 'TABLE';
        Quill.register(TableBlot, true);

        // Тултип ссылки: не даём уехать за нижний край редактора (иначе обрезается overflow:hidden)
        quill.theme.tooltip.position = function(reference) {
            const left = reference.left + reference.width / 2 - this.root.offsetWidth / 2;
            const editor = quill.container;
            const editorBounds = editor.getBoundingClientRect();
            let top = reference.bottom + quill.root.scrollTop;
            const tooltipHeight = this.root.offsetHeight || 36;
            const editorHeight = editor.clientHeight;
            if (top + tooltipHeight > editorHeight) {
                const refHeight = reference.bottom - reference.top;
                top = Math.max(0, reference.top - refHeight - tooltipHeight + quill.root.scrollTop);
                this.root.classList.add('ql-flip');
            } else {
                this.root.classList.remove('ql-flip');
            }
            this.root.style.top = top + 'px';
            let shift = 0;
            let rightLimit = editorBounds.width;
            if (left + this.root.offsetWidth > rightLimit) {
                shift = rightLimit - (left + this.root.offsetWidth);
            }
            let finalLeft = Math.max(0, left + shift);
            this.root.style.left = finalLeft + 'px';
            return shift;
        };

        // Сохранение контента в textarea перед отправкой формы
        const form = document.querySelector('.post-form');
        if (form && contentTextarea) {
            form.addEventListener('submit', function(e) {
                const quillContent = quill.root.innerHTML;
                contentTextarea.value = quillContent;
            });
        }

        // DeepSeek: доступ к редактору из внешних обработчиков
        window.dsGetQuill = function() { return quill; };
        window.dsOnFormatApplied = function(html) {
            try {
                quill.setText('');
                quill.clipboard.dangerouslyPasteHTML(0, html);
            } catch (e) {
                quill.root.innerHTML = html;
            }
            document.getElementById('content').value = quill.root.innerHTML;
        };

        // Вставка блока кода
        const codeModal = document.getElementById('code-modal-overlay');
        const codeInput = document.getElementById('code-input');
        const codeLang = document.getElementById('code-lang');
        const codeEditPre = document.getElementById('code-edit-pre');

        function openCodeModal(preElement) {
            codeEditPre.value = preElement ? '1' : '';
            codeInput.value = preElement ? preElement.textContent : '';
            const existing = preElement && (preElement.getAttribute('data-lang') || (preElement.querySelector('code') && preElement.querySelector('code').className.match(/language-([\w-]+)/) || [])[1]);
            codeLang.value = existing && codeLang.querySelector(`option[value="${existing}"]`) ? existing : 'plain';
            codeModal.classList.add('active');
            codeInput.focus();
        }

        function closeCodeModal() {
            codeModal.classList.remove('active');
            codeInput.value = '';
            codeEditPre.value = '';
        }

        document.getElementById('insert-code-btn').addEventListener('click', function() {
            // Если курсор внутри существующего pre - редактируем его
            const range = quill.getSelection(true);
            let inPre = null;
            if (range) {
                const blot = quill.scroll.descendants(
                    function(b) { return b.domNode && b.domNode.tagName === 'PRE'; },
                    range.index,
                    range.length
                );
                if (blot && blot.length > 0) inPre = blot[0].domNode;
            }
            openCodeModal(inPre);
        });

        document.getElementById('code-modal-close').addEventListener('click', closeCodeModal);
        document.getElementById('code-modal-cancel').addEventListener('click', closeCodeModal);
        codeModal.addEventListener('click', function(e) {
            if (e.target === codeModal) closeCodeModal();
        });

        document.getElementById('code-modal-insert').addEventListener('click', function() {
            const text = codeInput.value.replace(/\r\n/g, '\n').replace(/\n+$/, '');
            const lang = codeLang.value;
            const editing = codeEditPre.value === '1';

            if (text.trim() === '') {
                if (editing) {
                    // Пустой код в режиме правки - удаляем блок
                    const pre = findPreAtCursor();
                    if (pre) {
                        const blot = window.Quill.find(pre);
                        if (blot) {
                            const index = quill.getIndex(blot);
                            quill.deleteText(index, blot.length(), 'user');
                        }
                    }
                }
                closeCodeModal();
                return;
            }

            const lines = text.split('\n').map(function(line) {
                return { insert: line + '\n', attributes: { 'code-block': true } };
            });

            if (editing) {
                const pre = findPreAtCursor();
                if (pre) {
                    const blot = window.Quill.find(pre);
                    if (blot) {
                        const index = quill.getIndex(blot);
                        quill.deleteText(index, blot.length(), 'user');
                        quill.insertText(index, '', 'user');
                        updateContents(lines, index);
                        document.getElementById('content').value = quill.root.innerHTML;
                        closeCodeModal();
                        return;
                    }
                }
            }

            const range = quill.getSelection(true);
            const insertIndex = range ? range.index : quill.getLength();
            updateContents(lines, insertIndex);
            quill.setSelection(insertIndex + text.length + 1, 'user');
            document.getElementById('content').value = quill.root.innerHTML;
            closeCodeModal();
        });

        function updateContents(lines, index) {
            const Delta = quill.constructor.import('delta');
            const delta = new Delta();
            delta.retain(index);
            lines.forEach(function(line) { delta.insert(line.insert, line.attributes); });
            quill.updateContents(delta, 'user');
        }

        function findPreAtCursor() {
            const range = quill.getSelection();
            if (!range) return null;
            const blots = quill.scroll.descendants(
                function(b) { return b.domNode && b.domNode.tagName === 'PRE'; },
                range.index,
                Math.max(range.length, 1)
            );
            return blots && blots.length > 0 ? blots[0].domNode : null;
        }

        // Синхронизация content при каждом изменении
        quill.on('text-change', function() {
            document.getElementById('content').value = quill.root.innerHTML;
        });

        // ===== Вставка/редактирование таблиц =====
        const tableModal = document.getElementById('table-modal-overlay');
        const tableHtmlInput = document.getElementById('table-html-input');
        const tableEditEl = document.getElementById('table-edit-el');
        const tableEditorWrap = document.getElementById('table-editor-wrap');

        function findTableAtCursor() {
            const range = quill.getSelection();
            if (!range) return null;
            const blots = quill.scroll.descendants(
                function(b) { return b.domNode && b.domNode.tagName === 'TABLE'; },
                range.index,
                Math.max(range.length, 1)
            );
            return blots && blots.length > 0 ? blots[0].domNode : null;
        }

        function openTableModal(tableEl) {
            tableEditEl.value = tableEl ? '1' : '';
            tableHtmlInput.value = tableEl ? tableEl.outerHTML : '';
            tableEditorWrap.innerHTML = '';
            if (!tableEl) {
                buildGrid(parseInt(document.getElementById('table-rows').value, 10) || 3, parseInt(document.getElementById('table-cols').value, 10) || 3);
            }
            tableModal.classList.add('active');
            if (!tableEl) document.getElementById('table-rows').focus();
        }

        function closeTableModal() {
            tableModal.classList.remove('active');
            tableHtmlInput.value = '';
            tableEditEl.value = '';
            tableEditorWrap.innerHTML = '';
        }

        function buildGrid(rows, cols) {
            const table = document.createElement('table');
            table.className = 'table-grid-editor';
            const tbody = document.createElement('tbody');
            for (let r = 0; r < rows; r++) {
                const tr = document.createElement('tr');
                for (let c = 0; c < cols; c++) {
                    const td = document.createElement('td');
                    td.contentEditable = 'true';
                    td.textContent = '';
                    tr.appendChild(td);
                }
                tbody.appendChild(tr);
            }
            table.appendChild(tbody);
            tableEditorWrap.innerHTML = '';
            tableEditorWrap.appendChild(table);
        }

        document.getElementById('table-gen-btn').addEventListener('click', function() {
            buildGrid(parseInt(document.getElementById('table-rows').value, 10) || 3, parseInt(document.getElementById('table-cols').value, 10) || 3);
        });

        document.getElementById('insert-table-btn').addEventListener('click', function() {
            openTableModal(findTableAtCursor());
        });

        document.getElementById('table-modal-close').addEventListener('click', closeTableModal);
        document.getElementById('table-modal-cancel').addEventListener('click', closeTableModal);
        tableModal.addEventListener('click', function(e) {
            if (e.target === tableModal) closeTableModal();
        });

        document.getElementById('table-html-input').addEventListener('input', function() {
            if (this.value.trim() !== '') tableEditorWrap.innerHTML = '';
        });

        document.getElementById('table-modal-insert').addEventListener('click', function() {
            let html = '';
            if (tableEditorWrap.querySelector('table')) {
                // Собираем из сетки
                const grid = tableEditorWrap.querySelector('table');
                const tbl = document.createElement('table');
                const tbody = document.createElement('tbody');
                grid.querySelectorAll('tr').forEach(function(tr) {
                    const newTr = document.createElement('tr');
                    tr.querySelectorAll('td').forEach(function(td) {
                        const newTd = document.createElement('td');
                        newTd.innerHTML = td.innerHTML.replace(/<br\s*\/?>$/i, '').trim() === '' ? '&nbsp;' : td.innerHTML;
                        newTr.appendChild(newTd);
                    });
                    tbody.appendChild(newTr);
                });
                tbl.appendChild(tbody);
                html = tbl.outerHTML;
            } else {
                const raw = tableHtmlInput.value.trim();
                if (raw !== '') {
                    // Парсим введённый HTML, берём первую таблицу
                    const tmp = document.createElement('div');
                    tmp.innerHTML = raw;
                    const found = tmp.querySelector('table');
                    html = found ? found.outerHTML : '';
                }
            }

            if (html.trim() === '') {
                closeTableModal();
                return;
            }

            const editing = tableEditEl.value === '1';
            if (editing) {
                const old = findTableAtCursor();
                if (old) {
                    const blot = window.Quill.find(old);
                    if (blot) {
                        const index = quill.getIndex(blot);
                        const Delta = quill.constructor.import('delta');
                        const delta = new Delta().retain(index).delete(blot.length()).insert({ table: html });
                        quill.updateContents(delta, 'user');
                        document.getElementById('content').value = quill.root.innerHTML;
                        closeTableModal();
                        return;
                    }
                }
            }

            const range = quill.getSelection(true);
            const insertIndex = range ? range.index : quill.getLength();
            const Delta = quill.constructor.import('delta');
            const delta = new Delta().retain(insertIndex).insert('\n').insert({ table: html }).insert('\n');
            quill.updateContents(delta, 'user');
            document.getElementById('content').value = quill.root.innerHTML;
            closeTableModal();
        });

        // Двойной клик по таблице в редакторе - открывает модалку правки
        quill.root.addEventListener('dblclick', function(e) {
            const t = e.target.closest('table');
            if (t) openTableModal(t);
        });
    });

    // Данные для категорий и тегов
    const categoriesData = @json($categories->map(fn($c) => ['id' => $c->id, 'name' => $c->name]));
    const tagsData = @json($tags->map(fn($t) => ['id' => $t->id, 'name' => $t->name]));

    // Выбранные элементы
    @php
        $selectedCategories = [];
        if ($post->categories) {
            $selectedCategories = $post->categories->pluck('id')->toArray();
        }
        if (old('categories')) {
            $selectedCategories = old('categories');
        }
        
        $selectedTags = [];
        if ($post->tags) {
            $selectedTags = $post->tags->pluck('id')->toArray();
        }
        if (old('tags')) {
            $selectedTags = old('tags');
        }
    @endphp
    let selectedCategories = @json($selectedCategories);
    let selectedTags = @json($selectedTags);

    // Функция для создания чипса
    function createChip(id, name, type) {
        const chip = document.createElement('div');
        chip.className = 'chip';
        chip.dataset.id = id;
        chip.innerHTML = `
            <span>${name}</span>
            <span class="chip-remove" onclick="removeChip(${id}, '${type}')">×</span>
        `;
        return chip;
    }

    // Функция для удаления чипса
    function removeChip(id, type) {
        if (type === 'categories') {
            selectedCategories = selectedCategories.filter(catId => catId != id);
            updateChips('categories', selectedCategories, categoriesData);
        } else {
            selectedTags = selectedTags.filter(tagId => tagId != id);
            updateChips('tags', selectedTags, tagsData);
        }
    }

    // Функция для обновления чипсов
    function updateChips(type, selected, data) {
        const container = document.getElementById(`${type}-container`);
        const hiddenInputs = document.getElementById(`${type}-hidden-inputs`);
        
        // Сохраняем поле ввода перед очисткой
        const inputWrapper = container.querySelector('.chips-input-wrapper');
        const inputWrapperClone = inputWrapper.cloneNode(true);
        
        // Очищаем контейнер
        container.innerHTML = '';
        
        // Добавляем выбранные чипсы
        selected.forEach(id => {
            const item = data.find(d => d.id == id);
            if (item) {
                const chip = createChip(item.id, item.name, type);
                container.appendChild(chip);
            }
        });
        
        // Добавляем поле ввода обратно
        container.appendChild(inputWrapperClone);
        
        // Восстанавливаем обработчики событий для нового поля ввода
        const newInput = inputWrapperClone.querySelector('.chips-input');
        if (type === 'categories') {
            newInput.addEventListener('input', function(e) {
                const query = e.target.value;
                showDropdown('categories', query, categoriesData, selectedCategories, false);
            });
            newInput.addEventListener('focus', function(e) {
                const query = e.target.value;
                showDropdown('categories', query, categoriesData, selectedCategories, true);
            });
        } else {
            newInput.addEventListener('input', function(e) {
                const query = e.target.value;
                showDropdown('tags', query, tagsData, selectedTags, false);
            });
            newInput.addEventListener('focus', function(e) {
                const query = e.target.value;
                showDropdown('tags', query, tagsData, selectedTags, true);
            });
        }
        
        // Обновляем скрытые input'ы
        hiddenInputs.innerHTML = '';
        selected.forEach(id => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = `${type}[]`;
            input.value = id;
            hiddenInputs.appendChild(input);
        });
    }

    // Функция для фильтрации и отображения выпадающего списка
    function showDropdown(type, query, data, selected, showAll = false) {
        const dropdown = document.getElementById(`${type}-dropdown`);
        dropdown.innerHTML = '';
        
        let filtered;
        if (showAll || query.length === 0) {
            // Показываем все невыбранные элементы
            filtered = data.filter(item => !selected.includes(item.id));
        } else {
            // Фильтруем по запросу
            filtered = data.filter(item => {
                const matches = item.name.toLowerCase().includes(query.toLowerCase());
                const notSelected = !selected.includes(item.id);
                return matches && notSelected;
            });
        }
        
        if (filtered.length === 0 && query.length > 0) {
            dropdown.innerHTML = '<div class="chips-dropdown-item disabled">Ничего не найдено</div>';
        } else {
            filtered.forEach(item => {
                const itemEl = document.createElement('div');
                itemEl.className = 'chips-dropdown-item';
                itemEl.textContent = item.name;
                itemEl.onclick = () => {
                    if (type === 'categories') {
                        selectedCategories.push(item.id);
                        updateChips('categories', selectedCategories, categoriesData);
                    } else {
                        selectedTags.push(item.id);
                        updateChips('tags', selectedTags, tagsData);
                    }
                    document.getElementById(`${type}-input`).value = '';
                    dropdown.classList.remove('show');
                };
                dropdown.appendChild(itemEl);
            });
        }
        
        dropdown.classList.add('show');
    }

    // Инициализация категорий
    updateChips('categories', selectedCategories, categoriesData);
    const categoriesInput = document.getElementById('categories-input');
    categoriesInput.addEventListener('input', function(e) {
        const query = e.target.value;
        showDropdown('categories', query, categoriesData, selectedCategories, false);
    });
    categoriesInput.addEventListener('focus', function(e) {
        const query = e.target.value;
        showDropdown('categories', query, categoriesData, selectedCategories, true);
    });

    // Инициализация тегов
    updateChips('tags', selectedTags, tagsData);
    const tagsInput = document.getElementById('tags-input');
    tagsInput.addEventListener('input', function(e) {
        const query = e.target.value;
        showDropdown('tags', query, tagsData, selectedTags, false);
    });
    tagsInput.addEventListener('focus', function(e) {
        const query = e.target.value;
        showDropdown('tags', query, tagsData, selectedTags, true);
    });

    // Закрытие выпадающих списков при клике вне
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.chips-wrapper')) {
            document.querySelectorAll('.chips-dropdown').forEach(dropdown => {
                dropdown.classList.remove('show');
            });
        }
    });

    // DeepSeek: кнопки
    document.getElementById('ds-format-btn').addEventListener('click', function() {
        const q = window.dsGetQuill ? window.dsGetQuill() : null;
        if (q) document.getElementById('content').value = q.root.innerHTML;
        window.dsRunFormat();
    });
    document.getElementById('ds-seo-btn').addEventListener('click', function() {
        const q = window.dsGetQuill ? window.dsGetQuill() : null;
        if (q) document.getElementById('content').value = q.root.innerHTML;
        window.dsShowSeoHelp('post', document.getElementById('excerpt').value, document.getElementById('content').value);
    });
</script>

@include('admin.partials.deepseek-modal')
@endsection
