@php
    $dsRoutes = [
        'suggest' => route('admin.deepseek.suggest'),
        'format' => route('admin.deepseek.format'),
    ];
@endphp
<div id="ds-modal-overlay" class="ds-modal-overlay" style="display: none;">
    <div class="ds-modal" role="dialog" aria-modal="true" aria-labelledby="ds-modal-title">
        <div class="ds-modal-header">
            <h3 id="ds-modal-title">Помощь DeepSeek</h3>
            <button type="button" class="ds-modal-close" id="ds-modal-close" aria-label="Закрыть">&times;</button>
        </div>
        <div class="ds-modal-body" id="ds-modal-body">
            <div class="ds-loading" id="ds-modal-loading">
                <div class="ds-spinner"></div>
                <p>DeepSeek анализирует материал… Это может занять до минуты.</p>
            </div>
            <div class="ds-error" id="ds-modal-error" style="display: none;"></div>
            <div id="ds-modal-content" style="display: none;"></div>
        </div>
    </div>
</div>

<style>
    .ds-modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.55);
        z-index: 9000;
        display: flex;
        justify-content: flex-end;
    }

    .ds-modal {
        width: 520px;
        max-width: 95vw;
        height: 100%;
        background: #fff;
        box-shadow: -8px 0 30px rgba(0, 0, 0, 0.25);
        display: flex;
        flex-direction: column;
        animation: ds-slide-in 0.25s ease;
    }

    @keyframes ds-slide-in {
        from { transform: translateX(60px); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }

    .ds-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1rem 1.25rem;
        border-bottom: 1px solid #e5e7eb;
        background: #f9fafb;
    }

    .ds-modal-header h3 {
        margin: 0;
        font-size: 1.1rem;
        color: #1f2937;
    }

    .ds-modal-close {
        background: none;
        border: none;
        font-size: 1.75rem;
        line-height: 1;
        cursor: pointer;
        color: #6b7280;
        padding: 0 0.25rem;
    }

    .ds-modal-close:hover {
        color: #1f2937;
    }

    .ds-modal-body {
        flex: 1;
        overflow-y: auto;
        padding: 1.25rem;
    }

    .ds-loading {
        text-align: center;
        color: #6b7280;
        padding: 2.5rem 0;
    }

    .ds-spinner {
        width: 42px;
        height: 42px;
        margin: 0 auto 1rem;
        border: 4px solid #e5e7eb;
        border-top-color: #7c3aed;
        border-radius: 50%;
        animation: ds-spin 0.9s linear infinite;
    }

    @keyframes ds-spin {
        to { transform: rotate(360deg); }
    }

    .ds-error {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #dc2626;
        border-radius: 6px;
        padding: 1rem;
        margin-bottom: 1rem;
        font-size: 0.875rem;
        white-space: pre-wrap;
    }

    .ds-field {
        margin-bottom: 1.25rem;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        overflow: hidden;
    }

    .ds-field-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        padding: 0.6rem 0.85rem;
        background: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
    }

    .ds-field-header strong {
        font-size: 0.85rem;
        color: #374151;
    }

    .ds-field-length {
        font-size: 0.75rem;
        color: #9ca3af;
        white-space: nowrap;
    }

    .ds-field-length.over {
        color: #dc2626;
        font-weight: 600;
    }

    .ds-field-body {
        padding: 0.75rem 0.85rem;
        font-size: 0.875rem;
        color: #1f2937;
        white-space: pre-wrap;
        word-break: break-word;
    }

    .ds-field-actions {
        padding: 0.5rem 0.85rem;
        border-top: 1px solid #f3f4f6;
        display: flex;
        gap: 0.5rem;
    }

    .ds-btn {
        padding: 0.45rem 0.9rem;
        border: none;
        border-radius: 5px;
        font-size: 0.8rem;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.2s;
    }

    .ds-btn-insert {
        background: #2563eb;
        color: #fff;
    }

    .ds-btn-insert:hover {
        background: #1d4ed8;
    }

    .ds-btn-copy {
        background: #e5e7eb;
        color: #374151;
    }

    .ds-btn-copy:hover {
        background: #d1d5db;
    }

    .ds-diff-header {
        font-size: 0.85rem;
        color: #374151;
        margin-bottom: 0.75rem;
    }

    .ds-diff-columns {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.75rem;
    }

    .ds-diff-col {
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        overflow: hidden;
        min-width: 0;
    }

    .ds-diff-col-title {
        padding: 0.5rem 0.75rem;
        font-size: 0.8rem;
        font-weight: 600;
        background: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
        color: #374151;
    }

    .ds-diff-col.original .ds-diff-col-title {
        background: #fef2f2;
        color: #991b1b;
    }

    .ds-diff-col.formatted .ds-diff-col-title {
        background: #ecfdf5;
        color: #065f46;
    }

    .ds-diff-content {
        padding: 0.75rem;
        font-size: 0.8rem;
        line-height: 1.5;
        max-height: 46vh;
        overflow-y: auto;
        overflow-wrap: break-word;
    }

    .ds-diff-content.original {
        color: #6b7280;
    }

    .ds-diff-content img {
        max-width: 100%;
        height: auto;
    }

    .ds-diff-check {
        margin-top: 0.75rem;
        font-size: 0.8rem;
        padding: 0.5rem 0.75rem;
        border-radius: 6px;
    }

    .ds-diff-check.ok {
        background: #d1fae5;
        color: #065f46;
    }

    .ds-diff-check.fail {
        background: #fee2e2;
        color: #991b1b;
    }

    .ds-modal-footer {
        padding: 1rem 1.25rem;
        border-top: 1px solid #e5e7eb;
        display: flex;
        gap: 0.75rem;
        justify-content: flex-end;
        background: #f9fafb;
    }

    .ds-btn-lg {
        padding: 0.6rem 1.2rem;
        border: none;
        border-radius: 6px;
        font-size: 0.85rem;
        font-weight: 500;
        cursor: pointer;
    }

    .ds-btn-success {
        background: #059669;
        color: #fff;
    }

    .ds-btn-success:hover {
        background: #047857;
    }

    .ds-btn-secondary {
        background: #6b7280;
        color: #fff;
    }

    .ds-btn-secondary:hover {
        background: #4b5563;
    }

    .ds-btn:disabled,
    .ds-btn-lg:disabled {
        opacity: 0.55;
        cursor: not-allowed;
    }
