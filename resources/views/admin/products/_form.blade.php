@php
    $valueMap = collect(old('attribute_values', $product->relationLoaded('attributeValues')
        ? $product->attributeValues->mapWithKeys(function ($item) {
            $value = $item->value;
            $decoded = json_decode($value, true);
            return [$item->attribute_id => is_array($decoded) ? $decoded : $value];
        })->all()
        : []));
    $initialAttributes = $categoryAttributes->map(fn ($attribute) => [
        'id' => $attribute->id,
        'name' => $attribute->name,
        'input_type' => $attribute->input_type->value,
        'is_required' => $attribute->is_required,
        'options' => $attribute->options->map(fn ($option) => ['label' => $option->label, 'value' => $option->value])->values()->all(),
    ])->values()->all();
    $initialTiers = old('pricing_tiers', $product->pricingTiers->map->only(['min_quantity', 'max_quantity', 'price'])->values()->all());
    $initialVideos = old('videos', $product->videos->map(fn ($video) => ['id' => $video->id, 'title' => $video->title, 'video_url' => str_starts_with($video->video_url, 'http') ? $video->video_url : ''])->values()->all());
    if (empty($initialVideos)) {
        $initialVideos = [['title' => '', 'video_url' => '']];
    }
    $productTags = old('product_tags', $product->product_tags ?? []);
    if (is_array($productTags)) {
        $productTags = implode(', ', $productTags);
    }
@endphp

<div
    x-data="{
        parentCategoryId: @js($parentCategoryId),
        subcategoryId: @js($subcategoryId),
        subcategories: [],
        attributes: {{ Js::from($initialAttributes) }},
        tiers: {{ Js::from($initialTiers ?: [['min_quantity' => '', 'max_quantity' => '', 'price' => '']]) }},
        videos: {{ Js::from($initialVideos) }},
        attributeCategoryId() {
            return this.subcategoryId || this.parentCategoryId;
        },
        async loadSubcategories() {
            if (!this.parentCategoryId) {
                this.subcategories = [];
                this.subcategoryId = '';
                return;
            }

            const response = await fetch(`{{ url('/admin/categories') }}/${this.parentCategoryId}/subcategories`);
            this.subcategories = await response.json();

            if (this.subcategories.length === 0) {
                this.subcategoryId = '';
            }
        },
        async loadAttributes() {
            const categoryId = this.attributeCategoryId();
            if (!categoryId) {
                this.attributes = [];
                return;
            }

            const response = await fetch(`{{ url('/admin/categories') }}/${categoryId}/product-attributes`);
            this.attributes = await response.json();
        },
        async onCategoryChange() {
            await this.loadSubcategories();
            await this.loadAttributes();
        }
    }"
    x-init="if (parentCategoryId) { loadSubcategories().then(() => { if (!attributes.length) loadAttributes(); }); }"
