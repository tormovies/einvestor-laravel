@extends('layouts.app')

@php
    $seoTitle = $page->seo_title ?? $page->title . ' - EInvestor';
    $seoDescription = $page->seo_description ?? $page->excerpt ?? Str::limit(strip_tags($page->content), 160);
    $fiUrl = $page->featuredImage?->image_url;
    $seoImage = ($fiUrl && str_contains($fiUrl, '/storage/') && !str_contains($fiUrl, 'wp-content') && !str_contains($fiUrl, 'C:')) ? $fiUrl : asset('images/og-default.jpg');
    $seoH1 = $page->seo_h1 ?? $page->title;
@endphp

@section('seo')
    <x-seo-meta 
        :title="$seoTitle"
        :description="$seoDescription"
        :image="$seoImage"
        :url="route('pages.show', $page->slug)"
        type="website" />
@endsection

@section('title', $seoTitle)

@section('content')
<div class="content">
    <article>
        <h1>{{ $seoH1 }}</h1>
        
        @if($page->seo_intro_text)
        <div style="margin-top: 1rem; margin-bottom: 2rem; padding: 1rem; background: #f9fafb; border-radius: 8px; border-left: 3px solid #2563eb; font-size: 1.1rem; line-height: 1.6; color: #4b5563;">
            {{ $page->seo_intro_text }}
        </div>
        @endif
        
        <div class="post-content" style="line-height: 1.8; margin-top: 2rem;">
            {!! $page->content !!}
        </div>
    </article>
</div>
@endsection

