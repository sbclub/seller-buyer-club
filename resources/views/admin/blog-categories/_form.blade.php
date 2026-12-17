<div class="row g-3">
    <div class="col-md-6">
        <x-admin.input name="name" label="Name" :value="$category->name" required="true" maxlength="255" placeholder="e.g. Sourcing Guides" />
    </div>
    <div class="col-md-6">
        <x-admin.input name="slug" label="URL slug" :value="$category->slug" maxlength="255" help="Shown as /blog/category/your-slug. Leave blank to create it from the name." />
    </div>
    <div class="col-12">
        <x-admin.textarea name="description" label="Description" :value="$category->description" rows="3" maxlength="1000" help="Shown at the top of the category page on the website." />
    </div>
    <div class="col-md-6">
        <x-admin.input name="meta_title" label="SEO title" :value="$category->meta_title" maxlength="255" help="Optional. Defaults to the category name." />
    </div>
    <div class="col-md-6">
        <x-admin.input name="meta_description" label="SEO description" :value="$category->meta_description" maxlength="320" help="Optional. Defaults to the description." />
    </div>
    <div class="col-md-3">
        <x-admin.input name="sort_order" label="Sort order" type="number" min="0" :value="$category->sort_order ?? 0" help="Lower numbers appear first." />
    </div>
    <div class="col-md-3">
        <x-admin.select name="is_active" label="Visibility" :options="['1' => 'Visible on website', '0' => 'Hidden']" :selected="old('is_active', $category->exists ? (int) $category->is_active : 1)" />
    </div>
</div>
