{{-- Owner, internal notes and archive for one customer case. Expects $case and $type (see CaseWorkflowController::TYPES). --}}
<div class="card border-0 shadow-sm mt-4">
    <div class="card-header bg-white fw-semibold">Owner and notes</div>
    <div class="card-body">
        @can('update', $case)
            <form method="POST" action="{{ route('admin.cases.update', [$type, $case->id]) }}">
                @csrf @method('PATCH')
                <div class="mb-3">
                    <label class="form-label" for="assigned_to">Assigned to</label>
                    <select class="form-select" id="assigned_to" name="assigned_to">
                        <option value="">Nobody yet</option>
                        @foreach(\App\Http\Controllers\Admin\CaseWorkflowController::staffFor($type) as $member)
                            <option value="{{ $member->id }}" @selected((int) old('assigned_to', $case->assigned_to) === $member->id)>{{ $member->name }}{{ $member->id === auth()->id() ? ' (me)' : '' }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="staff_notes">Internal notes</label>
                    <textarea class="form-control" id="staff_notes" name="staff_notes" rows="4" maxlength="5000">{{ old('staff_notes', $case->staff_notes) }}</textarea>
                    <div class="form-text">Only staff can read these.</div>
                </div>
                <button class="btn btn-primary w-100">Save owner and notes</button>
            </form>
        @else
            <p class="mb-1">Assigned to: <strong>{{ $case->assignee?->name ?? 'Nobody yet' }}</strong></p>
            <p class="mb-0 text-muted" style="white-space:pre-line">{{ $case->staff_notes }}</p>
        @endcan
        <hr>
        <p class="small text-muted mb-1">Confirmation email: {{ $case->confirmation_sent_at ? 'sent '.$case->confirmation_sent_at->timezone(config('app.display_timezone'))->format('d M Y, H:i') : 'not sent' }}</p>
        @if($case->closed_at)<p class="small text-muted mb-1">Closed {{ $case->closed_at->timezone(config('app.display_timezone'))->format('d M Y, H:i') }}</p>@endif
        @can('update', $case)
            <form method="POST" action="{{ route('admin.cases.archive', [$type, $case->id]) }}" onsubmit="return confirm('Archive this entry? Use this for test or duplicate entries; it leaves the queue and the counts.')">
                @csrf @method('DELETE')
                <button class="btn btn-link btn-sm text-danger p-0">Archive test or duplicate entry</button>
            </form>
        @endcan
    </div>
</div>