</style>

<script>
(function() {
    'use strict';

    const DS_ROUTES = @json($dsRoutes);
    const overlay = document.getElementById('ds-modal-overlay');
    const titleEl = document.getElementById('ds-modal-title');
    const loadingEl = document.getElementById('ds-modal-loading');
    const errorEl = document.getElementById('ds-modal-error');
    const contentEl = document.getElementById('ds-modal-content');
    const footerEl = document.createElement('div');
    footerEl.className = 'ds-modal-footer';
    footerEl.style.display = 'none';

    let mode = 'seo';
    let seoSuggestions = {};
    let formattedHtml = '';
    let originalHtml = '';
    let targetField = null;
    let formatApplied = false;

    function csrfToken() {
        return document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    }

    function postForm(url, data) {
        const formData = new FormData();
        Object.keys(data).forEach(key => formData.append(key, data[key]));
        formData.append('_token', csrfToken());

        return fetch(url, {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        }).then(response => response.json().then(json => ({ ok: response.ok, json })));
    }

    function openModal() {
        overlay.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        overlay.style.display = 'none';
        document.body.style.overflow = '';
    }

    function resetModal() {
        loadingEl.style.display = 'block';
        errorEl.style.display = 'none';
        contentEl.style.display = 'none';
        contentEl.innerHTML = '';
        footerEl.style.display = 'none';
    }

    function showError(message) {
        loadingEl.style.display = 'none';
        errorEl.textContent = message;
        errorEl.style.display = 'block';
    }

    function fieldMeta(key) {
        const meta = {
            seo_title: { label: 'SEO Title', max: 60, targetId: 'seo_title' },
            seo_description: { label: 'SEO Description', max: 160, targetId: 'seo_description' },
            seo_h1: { label: 'H1 Заголовок', max: 70, targetId: 'seo_h1' },
            seo_intro_text: { label: 'Текст под H1', max: null, targetId: 'seo_intro_text' },
            excerpt: { label: 'Краткое описание', max: 160, targetId: 'excerpt' },
            short_description: { label: 'Краткое описание', max: 160, targetId: 'short_description' },
            description: { label: 'Описание категории', max: null, targetId: 'description' }
        };
        return meta[key] || { label: key, max: null, targetId: key };
    }

    function setFieldValue(fieldId, value) {
        const el = document.getElementById(fieldId);
        if (!el) return false;
        el.value = value;
        el.dispatchEvent(new Event('input', { bubbles: true }));
        el.dispatchEvent(new Event('change', { bubbles: true }));
        return true;
    }

    function renderSeo() {
        contentEl.innerHTML = '';
        let anyField = false;

        Object.keys(seoSuggestions).forEach(key => {
            const value = (seoSuggestions[key] || '').trim();
            const meta = fieldMeta(key);
            const target = document.getElementById(meta.targetId);

            const wrap = document.createElement('div');
            wrap.className = 'ds-field';

            const lenInfo = meta.max
                ? '<span class="ds-field-length' + (value.length > meta.max ? ' over' : '') + '">' + value.length + ' / ' + meta.max + '</span>'
                : '<span class="ds-field-length">' + value.length + ' симв.</span>';

            wrap.innerHTML =
                '<div class="ds-field-header"><strong>' + meta.label + '</strong>' + lenInfo + '</div>' +
                '<div class="ds-field-body"></div>' +
                '<div class="ds-field-actions">' +
                (target ? '<button type="button" class="ds-btn ds-btn-insert">Вставить в поле</button>' : '') +
                '<button type="button" class="ds-btn ds-btn-copy">Копировать</button>' +
                '</div>';

            wrap.querySelector('.ds-field-body').textContent = value;

            const insertBtn = wrap.querySelector('.ds-btn-insert');
            if (insertBtn) {
                insertBtn.addEventListener('click', function() {
                    if (setFieldValue(meta.targetId, value)) {
                        insertBtn.textContent = 'Вставлено ✓';
                        insertBtn.disabled = true;
                        setTimeout(function() {
                            insertBtn.textContent = 'Вставить в поле';
                            insertBtn.disabled = false;
                        }, 1600);
                    }
                });
            }

            wrap.querySelector('.ds-btn-copy').addEventListener('click', function() {
                navigator.clipboard.writeText(value).then(function() {
                    const btn = wrap.querySelector('.ds-btn-copy');
                    btn.textContent = 'Скопировано ✓';
                    setTimeout(function() { btn.textContent = 'Копировать'; }, 1600);
                });
            });

            contentEl.appendChild(wrap);
            if (target) anyField = true;
        });

        contentEl.appendChild(footerEl);
        footerEl.style.display = 'flex';
        footerEl.innerHTML =
            '<button type="button" class="ds-btn-lg ds-btn-secondary" id="ds-insert-all">Закрыть</button>' +
            (anyField ? '<button type="button" class="ds-btn-lg ds-btn-success" id="ds-insert-all-btn">Вставить всё</button>' : '');

        const insertAll = document.getElementById('ds-insert-all-btn');
        if (insertAll) {
            insertAll.addEventListener('click', function() {
                Object.keys(seoSuggestions).forEach(key => {
                    const meta = fieldMeta(key);
                    const value = (seoSuggestions[key] || '').trim();
                    if (value !== '' && document.getElementById(meta.targetId)) {
                        setFieldValue(meta.targetId, value);
                    }
                });
                closeModal();
            });
        }

        document.getElementById('ds-insert-all').addEventListener('click', closeModal);

        loadingEl.style.display = 'none';
        contentEl.style.display = 'block';
    }

    function renderFormat() {
        const imgCount = (html) => (html.match(/<img\b/gi) || []).length;
        const srcList = (html) => {
            const out = [];
            const re = /<img\b[^>]*>/gi;
            let m;
            while ((m = re.exec(html)) !== null) {
                const src = (m[0].match(/src\s*=\s*("([^"]*)"|'([^']*)')/i) || [])[2] || (m[0].match(/src\s*=\s*("([^"]*)"|'([^']*)')/i) || [])[3] || '';
                out.push(src);
            }
            return out;
        };

        const origImgs = imgCount(originalHtml);
        const newImgs = imgCount(formattedHtml);
        const origSrc = srcList(originalHtml);
        const newSrc = srcList(formattedHtml);
        const imagesOk = origImgs === newImgs && origSrc.join('\n') === newSrc.join('\n');

        contentEl.innerHTML =
            '<div class="ds-diff-header">Проверьте вариант справа. Картинки не должны измениться.</div>' +
            '<div class="ds-diff-columns">' +
            '<div class="ds-diff-col original"><div class="ds-diff-col-title">Оригинал (' + origImgs + ' изобр.)</div><div class="ds-diff-content original"></div></div>' +
            '<div class="ds-diff-col formatted"><div class="ds-diff-col-title">Вариант DeepSeek (' + newImgs + ' изобр.)</div><div class="ds-diff-content formatted"></div></div>' +
            '</div>' +
            '<div class="ds-diff-check ' + (imagesOk ? 'ok' : 'fail') + '">' +
            (imagesOk
                ? '✓ Сверка пройдена: все ' + origImgs + ' изображений на месте, src не изменились.'
                : '✗ Сверка НЕ пройдена: было ' + origImgs + ' изображений, стало ' + newImgs + ' или изменились src. Применение заблокировано.') +
            '</div>';

        contentEl.querySelector('.ds-diff-content.original').innerHTML = originalHtml;
        contentEl.querySelector('.ds-diff-content.formatted').innerHTML = formattedHtml;

        contentEl.appendChild(footerEl);
        footerEl.style.display = 'flex';
        footerEl.innerHTML =
            '<button type="button" class="ds-btn-lg ds-btn-secondary" id="ds-format-cancel">Отмена</button>' +
            '<button type="button" class="ds-btn-lg ds-btn-success" id="ds-format-apply"' + (imagesOk ? '' : ' disabled') + '>Применить</button>';

        document.getElementById('ds-format-cancel').addEventListener('click', closeModal);
        document.getElementById('ds-format-apply').addEventListener('click', function() {
            if (targetField) {
                targetField.value = formattedHtml;
                targetField.dispatchEvent(new Event('input', { bubbles: true }));
            }
            formatApplied = true;
            closeModal();
            if (typeof window.dsOnFormatApplied === 'function') {
                window.dsOnFormatApplied(formattedHtml);
            }
        });

        loadingEl.style.display = 'none';
        contentEl.style.display = 'block';
    }

    function collectContent() {
        const ids = ['content', 'description'];
        for (const id of ids) {
            const el = document.getElementById(id);
            if (el && el.value.trim() !== '') return { id: id, html: el.value };
        }
        return null;
    }

    function runFormat() {
        mode = 'format';
        titleEl.textContent = 'Форматирование DeepSeek';
        resetModal();
        openModal();

        const found = collectContent();
        if (!found) {
            showError('Поле с текстом статьи пусто. Сначала добавьте контент.');
            return;
        }

        const titleEl2 = document.getElementById('title') || document.getElementById('name');
        postForm(DS_ROUTES.format, {
            content: found.html,
            title: titleEl2 ? titleEl2.value : ''
        }).then(({ ok, json }) => {
            if (!json.success) {
                showError(json.message || 'Ошибка форматирования.');
                return;
            }
            originalHtml = found.html;
            formattedHtml = json.formatted;
            targetField = document.getElementById(found.id);
            renderFormat();
        }).catch(function() {
            showError('Не удалось отправить запрос к серверу.');
        });
    }

    function runSeo(type, context, contentHtml) {
        mode = 'seo';
        titleEl.textContent = 'Помощь DeepSeek — SEO-предложения';
        resetModal();
        openModal();

        const titleEl2 = document.getElementById('title') || document.getElementById('name');
        const payload = {
            type: type,
            title: titleEl2 ? titleEl2.value : '',
            context: context || '',
            content: contentHtml || ''
        };

        postForm(DS_ROUTES.suggest, payload).then(({ ok, json }) => {
            if (!json.success) {
                showError(json.message || 'Ошибка получения предложений.');
                return;
            }
            seoSuggestions = json.suggestions;
            renderSeo();
        }).catch(function() {
            showError('Не удалось отправить запрос к серверу.');
        });
    }

    document.getElementById('ds-modal-close').addEventListener('click', closeModal);
    overlay.addEventListener('click', function(e) {
        if (e.target === overlay) closeModal();
    });
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && overlay.style.display !== 'none') closeModal();
    });

    window.dsShowSeoHelp = runSeo;
    window.dsRunFormat = runFormat;
    window.dsFormatApplied = function() { return formatApplied; };
})();
</script>
