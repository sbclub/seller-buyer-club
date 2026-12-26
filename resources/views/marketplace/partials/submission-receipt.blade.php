{{-- Confirmation after a public form. The reference is the same one staff see in their queue. --}}
@if($submission = session('submission'))
    <div class="alert alert-success sbc-receipt" role="status" tabindex="-1" data-receipt>
        <h2 class="h5 mb-1">We received your {{ $submission['kind'] }}.</h2>
        <p class="mb-1">Your reference: <strong class="user-select-all">{{ $submission['reference'] }}</strong></p>
        @if($submission['emailed_to'] ?? null)
            <p class="mb-0 small">A confirmation was emailed to {{ $submission['emailed_to'] }}.</p>
        @else
            <p class="mb-0 small">Please write this reference down. You will need it when you contact us.</p>
        @endif
        @if($submission['note'] ?? null)<p class="mb-0 mt-1 small">{{ $submission['note'] }}</p>@endif
    </div>
@endif
