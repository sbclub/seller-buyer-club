@php
    $initialOptions = old('options', $categoryAttribute->relationLoaded('options')
        ? $categoryAttribute->options->map->only(['label', 'value'])->values()->all()
        : []);
    if (empty($initialOptions)) {
        $initialOptions = [['label' => '', 'value' => '']];
    }
    $selectedInputType = old('input_type', $categoryAttribute->input_type?->value ?? 'text');
@endphp

<div
    x-data="{
        inputType: @js($selectedInputType),
        options: {{ Js::from($initialOptions) }},
        typesRequiringOptions: @js(array_map(fn ($case) => $case->value, array_filter(\App\Enums\AttributeInputType::cases(), fn ($case) => $case->requiresOptions()))),
        needsOptions() { return this.typesRequiringOptions.includes(this.inputType); }
    }"
>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label fw-medium text-dark">Category <span class="text-danger">*</span></label>
            <select name="category_id" class="form-select" required>
                <option value="">Select category</option>
                @foreach($categoryOptions as $option)
                    <option value="{{ $option['id'] }}" @selected(old('category_id', $categoryAttribute->category_id) === $option['id'])>
                        {{ str_repeat('— ', $option['depth']) }}{{ $option['name'] }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <x-admin.input name="name" label="Name" :value="$categoryAttribute->name" required="true" />
        </div>
        <div class="col-md-6">
            <x-admin.input name="slug" label="Slug" :value="$categoryAttribute->slug" help="Leave blank to auto-generate a unique slug for this category." />
        </div>
        <div class="col-md-3">
            <label class="form-label fw-medium text-dark">Input Type <span class="text-danger">*</span></label>
            <select name="input_type" class="form-select" x-model="inputType" required>
                @foreach($inputTypes as $type)
                    <option value="{{ $type->value }}">{{ $type->label() }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <x-admin.input name="sort_order" label="Sort Order" type="number" :value="$categoryAttribute->sort_order ?? 0" />
        </div>
        <div class="col-md-3">
            <x-admin.input name="unit" label="Unit (optional)" :value="$categoryAttribute->unit" placeholder="kg, cm, pcs" maxlength="20" help="Shown after the value." />
        </div>
        <div class="col-md-3">
            <x-admin.select name="is_active" label="Status" :options="['1' => 'Active', '0' => 'Inactive']" :selected="old('is_active', $categoryAttribute->exists ? (int) $categoryAttribute->is_active : 1)" />
        </div>
    </div>

    <div class="d-flex flex-wrap gap-4 my-4">
        @foreach(['is_required' => 'Required before publishing', 'is_filterable' => 'Filterable', 'is_variant' => 'Variant Attribute', 'applies_to_children' => 'Also used by subcategories'] as $name => $label)
            <div class="form-check">
                <input type="hidden" name="{{ $name }}" value="0">
                <input class="form-check-input" type="checkbox" name="{{ $name }}" value="1" id="{{ $name }}" @checked(old($name, $categoryAttribute->{$name} ?? $name === 'applies_to_children'))>
                <label class="form-check-label" for="{{ $name }}">{{ $label }}</label>
            </div>
        @endforeach
    </div>

    <div x-show="needsOptions()" x-cloak>
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h6 class="mb-0">Attribute Values</h6>
            <button type="button" class="btn btn-sm btn-outline-primary" @click="options.push({label:'', value:''})">
                <i class="bi bi-plus-lg me-1"></i> Add Value
            </button>
        </div>
        <p class="text-muted small">Define selectable values (e.g. Color: Red, Blue, Green or Size: S, M, L, XL).</p>

        <template x-for="(option, index) in options" :key="index">
            <div class="row g-2 mb-2 align-items-center">
                <div class="col-md-5">
                    <input class="form-control" type="text" :name="`options[${index}][label]`" x-model="option.label" placeholder="Label (e.g. Red)" :required="needsOptions()" :disabled="!needsOptions()">
                </div>
                <div class="col-md-5">
                    <input class="form-control" type="text" :name="`options[${index}][value]`" x-model="option.value" placeholder="Value (e.g. red)" :required="needsOptions()" :disabled="!needsOptions()">
                </div>
                <div class="col-md-2 text-end">
                    <button type="button" class="btn btn-outline-danger" @click="options.splice(index, 1)" x-show="options.length > 1">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        </template>
    </div>
</div>
