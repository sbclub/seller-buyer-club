@props([
    'path' => null,
    'url' => null,
    'alt' => '',
    'class' => '',
    'fallback' => null,
])

@php
    $src = $url ?? storage_public_url($path);
@endphp

@if($src)
    <img src="{{ $src }}" alt="{{ $alt }}" {{ $attributes->merge(['class' => $class]) }} loading="lazy">
@elseif($fallback)
    {{ $fallback }}
@endif
