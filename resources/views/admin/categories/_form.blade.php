<div class="row g-3">
    <div class="col-md-6">
        <x-admin.input name="name" label="Name" :value="$category->name" required="true" />
    </div>
    <div class="col-md-6">
        <x-admin.input name="slug" label="Slug" :value="$category->slug" help="Leave blank to auto-generate a unique SEO-friendly slug." />
    </div>
    <div class="col-md-6">
        <label class="form-label fw-medium text-dark">Parent Category</label>
        <select name="parent_id" class="form-select">
            <option value="">Top level</option>
            @foreach($parentOptions as $option)
                <option value="{{ $option['id'] }}" @selected(old('parent_id', $category->parent_id) === $option['id'])>
                    {{ str_repeat('— ', $option['depth']) }}{{ $option['name'] }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <x-admin.input name="sort_order" label="Sort Order" type="number" :value="$category->sort_order ?? 0" />
    </div>
    <div class="col-md-3">
        <x-admin.select name="is_active" label="Status" :options="['1' => 'Active', '0' => 'Inactive']" :selected="old('is_active', $category->exists ? (int) $category->is_active : 1)" />
    </div>
    <div class="col-12">
        <x-admin.textarea name="description" label="Description" :value="$category->description" rows="4" />
    </div>
    <div class="col-md-6">
        <x-admin.file-upload name="icon" label="Icon" accept=".svg,.png,.jpg,.jpeg,.webp" help="SVG, PNG, JPG or WEBP (max 2MB)" />
        @if($category->icon)
            <div class="mt-2 small text-muted">Current: <a href="{{ asset('storage/'.$category->icon) }}" target="_blank">View icon</a></div>
        @endif
    </div>
    <div class="col-md-6">
        <x-admin.file-upload name="banner_image" label="Banner Image" accept="image/*" help="Banner image (max 5MB)" />
        @if($category->banner_image)
            <div class="mt-2">
                <img src="{{ asset('storage/'.$category->banner_image) }}" alt="Banner" class="img-thumbnail" style="max-height: 80px;">
            </div>
        @endif
    </div>
</div>
