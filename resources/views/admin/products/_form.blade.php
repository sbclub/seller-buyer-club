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
@endphp

<div
    x-data="{
        categoryId: @js(old('category_id', $product->category_id)),
        attributes: {{ Js::from($initialAttributes) }},
        tiers: {{ Js::from($initialTiers ?: [['min_quantity' => '', 'max_quantity' => '', 'price' => '']]) }},
        videos: {{ Js::from($initialVideos) }},
        async loadAttributes() {
            if (!this.categoryId) { this.attributes = []; return; }
            const response = await fetch(`{{ url('/admin/categories') }}/${this.categoryId}/product-attributes`);
            this.attributes = await response.json();
        }
    }"
    x-init="if (!attributes.length && categoryId) { loadAttributes(); }"
>
    <x-admin.tab-navigation :tabs="[
        'basic' => 'Basic Info',
        'media' => 'Media',
        'attributes' => 'Attributes',
        'pricing' => 'Pricing',
        'inventory' => 'Inventory',
        'status' => 'Status',
    ]">
        <div class="tab-pane fade show active" id="basic" role="tabpanel">
            <x-admin.form-card title="Product Information">
                <div class="row g-3">
                    <div class="col-md-6"><x-admin.input name="name" label="Product Name" :value="$product->name" required="true" /></div>
                    <div class="col-md-3"><x-admin.input name="sku" label="SKU" :value="$product->sku" required="true" /></div>
                    <div class="col-md-3"><x-admin.input name="slug" label="Slug" :value="$product->slug" help="Auto-generated if blank." /></div>
                    <div class="col-md-6">
                        <x-admin.select name="manufacturer_id" label="Manufacturer" required="true" :selected="$product->manufacturer_id">
                            @foreach($manufacturers as $manufacturer)
                                <option value="{{ $manufacturer->id }}" @selected(old('manufacturer_id', $product->manufacturer_id) === $manufacturer->id)>{{ $manufacturer->company_name }}</option>
                            @endforeach
                        </x-admin.select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium text-dark">Category <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select" required x-model="categoryId" @change="loadAttributes()">
                            <option value="">Select category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) === $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4"><x-admin.input name="brand" label="Brand" :value="$product->brand" /></div>
                    <div class="col-md-4"><x-admin.input name="base_price" label="Base Price (₹)" type="number" step="0.01" :value="$product->base_price" required="true" /></div>
                    <div class="col-md-4"><x-admin.input name="moq" label="MOQ" type="number" :value="$product->moq ?? 1" required="true" /></div>
                    <div class="col-12"><x-admin.textarea name="short_description" label="Short Description" :value="$product->short_description" rows="2" /></div>
                    <div class="col-12"><x-admin.textarea name="description" label="Description" :value="$product->description" rows="6" /></div>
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
                            :existing-images="$product->primary_image ? [storage_public_url($product->primary_image)] : []"
                        />
                    </div>
                    <div class="col-md-6">
                        <x-admin.file-upload
                            name="gallery_images"
                            label="Gallery Images"
                            accept="image/*"
                            :multiple="true"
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

            <x-admin.form-card title="Product Videos">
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
                            <label class="form-label">Video URL</label>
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
            <x-admin.form-card title="Dynamic Category Attributes" description="Attributes load automatically when you select a category.">
                <template x-if="!categoryId">
                    <p class="text-muted mb-0">Select a category to load attributes.</p>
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
            <x-admin.form-card title="Bulk Pricing Tiers">
                <div class="d-flex justify-content-between mb-3">
                    <p class="text-muted small mb-0">Example: 1–9 → ₹1000, 10–20 → ₹800, 21–50 → ₹700, 51+ → ₹600</p>
                    <button type="button" class="btn btn-sm btn-outline-primary" @click="tiers.push({min_quantity:'',max_quantity:'',price:''})">Add Tier</button>
                </div>
                <template x-for="(tier, index) in tiers" :key="index">
                    <div class="row g-2 mb-2 align-items-center">
                        <div class="col"><input class="form-control" type="number" min="1" :name="`pricing_tiers[${index}][min_quantity]`" x-model="tier.min_quantity" placeholder="Min qty"></div>
                        <div class="col"><input class="form-control" type="number" min="1" :name="`pricing_tiers[${index}][max_quantity]`" x-model="tier.max_quantity" placeholder="Max qty (blank = unlimited)"></div>
                        <div class="col"><input class="form-control" type="number" min="0" step="0.01" :name="`pricing_tiers[${index}][price]`" x-model="tier.price" placeholder="Unit price ₹"></div>
                        <div class="col-auto"><button type="button" class="btn btn-outline-danger" @click="tiers.splice(index,1)"><i class="bi bi-trash"></i></button></div>
                    </div>
                </template>
            </x-admin.form-card>
            <x-admin.form-card title="Special Offer">
                <x-admin.textarea name="special_offer" label="Special Offer Text" :value="$product->special_offer" rows="3" help="Optional promotional message shown on the product page." />
            </x-admin.form-card>
        </div>

        <div class="tab-pane fade" id="inventory" role="tabpanel">
            <x-admin.form-card title="Inventory">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Stock Quantity</label>
                        <input class="form-control" type="number" min="0" name="inventory[stock_quantity]" value="{{ old('inventory.stock_quantity', $product->inventory?->stock_quantity ?? 0) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Stock Status</label>
                        <select class="form-select" name="inventory[stock_status]">
                            @foreach(['in_stock' => 'In Stock', 'out_of_stock' => 'Out of Stock', 'pre_order' => 'Pre Order'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('inventory.stock_status', $product->inventory?->stock_status ?? 'in_stock') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Lead Time (days)</label>
                        <input class="form-control" type="number" min="0" name="inventory[lead_time_days]" value="{{ old('inventory.lead_time_days', $product->inventory?->lead_time_days) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Manufacturing Time (days)</label>
                        <input class="form-control" type="number" min="0" name="inventory[manufacturing_time_days]" value="{{ old('inventory.manufacturing_time_days', $product->inventory?->manufacturing_time_days) }}">
                    </div>
                </div>
            </x-admin.form-card>
        </div>

        <div class="tab-pane fade" id="status" role="tabpanel">
            <x-admin.form-card title="Product Status">
                <div class="row g-3">
                    <div class="col-md-6">
                        <x-admin.select
                            name="status"
                            label="Status"
                            placeholder=""
                            :selected="old('status', $product->status?->value ?? 'draft')"
                            :options="collect($statuses)->mapWithKeys(fn ($status) => [$status->value => $status->label()])->all()"
                        />
                    </div>
                    <div class="col-12">
                        <x-admin.textarea name="rejection_reason" label="Rejection Reason" :value="$product->rejection_reason" rows="3" />
                    </div>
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
