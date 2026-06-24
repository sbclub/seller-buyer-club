@props(['name', 'label', 'placeholder' => '', 'value' => '', 'required' => false, 'help' => null, 'rows' => 4])

<div class="mb-3 form-group">
    <label for="{{ $name }}" class="form-label fw-medium text-dark">
        {{ $label }}
        @if($required) <span class="text-danger">*</span> @endif
    </label>
    <textarea class="form-control @error($name) is-invalid @enderror" 
              id="{{ $name }}" 
              name="{{ $name }}" 
              rows="{{ $rows }}" 
              placeholder="{{ $placeholder }}" 
              {{ $required ? 'required' : '' }}>{{ old($name, $value) }}</textarea>
    
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    
    @if($help && !$errors->has($name))
        <div class="form-text text-muted small mt-1">{{ $help }}</div>
    @endif
</div>
