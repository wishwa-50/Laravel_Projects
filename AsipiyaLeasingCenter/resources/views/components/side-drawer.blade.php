@props(['id', 'title', 'width' => 'end'])

<div class="offcanvas offcanvas-{{ $width }} border-0 shadow-lg" tabindex="-1" id="{{ $id }}" aria-labelledby="{{ $id }}Label" style="width: 50vw; min-width: 300px;">
    <div class="offcanvas-header bg-light border-bottom py-3">
        <h5 class="offcanvas-title fw-bold text-dark" id="{{ $id }}Label">{{ $title }}</h5>
        <button type="button" class="btn-close text-reset shadow-none" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-0 custom-scrollbar">
        {{ $slot }}
    </div>
</div>

<style>
    /* Custom Scrollbar for the drawer */
    .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
    }

    .custom-scrollbar::-webkit-scrollbar-track {
        background: #f1f1f1;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #ccc;
        border-radius: 3px;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #aaa;
    }
</style>