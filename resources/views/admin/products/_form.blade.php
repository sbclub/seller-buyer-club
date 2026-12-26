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
        'slug' => $attribute->slug,
        'unit' => $attribute->unit,
        'input_type' => $attribute->input_type->value,
        'is_required' => $attribute->is_required,
        'options' => $attribute->options->map(fn ($option) => ['label' => $option->label, 'value' => $option->value])->values()->all(),
    ])->values()->all();
    $initialTiers = array_values((array) (session()->hasOldInput() ? old('pricing_tiers', []) : $product->pricingTiers->map->only(['min_quantity', 'max_quantity', 'price'])->all()));
    $tierErrors = collect($errors->getMessages())
        ->filter(fn ($messages, $key) => str_starts_with($key, 'pricing_tiers.'))
        ->map(fn ($messages) => $messages[0])
        ->all();
    $stockQuantity = old('inventory.stock_quantity', $product->inventory?->stock_quantity);
    $stockStatus = old('inventory.stock_status', $product->stockStatus()->value);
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
        values: {{ Js::from((object) $valueMap->all()) }},
        concepts: {{ Js::from($attributeConcepts) }},
        tiers: {{ Js::from($initialTiers) }},
        tierErrors: {{ Js::from((object) $tierErrors) }},
        videos: {{ Js::from($initialVideos) }},
        describedByCategory(column) {
            return this.attributes.some((attribute) => (this.concepts[attribute.slug] || []).includes(column));
        },
        isChosen(id, option) {
            return [].concat(this.values[id] ?? []).map(String).includes(String(option));
        },
        addTier() {
            const last = this.tiers[this.tiers.length - 1];
            const next = last && last.max_quantity ? Number(last.max_quantity) + 1 : '';
            this.tierErrors = {};
            this.tiers.push({ min_quantity: next, max_quantity: '', price: '' });
        },
        removeTier(index) {
            this.tierErrors = {};
            this.tiers.splice(index, 1);
        },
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
                    <div class="col-md-6"><x-admin.input name="sku" label="SKU ID" :value="$product->sku" /></div>
                    <div class="col-md-6">
                        <x-admin.select name="manufacturer_id" label="Supplier" :selected="$product->manufacturer_id" required="true" placeholder="Select supplier" help="A private draft may use a supplier that is still being verified. Publishing needs an approved one.">
                            @foreach($manufacturers as $manufacturer)
                                <option value="{{ $manufacturer->id }}" @selected(old('manufacturer_id', $product->manufacturer_id) === $manufacturer->id)>{{ $manufacturer->company_name }}@unless($manufacturer->isApproved()) ({{ $manufacturer->approval_status->label() }})@endunless</option>
                            @endforeach
                        </x-admin.select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium text-dark" for="parent_category_id">Category</label>
                        <select id="parent_category_id" name="parent_category_id" class="form-select" x-model="parentCategoryId" @change="onCategoryChange()">
                            <option value="">Select category</option>
                            @foreach($parentCategories as $category)
                                <option value="{{ $category->id }}" @selected(old('parent_category_id', $parentCategoryId) === $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium text-dark" for="subcategory_id">Subcategory</label>
                        <select id="subcategory_id" name="subcategory_id" class="form-select" x-model="subcategoryId" @change="loadAttributes()">
                            <option value="">Select subcategory</option>
                            <template x-for="subcategory in subcategories" :key="subcategory.id">
                                <option :value="subcategory.id" x-text="subcategory.name" :selected="subcategory.id === subcategoryId"></option>
                            </template>
                        </select>
                        <div class="form-text" x-show="parentCategoryId && subcategories.length === 0">No subcategories available for this category.</div>
                    </div>
                    <div class="col-md-6"><x-admin.input name="brand" label="Brand" :value="$product->brand" /></div>
                    <div class="col-md-4"><x-admin.input name="base_price" label="Base Price per unit (₹)" type="number" step="0.01" min="0.01" :value="$product->base_price" help="Leave empty until the supplier confirms it." /></div>
                    <div class="col-md-4"><x-admin.input name="moq" label="Minimum order quantity (MOQ)" type="number" min="1" :value="$product->moq" help="Leave empty until the supplier confirms it." /></div>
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

            <x-admin.form-card title="Product Videos" description="Optional video URL or file uploads.">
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
            <x-admin.form-card title="Specifications" description="Fields follow the category and subcategory. Those marked * are needed before the product is published.">
                <div class="row g-3 mb-2">
                    <div class="col-md-4" x-show="!describedByCategory('grade')">
                        <x-admin.input name="grade" label="Grade" :value="$product->grade" x-bind:disabled="describedByCategory('grade')" />
                    </div>
                    <div class="col-md-4" x-show="!describedByCategory('item_weight')">
                        <x-admin.input name="item_weight" label="Item Weight" type="number" step="0.01" min="0" :value="$product->item_weight" x-bind:disabled="describedByCategory('item_weight')" />
                    </div>
                    <div class="col-md-4" x-show="!describedByCategory('item_weight')">
                        <label class="form-label fw-medium text-dark" for="weight_unit">Weight Unit</label>
                        <select id="weight_unit" name="weight_unit" class="form-select" :disabled="describedByCategory('item_weight')">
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
                        <label class="form-label fw-medium" :for="`attribute-${attribute.id}`">
                            <span x-text="attribute.name"></span><span x-text="attribute.unit ? ` (${attribute.unit})` : ''"></span><span class="text-danger" x-show="attribute.is_required"> *</span>
                        </label>
                        <template x-if="['text','number','color'].includes(attribute.input_type) && !attribute.options.length">
                            <input class="form-control" :id="`attribute-${attribute.id}`" :type="attribute.input_type" :step="attribute.input_type === 'number' ? 'any' : null" :min="attribute.input_type === 'number' ? 0 : null" :name="`attribute_values[${attribute.id}]`" :value="values[attribute.id] ?? ''" @input="values[attribute.id] = $event.target.value">
                        </template>
                        <template x-if="attribute.input_type === 'textarea'">
                            <textarea class="form-control" rows="3" :id="`attribute-${attribute.id}`" :name="`attribute_values[${attribute.id}]`" x-text="values[attribute.id] ?? ''" @input="values[attribute.id] = $event.target.value"></textarea>
                        </template>
                        <template x-if="['select','radio','color'].includes(attribute.input_type) && attribute.options.length">
                            <select class="form-select" :id="`attribute-${attribute.id}`" :name="`attribute_values[${attribute.id}]`" @change="values[attribute.id] = $event.target.value">
                                <option value="">Not confirmed yet</option>
                                <template x-for="option in attribute.options" :key="option.value">
                                    <option :value="option.value" x-text="option.label" :selected="isChosen(attribute.id, option.value)"></option>
                                </template>
                            </select>
                        </template>
                        <template x-if="['multi_select','checkbox'].includes(attribute.input_type)">
                            <div class="d-flex flex-wrap gap-3" role="group" :aria-label="attribute.name">
                                <template x-for="option in attribute.options" :key="option.value">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" :name="`attribute_values[${attribute.id}][]`" :value="option.value" :id="`attr-${attribute.id}-${option.value}`" :checked="isChosen(attribute.id, option.value)">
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
            <x-admin.form-card title="Volume pricing" description="Optional. A lower unit price for larger orders. Quantities must follow on without gaps; leave the last maximum empty for “and above”.">
                {{-- Sent even when every row was removed, so the saved rows are cleared as well. --}}
                <input type="hidden" name="pricing_tiers" value="">
                <template x-for="(tier, index) in tiers" :key="index">
                    <fieldset class="row g-2 mb-3 align-items-end">
                        <legend class="visually-hidden" x-text="`Volume price row ${index + 1}`"></legend>
                        <template x-for="[field, label, placeholder] in [['min_quantity', 'Minimum quantity', ''], ['max_quantity', 'Maximum quantity', 'and above'], ['price', 'Unit price (₹)', '']]" :key="field">
                            <div class="col-12 col-sm" data-field-group>
                                <label class="form-label small fw-medium mb-1" :for="`tier-${index}-${field}`" x-text="label"></label>
                                <input class="form-control" type="number" :id="`tier-${index}-${field}`" :name="`pricing_tiers[${index}][${field}]`" x-model="tier[field]" :min="field === 'price' ? 0.01 : 1" :step="field === 'price' ? 0.01 : 1" :placeholder="placeholder" :class="{ 'is-invalid': tierErrors[`pricing_tiers.${index}.${field}`] }">
                                <template x-if="tierErrors[`pricing_tiers.${index}.${field}`]">
                                    <div class="invalid-feedback d-block" x-text="tierErrors[`pricing_tiers.${index}.${field}`]"></div>
                                </template>
                            </div>
                        </template>
                        <div class="col-auto"><button type="button" class="btn btn-outline-danger" :aria-label="`Remove row ${index + 1}`" @click="removeTier(index)"><i class="bi bi-trash"></i></button></div>
                    </fieldset>
                </template>
                <p class="text-muted" x-show="tiers.length === 0">No volume prices. The base price applies to every quantity.</p>
                <button type="button" class="btn btn-sm btn-outline-primary" @click="addTier()">Add row</button>
            </x-admin.form-card>
        </div>

        <div class="tab-pane fade" id="inventory" role="tabpanel">
            <x-admin.form-card title="Inventory">
                <div class="row g-3" x-data="{ stock: @js($stockStatus) }">
                    <div class="col-md-6 col-xl-3">
                        <label class="form-label" for="stock_status">Stock Status</label>
                        <select class="form-select" id="stock_status" name="inventory[stock_status]" x-model="stock">
                            @foreach(\App\Enums\StockStatus::cases() as $option)
                                <option value="{{ $option->value }}">{{ $option->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <label class="form-label" for="stock_quantity">Units in Stock</label>
                        <input @class(['form-control', 'is-invalid' => $errors->has('inventory.stock_quantity')]) type="number" min="0" step="1" id="stock_quantity" name="inventory[stock_quantity]" value="{{ $stockQuantity }}" :required="stock === 'in_stock'">
                        @error('inventory.stock_quantity')<div class="invalid-feedback">{{ $message }}</div>@else<div class="form-text">Empty means not confirmed. “In Stock” needs at least 1.</div>@enderror
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <label class="form-label" for="lead_time_days">Lead Time (days)</label>
                        <input @class(['form-control', 'is-invalid' => $errors->has('inventory.lead_time_days')]) type="number" min="0" step="1" id="lead_time_days" name="inventory[lead_time_days]" value="{{ old('inventory.lead_time_days', $product->inventory?->lead_time_days) }}" :required="stock === 'pre_order'">
                        @error('inventory.lead_time_days')<div class="invalid-feedback">{{ $message }}</div>@else<div class="form-text" x-show="stock === 'pre_order'">Needed for a pre-order.</div>@enderror
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <label class="form-label" for="manufacturing_time_days">Manufacturing Time (days)</label>
                        <input class="form-control" type="number" min="0" step="1" id="manufacturing_time_days" name="inventory[manufacturing_time_days]" value="{{ old('inventory.manufacturing_time_days', $product->inventory?->manufacturing_time_days) }}">
                    </div>
                </div>
            </x-admin.form-card>
        </div>

        <div class="tab-pane fade" id="tags" role="tabpanel">
            <x-admin.form-card title="Categories and Tags">
                <div class="row g-3">
                    <div class="col-md-6"><x-admin.input name="target_audience" label="Target Audience" :value="$product->target_audience" /></div>
                    <div class="col-md-6"><x-admin.input name="skill_level" label="Skill Level" :value="$product->skill_level" /></div>
                    <div class="col-md-6"><x-admin.input name="sport_category" label="Sport/Category" :value="$product->sport_category" /></div>
                    <div class="col-md-6" x-show="!describedByCategory('age_group')"><x-admin.input name="age_group" label="Age Group" :value="$product->age_group" x-bind:disabled="describedByCategory('age_group')" /></div>
                    <div class="col-12">
                        <x-admin.input name="product_tags" label="Product Tags" :value="$productTags" help="Separate tags with commas." />
                    </div>
                </div>
            </x-admin.form-card>
        </div>

        <div class="tab-pane fade" id="variants" role="tabpanel">
            <x-admin.form-card title="Variants">
                <div class="row g-3">
                    <div class="col-md-4"><x-admin.input name="variant_color" label="Color" :value="$product->variant_color" /></div>
                    <div class="col-md-4"><x-admin.input name="variant_material" label="Material" :value="$product->variant_material" /></div>
                    <div class="col-md-4"><x-admin.input name="variant_size" label="Size" :value="$product->variant_size" /></div>
                </div>
            </x-admin.form-card>
        </div>
    </x-admin.tab-navigation>
</div>
