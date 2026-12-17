<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class BlogPostIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('blog_post.view');
    }

    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:draft,published,scheduled'],
            'blog_category_id' => ['nullable', 'uuid'],
            'is_featured' => ['nullable', 'in:0,1'],
            'sort_by' => ['nullable', 'in:title,published_at,views_count,created_at'],
            'sort_dir' => ['nullable', 'in:asc,desc'],
            'per_page' => ['nullable', 'integer', 'min:5', 'max:100'],
        ];
    }
}
