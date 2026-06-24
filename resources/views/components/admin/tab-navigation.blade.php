@props(['tabs'])

<div class="tab-navigation-wrapper mb-4">
    <ul class="nav nav-tabs modern-tabs border-bottom-0" id="formTabs" role="tablist">
        @foreach($tabs as $id => $label)
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $loop->first ? 'active' : '' }} fw-medium px-4 py-3" 
                        id="{{ $id }}-tab" 
                        data-bs-toggle="tab" 
                        data-bs-target="#{{ $id }}" 
                        type="button" 
                        role="tab" 
                        aria-controls="{{ $id }}" 
                        aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                    {{ $label }}
                </button>
            </li>
        @endforeach
    </ul>
</div>

<div class="tab-content" id="formTabsContent">
    {{ $slot }}
</div>
