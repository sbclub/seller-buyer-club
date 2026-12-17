<?php

namespace App\Http\Requests\Admin;

use App\Models\BlogCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BlogCategoryStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('blog_category.create');
    }

    public function rules(): array
    {
        $category = $this->route('blogCategory');

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('blog_categories', 'slug')->ignore($category instanceof BlogCategory ? $category->id : null)],
            'description' => ['nullable', 'string', 'max:1000'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Please enter the category name.',
            'slug.unique' => 'Another blog category already uses this URL slug. Choose a different one or leave it blank.',
            'description.max' => 'The description must not be longer than 1,000 characters.',
            'sort_order.integer' => 'The sort order must be a whole number.',
            'sort_order.min' => 'The sort order cannot be negative.',
            'meta_description.max' => 'The SEO description must not be longer than 320 characters.',
        ];
    }

    public function attributes(): array
    {
        return ['meta_title' => 'SEO title', 'meta_description' => 'SEO description'];
    }

    protected function prepareForValidation(): void
    {
        $merge = [];

        if ($this->has('is_active')) {
            $merge['is_active'] = filter_var($this->input('is_active'), FILTER_VALIDATE_BOOLEAN);
        }

        if (filled($this->input('slug'))) {
            $merge['slug'] = Str::slug((string) $this->input('slug'));
        }

        $this->merge($merge);
    }
}
