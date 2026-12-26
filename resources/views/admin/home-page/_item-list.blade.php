{{-- A list staff can add to, remove from and reorder. Expects $field, $name and $items. --}}
@php
    $rows = collect(old($name, $items))->values()->map(fn ($item, $index) => [
        'key' => $index,
        'values' => array_map('strval', [...array_fill_keys(array_keys($field['fields']), ''), ...(array) $item]),
        'errors' => collect($field['fields'])->map(fn ($childField, $child) => $errors->first("{$name}.{$index}.{$child}"))->all(),
    ]);
@endphp
<div x-data="homePageItems({{ Js::from($rows) }}, {{ Js::from(array_keys($field['fields'])) }})">
    <template x-for="(row, index) in rows" :key="row.key">
        <div class="card border-0 shadow-sm mb-4 form-section-card">
            <div class="card-header bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-dark">{{ $field['label'] }} <span x-text="index + 1"></span></h5>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-light border" @click="move(index, -1)" :disabled="index === 0" aria-label="Move up"><i class="bi bi-arrow-up"></i></button>
                    <button type="button" class="btn btn-sm btn-light border" @click="move(index, 1)" :disabled="index === rows.length - 1" aria-label="Move down"><i class="bi bi-arrow-down"></i></button>
                    <button type="button" class="btn btn-sm btn-outline-danger" @click="rows.splice(index, 1)" :disabled="rows.length <= {{ $field['min'] }}" aria-label="Remove"><i class="bi bi-trash"></i></button>
                </div>
            </div>
            <div class="card-body p-4">
                @foreach($field['fields'] as $child => $childField)
                    @php($bindings = ':id="`'.$name.'_${index}_'.$child.'`" :name="`'.$name.'[${index}]['.$child.']`" x-model="row.values.'.$child.'" :class="{ \'is-invalid\': row.errors.'.$child.' }"')
                    <div class="mb-3 form-group">
                        <label class="form-label fw-medium text-dark" :for="`{{ $name }}_${index}_{{ $child }}`">{{ $childField['label'] }}@if($childField['required']) <span class="text-danger">*</span>@endif</label>
                        @if($childField['type'] === 'text')
                            <input type="text" class="form-control" {!! $bindings !!} maxlength="{{ $childField['max'] }}" @required($childField['required'])>
                        @else
                            <textarea class="form-control" rows="3" {!! $bindings !!} maxlength="{{ $childField['max'] }}" @required($childField['required'])></textarea>
                        @endif
                        <div class="invalid-feedback" x-text="row.errors.{{ $child }}"></div>
                    </div>
                @endforeach
            </div>
        </div>
    </template>
    <button type="button" class="btn btn-light border mb-4" @click="add()" :disabled="rows.length >= {{ $field['max'] }}"><i class="bi bi-plus-lg me-1"></i> Add {{ Str::lower($field['label']) }}</button>
    <span class="small text-muted ms-2">Up to {{ $field['max'] }}.</span>
</div>

@once
    @push('scripts')
        <script>
            document.addEventListener('alpine:init', () => {
                Alpine.data('homePageItems', (rows, fields) => ({
                    rows,
                    nextKey: rows.length,
                    add() {
                        const blank = () => Object.fromEntries(fields.map((field) => [field, '']));
                        this.rows.push({ key: this.nextKey++, values: blank(), errors: blank() });
                    },
                    move(index, step) {
                        this.rows.splice(index + step, 0, this.rows.splice(index, 1)[0]);
                    },
                }));
            });
        </script>
    @endpush
@endonce
