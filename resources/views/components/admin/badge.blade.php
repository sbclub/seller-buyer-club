@props(['status'])

@php
    $type = match(strtolower($status)) {
        'approved', 'active', 'delivered', 'published' => 'approved',
        'pending', 'pending approval', 'in review', 'quality check' => 'pending',
        'rejected', 'suspended', 'cancelled', 'failed' => 'rejected',
        'draft', 'archived', 'inactive', 'out of stock' => 'draft',
        default => 'draft',
    };
@endphp

<span class="badge badge-{{ $type }}">{{ $slot->isEmpty() ? ucfirst($status) : $slot }}</span>
