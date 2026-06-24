<div class="sticky-action-bar border-top bg-white px-4 py-3 shadow-lg position-fixed bottom-0 start-0 end-0 z-3" style="left: var(--sbc-sidebar-width);">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <a href="{{ $cancelUrl ?? url()->previous() }}" class="btn btn-light border fw-medium px-4">Cancel</a>
        </div>
        <div class="d-flex gap-2">
            {{ $slot }}
        </div>
    </div>
</div>
<!-- Placeholder to prevent content from hiding behind sticky bar -->
<div style="height: 80px;"></div>