>
    <x-admin.tab-navigation :tabs="[
        'basic' => 'Basic Info',
        'media' => 'Media',
        'attributes' => 'Attributes',
        'pricing' => 'Pricing',
        'inventory' => 'Inventory',
        'tags' => 'Categories & Tags',
        'variants' => 'Variants',
    ]">
        <div class="tab-pane fade show active" id="basic" role="tabpanel">
            <x-admin.form-card title="Product Information">
                <div class="row g-3">
                    <div class="col-md-6"><x-admin.input name="name" label="Product Name" :value="$product->name" required="true" /></div>
                    <div class="col-md-6"><x-admin.input name="sku" label="SKU ID" :value="$product->sku" required="true" /></div>
                    <div class="col-md-6">
                        <x-admin.select name="manufacturer_id" label="Manufacturer" required="true" :selected="$product->manufacturer_id">
                            @foreach($manufacturers as $manufacturer)
                                <option value="{{ $manufacturer->id }}" @selected(old('manufacturer_id', $product->manufacturer_id) === $manufacturer->id)>{{ $manufacturer->company_name }}</option>
                            @endforeach
                        </x-admin.select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium text-dark">Category <span class="text-danger">*</span></label>
                        <select name="parent_category_id" class="form-select" required x-model="parentCategoryId" @change="onCategoryChange()">
                            <option value="">Select category</option>
                            @foreach($parentCategories as $category)
                                <option value="{{ $category->id }}" @selected(old('parent_category_id', $parentCategoryId) === $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium text-dark">Subcategory <span class="text-danger">*</span></label>
                        <select name="subcategory_id" class="form-select" x-model="subcategoryId" @change="loadAttributes()" :required="subcategories.length > 0">
                            <option value="">Select subcategory</option>
                            <template x-for="subcategory in subcategories" :key="subcategory.id">
                                <option :value="subcategory.id" x-text="subcategory.name" :selected="subcategory.id === subcategoryId"></option>
                            </template>
                        </select>
                        <div class="form-text" x-show="parentCategoryId && subcategories.length === 0">No subcategories available for this category.</div>
                    </div>
                    <div class="col-md-6"><x-admin.input name="brand" label="Brand" :value="$product->brand" required="true" /></div>
                    <div class="col-md-4"><x-admin.input name="base_price" label="Base Price (₹)" type="number" step="0.01" :value="$product->base_price" required="true" /></div>
                    <div class="col-md-4"><x-admin.input name="moq" label="MOQ" type="number" :value="$product->moq ?? 1" required="true" /></div>
                    <div class="col-12"><x-admin.textarea name="short_description" label="Short Description" :value="$product->short_description" rows="2" required="true" /></div>
                    <div class="col-12"><x-admin.textarea name="description" label="Description" :value="$product->description" rows="6" required="true" /></div>
                </div>
            </x-admin.form-card>
        </div>

        <div class="tab-pane fade" id="media" role="tabpanel">
            <x-admin.form-card title="Primary & Gallery Images">
                <div class="row g-3">
                    <div class="col-md-6">
                        <x-admin.file-upload
                            name="primary_image"
                            label="Primary Image"
                            accept="image/*"
                            :required="!$product->exists"
                            :existing-images="$product->primary_image ? [storage_public_url($product->primary_image)] : []"
                        />
                    </div>
                    <div class="col-md-6">
                        <x-admin.file-upload
                            name="gallery_images"
                            label="Gallery Images"
                            accept="image/*"
                            :multiple="true"
                            :required="!$product->exists"
                            help="Upload multiple gallery images"
                        />
                    </div>
                </div>
                @if($product->images->isNotEmpty())
                    <hr>
                    <h6 class="fw-semibold">Existing Gallery</h6>
                    <div class="row g-2">
                        @foreach($product->images as $image)
                            <div class="col-md-3">
                                <div class="border rounded p-2">
                                    <img src="{{ asset('storage/'.($image->thumbnail_path ?: $image->image_path)) }}" class="img-fluid rounded mb-2" alt="Gallery">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remove_gallery_images[]" value="{{ $image->id }}" id="remove-{{ $image->id }}">
                                        <label class="form-check-label small" for="remove-{{ $image->id }}">Remove</label>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-admin.form-card>

            <x-admin.form-card title="Product Videos" description="At least one video URL or file is required.">
                <template x-for="(video, index) in videos" :key="index">
                    <div class="row g-2 mb-3 align-items-end">
                        <template x-if="video.id">
                            <input type="hidden" :name="`videos[${index}][id]`" :value="video.id">
                        </template>
                        <div class="col-md-4">
                            <label class="form-label">Title</label>
                            <input class="form-control" type="text" :name="`videos[${index}][title]`" x-model="video.title" placeholder="Video title">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Video URL <span class="text-danger" x-show="index === 0">*</span></label>
                            <input class="form-control" type="url" :name="`videos[${index}][video_url]`" x-model="video.video_url" placeholder="https://youtube.com/...">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Or Upload File</label>
                            <input class="form-control" type="file" :name="`videos[${index}][video_file]`" accept="video/*">
                        </div>
                        <div class="col-md-1">
                            <button type="button" class="btn btn-outline-danger" @click="videos.splice(index,1)" x-show="videos.length > 1"><i class="bi bi-trash"></i></button>
                        </div>
                    </div>
                </template>
                <button type="button" class="btn btn-sm btn-outline-primary" @click="videos.push({title:'', video_url:''})">Add Video</button>

                @if($product->videos->isNotEmpty())
                    <hr>
                    <h6 class="fw-semibold">Existing Videos</h6>
                    @foreach($product->videos as $video)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remove_videos[]" value="{{ $video->id }}" id="remove-video-{{ $video->id }}">
                            <label class="form-check-label" for="remove-video-{{ $video->id }}">{{ $video->title ?: 'Video' }} — {{ $video->video_url }}</label>
                        </div>
                    @endforeach
                @endif
            </x-admin.form-card>
        </div>

        <div class="tab-pane fade" id="attributes" role="tabpanel">
            <x-admin.form-card title="Dynamic Category Attributes" description="Additional attributes load automatically when you select a category.">
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <x-admin.input name="grade" label="Grade" :value="$product->grade" required="true" />
                    </div>
                    <div class="col-md-4">
                        <x-admin.input name="item_weight" label="Item Weight" type="number" step="0.01" :value="$product->item_weight" required="true" />
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-medium text-dark">Unit <span class="text-danger">*</span></label>
                        <select name="weight_unit" class="form-select" required>
                            <option value="">Select unit</option>
                            @foreach(['kg' => 'kg', 'lbs' => 'lbs', 'grams' => 'grams'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('weight_unit', $product->weight_unit) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <template x-if="!attributeCategoryId()">
                    <p class="text-muted mb-0">Select a category to load additional attributes.</p>
                </template>
                <template x-for="attribute in attributes" :key="attribute.id">
                    <div class="mb-3">
                        <label class="form-label fw-medium" x-text="attribute.name + (attribute.is_required ? ' *' : '')"></label>
                        <template x-if="['text','number','color'].includes(attribute.input_type)">
                            <input class="form-control" :type="attribute.input_type === 'number' ? 'number' : (attribute.input_type === 'color' ? 'color' : 'text')" :name="`attribute_values[${attribute.id}]`" :required="attribute.is_required">
                        </template>
                        <template x-if="attribute.input_type === 'textarea'">
                            <textarea class="form-control" rows="3" :name="`attribute_values[${attribute.id}]`" :required="attribute.is_required"></textarea>
                        </template>
                        <template x-if="['select','radio'].includes(attribute.input_type)">
                            <select class="form-select" :name="`attribute_values[${attribute.id}]`" :required="attribute.is_required">
                                <option value="">Select</option>
                                <template x-for="option in attribute.options" :key="option.value">
                                    <option :value="option.value" x-text="option.label"></option>
                                </template>
                            </select>
                        </template>
                        <template x-if="attribute.input_type === 'multi_select'">
                            <select class="form-select" multiple :name="`attribute_values[${attribute.id}][]`" :required="attribute.is_required">
                                <template x-for="option in attribute.options" :key="option.value">
                                    <option :value="option.value" x-text="option.label"></option>
                                </template>
                            </select>
                        </template>
                        <template x-if="attribute.input_type === 'checkbox'">
                            <div class="d-flex flex-wrap gap-3">
                                <template x-for="option in attribute.options" :key="option.value">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" :name="`attribute_values[${attribute.id}][]`" :value="option.value" :id="`attr-${attribute.id}-${option.value}`">
                                        <label class="form-check-label" :for="`attr-${attribute.id}-${option.value}`" x-text="option.label"></label>
                                    </div>
                                </template>
                            </div>
                        </template>
                    </div>
                </template>
            </x-admin.form-card>
        </div>

        <div class="tab-pane fade" id="pricing" role="tabpanel">
            <x-admin.form-card title="MOQ Vise Pricing">
                <div class="d-flex justify-content-between mb-3">
                    <p class="text-muted small mb-0">Example: 1–9 → ₹1000, 10–20 → ₹800, 21–50 → ₹700, 51+ → ₹600</p>
                    <button type="button" class="btn btn-sm btn-outline-primary" @click="tiers.push({min_quantity:'',max_quantity:'',price:''})">Add Tier</button>
                </div>
                <template x-for="(tier, index) in tiers" :key="index">
                    <div class="row g-2 mb-2 align-items-center">
                        <div class="col"><input class="form-control" type="number" min="1" :name="`pricing_tiers[${index}][min_quantity]`" x-model="tier.min_quantity" placeholder="Min qty" required></div>
                        <div class="col"><input class="form-control" type="number" min="1" :name="`pricing_tiers[${index}][max_quantity]`" x-model="tier.max_quantity" placeholder="Max qty (blank = unlimited)"></div>
                        <div class="col"><input class="form-control" type="number" min="0" step="0.01" :name="`pricing_tiers[${index}][price]`" x-model="tier.price" placeholder="Unit price ₹" required></div>
                        <div class="col-auto"><button type="button" class="btn btn-outline-danger" @click="tiers.splice(index,1)" x-show="tiers.length > 1"><i class="bi bi-trash"></i></button></div>
                    </div>
                </template>
            </x-admin.form-card>
        </div>

        <div class="tab-pane fade" id="inventory" role="tabpanel">
            <x-admin.form-card title="Inventory">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Stock Quantity <span class="text-danger">*</span></label>
                        <input class="form-control" type="number" min="0" name="inventory[stock_quantity]" value="{{ old('inventory.stock_quantity', $product->inventory?->stock_quantity ?? 0) }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Stock Status <span class="text-danger">*</span></label>
                        <select class="form-select" name="inventory[stock_status]" required>
                            @foreach(['in_stock' => 'In Stock', 'out_of_stock' => 'Out of Stock', 'pre_order' => 'Pre Order'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('inventory.stock_status', $product->inventory?->stock_status ?? 'in_stock') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Lead Time (days) <span class="text-danger">*</span></label>
                        <input class="form-control" type="number" min="0" name="inventory[lead_time_days]" value="{{ old('inventory.lead_time_days', $product->inventory?->lead_time_days) }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Manufacturing Time (days) <span class="text-danger">*</span></label>
                        <input class="form-control" type="number" min="0" name="inventory[manufacturing_time_days]" value="{{ old('inventory.manufacturing_time_days', $product->inventory?->manufacturing_time_days) }}" required>
                    </div>
                </div>
            </x-admin.form-card>
        </div>

        <div class="tab-pane fade" id="tags" role="tabpanel">
            <x-admin.form-card title="Categories and Tags">
                <div class="row g-3">
                    <div class="col-md-6"><x-admin.input name="target_audience" label="Target Audience" :value="$product->target_audience" required="true" /></div>
                    <div class="col-md-6"><x-admin.input name="skill_level" label="Skill Level" :value="$product->skill_level" required="true" /></div>
                    <div class="col-md-6"><x-admin.input name="sport_category" label="Sport/Category" :value="$product->sport_category" required="true" /></div>
                    <div class="col-md-6"><x-admin.input name="age_group" label="Age Group" :value="$product->age_group" required="true" /></div>
                    <div class="col-12">
                        <x-admin.input name="product_tags" label="Product Tags" :value="$productTags" required="true" help="Separate tags with commas." />
                    </div>
                </div>
            </x-admin.form-card>
        </div>

        <div class="tab-pane fade" id="variants" role="tabpanel">
            <x-admin.form-card title="Variants">
                <div class="row g-3">
                    <div class="col-md-4"><x-admin.input name="variant_color" label="Color" :value="$product->variant_color" required="true" /></div>
                    <div class="col-md-4"><x-admin.input name="variant_material" label="Material" :value="$product->variant_material" required="true" /></div>
                    <div class="col-md-4"><x-admin.input name="variant_size" label="Size" :value="$product->variant_size" required="true" /></div>
                </div>
            </x-admin.form-card>
        </div>
    </x-admin.tab-navigation>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const valueMap = @json($valueMap);
    document.querySelectorAll('[name^="attribute_values"]').forEach((field) => {
        const match = field.name.match(/attribute_values\[([^\]]+)\]/);
        if (!match) return;
        const attributeId = match[1].replace('[]', '');
        const saved = valueMap[attributeId];
        if (saved === undefined) return;
        if (field.type === 'checkbox') {
            const values = Array.isArray(saved) ? saved : [saved];
            field.checked = values.includes(field.value);
        } else if (field.multiple && Array.isArray(saved)) {
            [...field.options].forEach((option) => { option.selected = saved.includes(option.value); });
        } else {
            field.value = saved;
        }
    });
});
</script>
@endpush
