<?php

namespace App\Http\Requests\Admin;

use App\Enums\ProductStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rules\Enum;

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
    }

    public function rules(): array
    {
        return [
            'manufacturer_id' => ['required', 'uuid', 'exists:manufacturers,id'],
            'category_id' => ['required', 'uuid', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:products,slug'],
            'sku' => ['required', 'string', 'max:255', 'unique:products,sku'],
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
            'base_price' => ['required', 'numeric', 'min:0'],
            'moq' => ['sometimes', 'integer', 'min:1'],
            'special_offer' => ['nullable', 'string', 'max:1000'],
            'status' => ['sometimes', new Enum(ProductStatus::class)],
            'rejection_reason' => ['nullable', 'string'],
            'inventory' => ['sometimes', 'array'],
            'inventory.stock_quantity' => ['sometimes', 'integer', 'min:0'],
            'inventory.stock_status' => ['sometimes', 'in:in_stock,out_of_stock,pre_order'],
            'inventory.lead_time_days' => ['nullable', 'integer', 'min:0'],
            'inventory.manufacturing_time_days' => ['nullable', 'integer', 'min:0'],
            'pricing_tiers' => ['sometimes', 'array'],
            'pricing_tiers.*.min_quantity' => ['required', 'integer', 'min:1'],
            'pricing_tiers.*.max_quantity' => ['nullable', 'integer', 'gte:pricing_tiers.*.min_quantity'],
            'pricing_tiers.*.price' => ['required', 'numeric', 'min:0'],
            'attribute_values' => ['nullable', 'array'],
            'attribute_values.*' => ['nullable'],
        ];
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
