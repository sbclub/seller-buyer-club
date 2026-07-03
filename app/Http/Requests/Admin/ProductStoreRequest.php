<?php

namespace App\Http\Requests\Admin;

use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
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

            $this->merge(['product_tags' => $tags]);
        }
    }

    public function rules(): array
    {
        return [
            'manufacturer_id' => ['required', 'uuid', 'exists:manufacturers,id'],
            'parent_category_id' => ['required', 'uuid', 'exists:categories,id'],
            'subcategory_id' => ['nullable', 'uuid', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:255', 'unique:products,sku'],
            'brand' => ['required', 'string', 'max:255'],
            'short_description' => ['required', 'string'],
            'description' => ['required', 'string'],
            'primary_image' => ['required', 'file', 'image', 'max:2048'],
            'gallery_images' => ['required', 'array', 'min:1'],
            'gallery_images.*' => ['file', 'image', 'max:2048'],
            'remove_gallery_images' => ['nullable', 'array'],
            'remove_gallery_images.*' => ['uuid', 'exists:product_images,id'],
            'videos' => ['required', 'array', 'min:1'],
            'videos.*.title' => ['nullable', 'string', 'max:255'],
            'videos.*.video_url' => ['nullable', 'url', 'max:500'],
            'videos.*.video_file' => ['nullable', 'file', 'mimetypes:video/mp4,video/webm,video/quicktime', 'max:51200'],
            'remove_videos' => ['nullable', 'array'],
            'remove_videos.*' => ['uuid', 'exists:product_videos,id'],
            'base_price' => ['required', 'numeric', 'min:0'],
            'moq' => ['required', 'integer', 'min:1'],
            'grade' => ['required', 'string', 'max:255'],
            'item_weight' => ['required', 'numeric', 'min:0'],
            'weight_unit' => ['required', 'in:kg,lbs,grams'],
            'pricing_tiers' => ['required', 'array', 'min:1'],
            'pricing_tiers.*.min_quantity' => ['required', 'integer', 'min:1'],
            'pricing_tiers.*.max_quantity' => ['nullable', 'integer', 'gte:pricing_tiers.*.min_quantity'],
            'pricing_tiers.*.price' => ['required', 'numeric', 'min:0'],
            'inventory' => ['required', 'array'],
            'inventory.stock_quantity' => ['required', 'integer', 'min:0'],
            'inventory.stock_status' => ['required', 'in:in_stock,out_of_stock,pre_order'],
            'inventory.lead_time_days' => ['required', 'integer', 'min:0'],
            'inventory.manufacturing_time_days' => ['required', 'integer', 'min:0'],
            'target_audience' => ['required', 'string', 'max:255'],
            'skill_level' => ['required', 'string', 'max:255'],
            'sport_category' => ['required', 'string', 'max:255'],
            'age_group' => ['required', 'string', 'max:255'],
            'product_tags' => ['required', 'array', 'min:1'],
            'product_tags.*' => ['string', 'max:100'],
            'variant_color' => ['required', 'string', 'max:255'],
            'variant_material' => ['required', 'string', 'max:255'],
            'variant_size' => ['required', 'string', 'max:255'],
            'attribute_values' => ['nullable', 'array'],
            'attribute_values.*' => ['nullable'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $parentCategoryId = $this->input('parent_category_id');

            if ($parentCategoryId) {
                $hasSubcategories = Category::query()
                    ->where('parent_id', $parentCategoryId)
                    ->where('is_active', true)
                    ->exists();

                if ($hasSubcategories && blank($this->input('subcategory_id'))) {
                    $validator->errors()->add('subcategory_id', 'Please select a subcategory.');
                }
            }

            $videos = $this->input('videos', []);
            $hasVideo = false;

            foreach ($videos as $index => $video) {
                $url = $video['video_url'] ?? null;
                $file = $this->file("videos.{$index}.video_file");

                if (filled($url) || $file instanceof UploadedFile) {
                    $hasVideo = true;
                    break;
                }
            }

            if (! $hasVideo) {
                $validator->errors()->add('videos', 'At least one product video URL or file is required.');
            }
        });
    }

    public function messages(): array
    {
        return [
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
