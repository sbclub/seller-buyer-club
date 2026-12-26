@extends('admin.layouts.app')

@section('title', 'Import: '.$batch->file_name)

@php
    $isPreview = $batch->status === \App\Models\ManufacturerImportBatch::PREVIEW;
    $counts = collect($rows)->countBy('status');
    $headings = $batch->mapping['headings'] ?? [];
    $columns = $batch->mapping['columns'] ?? [];
    $blocked = $batch->mapping['blocked'] ?? [];
    $needsConfirmation = collect($rows)->where('status', 'ready')->contains('needs_confirmation', true);
@endphp

@section('content')
    <x-admin.page-header :title="$batch->file_name" :description="$batch->statusLabel().' · sheet: '.($batch->sheet_name ?: 'CSV')">
        <x-slot:actions>
            <a class="btn btn-light border" href="{{ route('admin.manufacturer-imports.index') }}">All imports</a>
        </x-slot:actions>
    </x-admin.page-header>

    @if($isPreview)
        <x-admin.form-card title="Column mapping" description="Check which column fills which field. Unused columns are not saved.">
            <form method="POST" action="{{ route('admin.manufacturer-imports.update', $batch) }}">
                @csrf @method('PUT')
                <div class="row g-3">
                    @foreach($headings as $index => $heading)
                        <div class="col-sm-6 col-lg-4 col-xl-3">
                            <label class="form-label small text-break" for="column-{{ $index }}">{{ $heading ?: 'Column '.($index + 1) }}</label>
                            @if(in_array($index, $blocked))
                                <input class="form-control form-control-sm" id="column-{{ $index }}" value="Not imported (sensitive)" disabled>
                            @else
                                <select class="form-select form-select-sm" id="column-{{ $index }}" name="columns[{{ $index }}]">
                                    <option value="">Do not import</option>
                                    @foreach($fields as $field => $definition)
                                        <option value="{{ $field }}" @selected(($columns[$index] ?? null) === $field)>{{ $definition[0] }}</option>
                                    @endforeach
                                </select>
                            @endif
                        </div>
                    @endforeach
                </div>
                <button class="btn btn-outline-primary btn-sm mt-3">Update preview</button>
            </form>
        </x-admin.form-card>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 d-flex flex-wrap gap-2 align-items-center justify-content-start">
                <h2 class="h6 mb-0 me-2">Rows</h2>
                <span class="badge text-bg-success">{{ $counts['ready'] ?? 0 }} ready</span>
                <span class="badge text-bg-secondary">{{ $counts['duplicate'] ?? 0 }} already known</span>
                <span class="badge text-bg-danger">{{ $counts['error'] ?? 0 }} with errors</span>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light"><tr><th>Row</th><th>Result</th><th>Values that will be saved</th></tr></thead>
                    <tbody>
                        @foreach($rows as $row)
                            <tr>
                                <td>{{ $row['row'] }}</td>
                                <td style="min-width:220px">
                                    <span @class(['badge', 'text-bg-success' => $row['status'] === 'ready', 'text-bg-secondary' => $row['status'] === 'duplicate', 'text-bg-danger' => $row['status'] === 'error'])>{{ ['ready' => 'Ready', 'duplicate' => 'Skip', 'error' => 'Skip'][$row['status']] }}</span>
                                    @if($row['duplicate_of'])
                                        <div class="small mt-1">
                                            @if($row['duplicate_of']['id'])<a href="{{ route('admin.manufacturers.show', $row['duplicate_of']['id']) }}">{{ $row['duplicate_of']['label'] }}</a>@else{{ $row['duplicate_of']['label'] }}@endif
                                        </div>
                                    @endif
                                    @foreach($row['errors'] as $error)<div class="small text-danger mt-1">{{ $error }}</div>@endforeach
                                    @foreach($row['notes'] as $note)<div class="small text-muted mt-1">{{ $note }}</div>@endforeach
                                </td>
                                <td class="small">
                                    @foreach($row['values'] as $field => $value)
                                        <div class="text-break"><span class="text-muted">{{ $fields[$field][0] ?? $field }}:</span> {{ $value }}</div>
                                    @endforeach
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.manufacturer-imports.import', $batch) }}" class="card border-0 shadow-sm">
            @csrf
            <div class="card-body">
                @if($needsConfirmation)
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" value="1" id="solo" name="solo_is_sole_proprietorship">
                        <label class="form-check-label" for="solo">“Solo Pro.” in this sheet means Sole Proprietorship. Leave this off if you are not sure; the text is then kept in the intake notes.</label>
                    </div>
                @endif
                <button class="btn btn-primary" @disabled(($counts['ready'] ?? 0) === 0)>Create {{ $counts['ready'] ?? 0 }} private {{ str('draft')->plural($counts['ready'] ?? 0) }}</button>
                <p class="small text-muted mt-2 mb-0">Duplicates are checked again when you press the button.</p>
            </div>
        </form>
    @else
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3"><h2 class="h6 mb-0">{{ $batch->created_count }} created, {{ $batch->skipped_count }} skipped</h2></div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light"><tr><th>Row</th><th>Company</th><th>Result</th><th>Supplier ID</th><th>Reason</th></tr></thead>
                    <tbody>
                        @foreach($batch->results ?? [] as $result)
                            <tr>
                                <td>{{ $result['row'] }}</td>
                                <td>{{ $result['company'] }}</td>
                                <td>{{ ucfirst($result['outcome']) }}</td>
                                <td class="small text-break">
                                    @if($result['id'] && $result['outcome'] !== 'removed')<a href="{{ route('admin.manufacturers.show', $result['id']) }}">{{ $result['id'] }}</a>@else{{ $result['id'] ?? '—' }}@endif
                                </td>
                                <td class="small">{{ $result['reason'] ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @if($batch->status === \App\Models\ManufacturerImportBatch::IMPORTED)
            @can('manufacturer.delete')
                <form method="POST" action="{{ route('admin.manufacturer-imports.rollback', $batch) }}" onsubmit="return confirm('Remove the untouched drafts created by this import?')">
                    @csrf
                    <button class="btn btn-outline-danger">Roll back this import</button>
                    <span class="small text-muted ms-2">Removes only drafts from this file that nobody has edited, invited or linked to products.</span>
                </form>
            @endcan
        @endif
    @endif
@endsection
