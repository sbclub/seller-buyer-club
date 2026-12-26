<?php

namespace App\Http\Requests\Admin;

use App\Enums\ProductStatus;
use App\Enums\StockStatus;
use App\Models\Manufacturer;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ProductStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('product.create');
    }

    protected function prepareForValidation(): void
    {
        $this->filterUploadedFiles('gallery_images');
        $this->filterUploadedFiles('primary_image');

        if (is_string($this->input('product_tags'))) {
            $tags = array_values(array_filter(array_map('trim', explode(',', $this->input('product_tags')))));

            $this->merge(['product_tags' => $tags === [] ? null : $tags]);
        }

        $this->merge($this->nullifyEmptyStrings($this->except(['primary_image', 'gallery_images'])));
    }

    /**
     * @param  array<string, mixed>  $values
     * @return array<string, mixed>
     */
    private function nullifyEmptyStrings(array $values): array
    {
        foreach ($values as $key => $value) {
            if ($value instanceof UploadedFile) {
                continue;
            }

            if (is_array($value)) {
                $values[$key] = $this->nullifyEmptyStrings($value);
            } elseif ($value === '') {
                $values[$key] = null;
            }
        }

        return $values;
    }

    public function rules(): array
    {
        return [
            'status' => ['sometimes', Rule::in([ProductStatus::Draft->value, ProductStatus::PendingApproval->value])],
            'manufacturer_id' => ['required', 'uuid', $this->eligibleSupplier()],
            'parent_category_id' => ['nullable', 'uuid', 'exists:categories,id'],
            'subcategory_id' => ['nullable', 'uuid', Rule::exists('categories', 'id')->where('parent_id', $this->input('parent_category_id'))],
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['nullable', 'string', 'max:255', 'unique:products,sku'],
            'brand' => ['nullable', 'string', 'max:255'],
            'short_description' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'primary_image' => ['nullable', 'file', 'image', 'max:2048'],
            'gallery_images' => ['nullable', 'array'],
            'gallery_images.*' => ['file', 'image', 'max:2048'],
            'remove_gallery_images' => ['nullable', 'array'],
            'remove_gallery_images.*' => ['uuid', 'exists:product_images,id'],
            'videos' => ['nullable', 'array'],
            'videos.*.title' => ['nullable', 'string', 'max:255'],
            'videos.*.video_url' => ['nullable', 'url', 'max:500'],
            'videos.*.video_file' => ['nullable', 'file', 'mimetypes:video/mp4,video/webm,video/quicktime', 'max:51200'],
            'remove_videos' => ['nullable', 'array'],
            'remove_videos.*' => ['uuid', 'exists:product_videos,id'],
            'base_price' => ['nullable', 'numeric', 'gt:0'],
            'moq' => ['nullable', 'integer', 'min:1'],
            'grade' => ['nullable', 'string', 'max:255'],
            'item_weight' => ['nullable', 'numeric', 'min:0'],
            'weight_unit' => ['nullable', 'in:kg,lbs,grams'],
            'pricing_tiers' => ['nullable', 'array'],
            'pricing_tiers.*.min_quantity' => ['nullable', 'integer', 'min:1'],
            'pricing_tiers.*.max_quantity' => ['nullable', 'integer', 'min:1'],
            'pricing_tiers.*.price' => ['nullable', 'numeric', 'gt:0'],
            'inventory' => ['nullable', 'array'],
            'inventory.stock_quantity' => ['nullable', 'integer', 'min:0'],
            'inventory.stock_status' => ['nullable', Rule::enum(StockStatus::class)],
            'inventory.lead_time_days' => ['nullable', 'integer', 'min:0'],
            'inventory.manufacturing_time_days' => ['nullable', 'integer', 'min:0'],
            'target_audience' => ['nullable', 'string', 'max:255'],
            'skill_level' => ['nullable', 'string', 'max:255'],
            'sport_category' => ['nullable', 'string', 'max:255'],
            'age_group' => ['nullable', 'string', 'max:255'],
            'product_tags' => ['nullable', 'array'],
            'product_tags.*' => ['string', 'max:100'],
            'variant_color' => ['nullable', 'string', 'max:255'],
            'variant_material' => ['nullable', 'string', 'max:255'],
            'variant_size' => ['nullable', 'string', 'max:255'],
            'attribute_values' => ['nullable', 'array'],
            'attribute_values.*' => ['nullable'],
        ];
    }

    /**
     * A private product may belong to a supplier that is still being verified, but not to one
     * that was rejected or suspended. The supplier already saved on a product stays valid.
     */
    protected function eligibleSupplier(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail) {
            $current = $this->route('product')?->manufacturer_id;

            if ($value !== $current && ! Manufacturer::query()->eligibleForProducts()->whereKey($value)->exists()) {
                $fail('Choose a supplier that is not rejected or suspended.');
            }
        };
    }

    public function after(): array
    {
        return [
            fn (Validator $validator) => $this->checkTiers($validator),
            fn (Validator $validator) => $this->checkStock($validator),
        ];
    }

    /**
     * Volume prices must run from the lowest quantity upwards without gaps or overlaps, and
     * only the last row may be open-ended.
     */
    private function checkTiers(Validator $validator): void
    {
        $tiers = collect($this->input('pricing_tiers', []))
            ->filter(fn ($tier) => is_array($tier) && collect($tier)->only(['min_quantity', 'max_quantity', 'price'])->contains(fn ($value) => filled($value)));

        foreach ($tiers as $index => $tier) {
            foreach (['min_quantity' => 'minimum quantity', 'price' => 'unit price'] as $field => $label) {
                if (blank($tier[$field] ?? null)) {
                    $validator->errors()->add("pricing_tiers.{$index}.{$field}", 'Volume price row '.($index + 1)." needs a {$label}.");
                }
            }
        }

        if ($validator->errors()->has('pricing_tiers.*')) {
            return;
        }

        $sorted = $tiers->sortBy(fn ($tier) => (int) $tier['min_quantity']);
        $previousMax = null;
        $isFirst = true;

        foreach ($sorted as $index => $tier) {
            $row = 'Volume price row '.($index + 1);
            $min = (int) $tier['min_quantity'];
            $max = filled($tier['max_quantity'] ?? null) ? (int) $tier['max_quantity'] : null;

            if ($max !== null && $max < $min) {
                $validator->errors()->add("pricing_tiers.{$index}.max_quantity", "{$row}: the maximum quantity cannot be lower than the minimum.");
            }

            if (! $isFirst) {
                $problem = match (true) {
                    $previousMax === null => 'only the last row can have no maximum quantity.',
                    $min <= $previousMax => "it overlaps the row before it. Start at ".($previousMax + 1).'.',
                    $min > $previousMax + 1 => 'there is a gap before it. Start at '.($previousMax + 1).'.',
                    default => null,
                };

                if ($problem) {
                    $validator->errors()->add("pricing_tiers.{$index}.min_quantity", "{$row}: {$problem}");
                }
            }

            $previousMax = $max;
            $isFirst = false;
        }
    }

    private function checkStock(Validator $validator): void
    {
        $status = $this->input('inventory.stock_status');
        $quantity = $this->input('inventory.stock_quantity');

        if ($status === StockStatus::InStock->value && (blank($quantity) || (int) $quantity < 1)) {
            $validator->errors()->add('inventory.stock_quantity', 'Enter at least 1 unit for a product that is in stock, or choose another stock status.');
        }

        if ($status === StockStatus::PreOrder->value && (int) $this->input('inventory.lead_time_days') < 1) {
            $validator->errors()->add('inventory.lead_time_days', 'Enter the lead time in days for a pre-order product.');
        }
    }

    public function attributes(): array
    {
        return [
            'manufacturer_id' => 'supplier',
            'moq' => 'minimum order quantity',
            'inventory.stock_quantity' => 'stock quantity',
            'inventory.stock_status' => 'stock status',
            'inventory.lead_time_days' => 'lead time',
            'inventory.manufacturing_time_days' => 'manufacturing time',
            'pricing_tiers.*.min_quantity' => 'minimum quantity',
            'pricing_tiers.*.max_quantity' => 'maximum quantity',
            'pricing_tiers.*.price' => 'unit price',
        ];
    }

    public function messages(): array
    {
        return [
            'manufacturer_id.required' => 'Choose the supplier this product belongs to.',
            'name.required' => 'Enter a product name so the draft can be found again.',
            'subcategory_id.exists' => 'Choose a subcategory that belongs to the selected category.',
            'primary_image.uploaded' => 'The primary image could not be uploaded. Use a JPG, PNG, or WebP file under 2 MB.',
            'primary_image.max' => 'The primary image may not be greater than 2 MB.',
            'gallery_images.*.uploaded' => 'A gallery image could not be uploaded. Use JPG, PNG, or WebP files under 2 MB each.',
            'gallery_images.*.max' => 'Each gallery image may not be greater than 2 MB.',
            'gallery_images.*.image' => 'Each gallery file must be a valid image (JPG, PNG, GIF, or WebP).',
        ];
    }

    private function filterUploadedFiles(string $key): void
    {
        if (! $this->files->has($key)) {
            return;
        }

        $files = $this->file($key);

        if ($files === null) {
            $this->files->remove($key);

            return;
        }

        if (! is_array($files)) {
            if ($files instanceof UploadedFile && $files->isValid() && $files->getSize() > 0) {
                return;
            }

            $this->files->remove($key);

            return;
        }

        $validFiles = array_values(array_filter(
            $files,
            static fn ($file) => $file instanceof UploadedFile
                && $file->isValid()
                && $file->getSize() > 0,
        ));

        if ($validFiles === []) {
            $this->files->remove($key);
        } else {
            $this->files->set($key, $validFiles);
        }
    }
}
