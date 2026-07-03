@props(['paginator'])

@if ($paginator->total() > 0)
    <div {{ $attributes->merge(['class' => 'sbc-pagination-wrapper']) }}>
        {{ $paginator->withQueryString()->links() }}
    </div>
@endif
