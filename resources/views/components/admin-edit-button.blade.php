@props(['url'])

@if(auth()->check() && auth()->user()->isAdmin())
<a href="{{ $url }}" class="admin-edit-fab" title="Редактировать" aria-label="Редактировать" target="_blank" rel="noopener">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"/>
    </svg>
</a>
<style>
    .admin-edit-fab {
        position: fixed;
        bottom: 24px;
        right: 24px;
        z-index: 900;
        width: 52px;
        height: 52px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #2563eb;
        color: #fff;
        border-radius: 50%;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
        transition: transform 0.2s ease, background 0.2s ease;
    }

    .admin-edit-fab:hover {
        background: #1d4ed8;
        transform: scale(1.08);
    }

    .admin-edit-fab svg {
        width: 24px;
        height: 24px;
    }

    @media (max-width: 768px) {
        .admin-edit-fab {
            bottom: 16px;
            right: 16px;
            width: 46px;
            height: 46px;
        }

        .admin-edit-fab svg {
            width: 20px;
            height: 20px;
        }
    }
</style>
@endif
