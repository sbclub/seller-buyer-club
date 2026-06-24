@props(['name', 'label', 'type' => 'text', 'placeholder' => '', 'value' => '', 'required' => false, 'help' => null])

<div class="mb-3 form-group">
    <label for="{{ $name }}" class="form-label fw-medium text-dark">
        {{ $label }}
        @if($required) <span class="text-danger">*</span> @endif
    </label>
    <input type="{{ $type }}" 
           class="form-control @error($name) is-invalid @enderror" 
           id="{{ $name }}" 
           name="{{ $name }}" 
           placeholder="{{ $placeholder }}" 
           value="{{ old($name, $value) }}" 
           {{ $required ? 'required' : '' }}>
    
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    
    @if($help && !$errors->has($name))
        <div class="form-text text-muted small mt-1">{{ $help }}</div>
    @endif
</div>
