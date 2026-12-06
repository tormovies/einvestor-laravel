@extends('layouts.app')

@php
    $seoTitle = $page->seo_title ?? $page->title . ' - EInvestor';
    $seoDescription = $page->seo_description ?? $page->excerpt ?? Str::limit(strip_tags($page->content), 160);
    $seoImage = $page->featuredImage ? $page->featuredImage->image_url : asset('images/og-default.jpg');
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
