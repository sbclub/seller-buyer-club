@props(['name', 'label', 'type' => 'text', 'placeholder' => '', 'value' => '', 'required' => false, 'help' => null])
@php($errorKey = str_replace(['[]', '[', ']'], ['', '.', ''], $name))
@php($fieldId = $attributes->get('id', trim(str_replace(['[]', '[', ']'], ['', '_', ''], $name), '_')))

<div class="mb-3 form-group">
    <label for="{{ $fieldId }}" class="form-label fw-medium text-dark">
        {{ $label }}
        @if($required) <span class="text-danger">*</span> @endif
    </label>
    <input type="{{ $type }}"
           {{ $attributes->except('id')->class(['form-control', 'is-invalid' => $errors->has($errorKey)]) }}
           id="{{ $fieldId }}"
           name="{{ $name }}"
           placeholder="{{ $placeholder }}"
           value="{{ $type === 'password' ? '' : old($errorKey, $value) }}"
           @if($required) required @endif>

    @error($errorKey)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    @if($help && !$errors->has($errorKey))
        <div class="form-text text-muted small mt-1">{{ $help }}</div>
    @endif
</div>
