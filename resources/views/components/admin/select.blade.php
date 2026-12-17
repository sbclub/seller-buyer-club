@props(['name', 'label', 'options' => [], 'selected' => '', 'required' => false, 'help' => null, 'placeholder' => 'Select an option'])
@php($errorKey = str_replace(['[]', '[', ']'], ['', '.', ''], $name))
@php($fieldId = $attributes->get('id', trim(str_replace(['[]', '[', ']'], ['', '_', ''], $name), '_')))

<div class="mb-3 form-group">
    <label for="{{ $fieldId }}" class="form-label fw-medium text-dark">
        {{ $label }}
        @if($required) <span class="text-danger">*</span> @endif
    </label>
    <select {{ $attributes->except('id')->class(['form-select', 'is-invalid' => $errors->has($errorKey)]) }}
            id="{{ $fieldId }}"
            name="{{ $name }}"
            @if($required) required @endif>
        @if($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach($options as $val => $text)
            <option value="{{ $val }}" @selected(old($errorKey, $selected) == $val)>{{ $text }}</option>
        @endforeach
        {{ $slot }}
    </select>
    
    @error($errorKey)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    @if($help && !$errors->has($errorKey))
        <div class="form-text text-muted small mt-1">{{ $help }}</div>
    @endif
</div>