@push('styles')
<style>
    .post-content img {
        max-width: 100%;
        height: auto;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        cursor: pointer;
        display: block;
    }

    .post-content pre {
        position: relative;
        background: #23241f;
        color: #f8f8f2;
        padding: 1.25rem;
        border-radius: 8px;
        overflow-x: auto;
        margin: 1.5rem 0;
        font-family: Consolas, Monaco, 'Courier New', monospace;
        font-size: 0.875rem;
        line-height: 1.6;
        tab-size: 4;
        white-space: pre;
    }

    .post-content pre code {
        background: transparent;
        color: inherit;
        padding: 0;
        font-size: inherit;
        display: block;
        border-radius: 0;
    }

    .post-content pre .code-copy-btn {
        position: absolute;
        top: 0.5rem;
        right: 0.5rem;
        background: rgba(255, 255, 255, 0.12);
        color: #e5e7eb;
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 6px;
        padding: 0.25rem 0.625rem;
        font-size: 0.75rem;
        cursor: pointer;
        opacity: 0;
        transition: opacity 0.2s, background 0.2s;
        font-family: inherit;
    }

    .post-content pre:hover .code-copy-btn {
        opacity: 1;
    }

    .post-content pre .code-copy-btn:hover {
        background: rgba(255, 255, 255, 0.25);
    }

    .post-content pre .code-copy-btn.copied {
        color: #86efac;
    }

    .post-content :not(pre) > code {
        background: #f3f4f6;
        color: #b91c1c;
        padding: 0.125rem 0.375rem;
        border-radius: 4px;
        font-size: 85%;
        font-family: Consolas, Monaco, 'Courier New', monospace;
        border: 1px solid #e5e7eb;
    }

    .post-content table {
        width: 100%;
        border-collapse: collapse;
        margin: 1.5rem 0;
        font-size: 0.9375rem;
        display: block;
        overflow-x: auto;
    }

    .post-content th,
    .post-content td {
        border: 1px solid #d1d5db;
        padding: 0.625rem 0.875rem;
        text-align: left;
        vertical-align: top;
    }

    .post-content thead th {
        background: #f3f4f6;
        font-weight: 600;
        color: #1f2937;
    }

    .post-content tbody tr:nth-child(even) {
        background: #f9fafb;
    }

    .post-content table code {
        background: #f3f4f6;
        color: #b91c1c;
        padding: 0.125rem 0.375rem;
        border-radius: 4px;
        font-size: 85%;
        font-family: Consolas, Monaco, 'Courier New', monospace;
    }

    .lightbox-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.95);
        z-index: 10000;
        cursor: pointer;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .lightbox-overlay.active {
        display: flex;
    }

    .lightbox-content {
        position: relative;
        max-width: 90%;
        max-height: 90%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .lightbox-content img {
        max-width: 100%;
        max-height: 90vh;
        width: auto;
        height: auto;
        border-radius: 8px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
        cursor: default;
    }

    .lightbox-close {
        position: absolute;
        top: 20px;
        right: 20px;
        background: rgba(255, 255, 255, 0.9);
        border: none;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        font-size: 24px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 10001;
    }

    .lightbox-close:hover {
        background: rgba(255, 255, 255, 1);
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const postContent = document.querySelector('.post-content');
        if (!postContent) return;

        postContent.querySelectorAll('a[href]').forEach(function(link) {
            const img = link.querySelector('img');
            if (img && /\.(png|jpe?g|gif|webp|bmp|svg)(\?|#|$)/i.test(link.getAttribute('href'))) {
                link.setAttribute('target', '_blank');
                link.setAttribute('rel', 'noopener');
            }
        });

        // Ссылки на файлы индикаторов/архивов: открываем в новом окне
        postContent.querySelectorAll('a[href]').forEach(function(link) {
            if (/\.(mq4|mq5|ex4|ex5|mqh|zip|rar)(\?|#|$)/i.test(link.getAttribute('href'))) {
                link.setAttribute('target', '_blank');
                link.setAttribute('rel', 'noopener');
            }
        });

        // Копирование блоков кода
        postContent.querySelectorAll('pre').forEach(function(pre) {
            if (pre.querySelector('.code-copy-btn')) return;
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'code-copy-btn';
            btn.textContent = 'Копировать';
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                const copy = btn.textContent;
                function done(ok) {
                    btn.textContent = ok ? 'Скопировано' : 'Ошибка';
                    btn.classList.add('copied');
                    setTimeout(function() {
                        btn.textContent = copy;
                        btn.classList.remove('copied');
                    }, 1500);
                }
                const codeText = pre.querySelector('code') ? pre.querySelector('code').textContent : pre.textContent;
                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(codeText).then(function() { done(true); }, function() { done(false); });
                } else {
                    const ta = document.createElement('textarea');
                    ta.value = codeText;
                    ta.style.position = 'fixed';
                    ta.style.opacity = '0';
                    document.body.appendChild(ta);
                    ta.select();
                    try {
                        document.execCommand('copy');
                        done(true);
                    } catch (err) {
                        done(false);
                    }
                    ta.remove();
                }
            });
            pre.appendChild(btn);
        });

        const overlay = document.createElement('div');
        overlay.className = 'lightbox-overlay';
        overlay.innerHTML = `
            <button class="lightbox-close">&times;</button>
            <div class="lightbox-content"></div>
        `;
        document.body.appendChild(overlay);
        const lightboxContent = overlay.querySelector('.lightbox-content');

        function openLightbox(img) {
            const link = img.closest('a[href]');
            const linkedHref = link ? link.getAttribute('href') : null;
            const fullSrc = (linkedHref && /\.(png|jpe?g|gif|webp|bmp|svg)(\?|#|$)/i.test(linkedHref))
                ? linkedHref
                : img.src;
            lightboxContent.innerHTML = `<img src="${fullSrc}" alt="${img.alt || ''}">`;
            overlay.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox() {
            overlay.classList.remove('active');
            document.body.style.overflow = '';
        }

        postContent.addEventListener('click', function(e) {
            if (e.target.tagName === 'IMG') {
                e.preventDefault();
                e.stopPropagation();
                openLightbox(e.target);
            }
        });

        overlay.addEventListener('click', function(e) {
            if (e.target === overlay || e.target.classList.contains('lightbox-close')) {
                closeLightbox();
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && overlay.classList.contains('active')) {
                closeLightbox();
            }
        });
    });
</script>
@endpush
