@props(['title' => 'Tell us what you need', 'text' => 'Send one request. The SBC team matches it with verified manufacturers and replies with prices.', 'context' => []])
{{-- Shown where a list has nothing to offer yet. --}}
<div {{ $attributes->merge(['class' => 'sbc-sourcing']) }}>
    <div>
        <h3 class="h5 fw-bold mb-1">{{ $title }}</h3>
        <p class="mb-0">{{ $text }}</p>
    </div>
    <a href="{{ route('quote.create', array_filter($context)) }}" class="btn btn-sbc-accent flex-shrink-0">Request a Quote</a>
</div>
