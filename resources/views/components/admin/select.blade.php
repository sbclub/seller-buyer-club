@props(['name', 'label', 'options' => [], 'selected' => '', 'required' => false, 'help' => null, 'placeholder' => 'Select an option'])

<div class="mb-3 form-group">
    <label for="{{ $name }}" class="form-label fw-medium text-dark">
        {{ $label }}
        @if($required) <span class="text-danger">*</span> @endif
    </label>
    <select class="form-select @error($name) is-invalid @enderror" 
            id="{{ $name }}" 
            name="{{ $name }}" 
            {{ $required ? 'required' : '' }}>
        @if($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach($options as $val => $text)
            <option value="{{ $val }}" @selected(old($name, $selected) == $val)>{{ $text }}</option>
        @endforeach
        {{ $slot }}
    </select>
    
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    
    @if($help && !$errors->has($name))
        <div class="form-text text-muted small mt-1">{{ $help }}</div>
    @endif
</div>
