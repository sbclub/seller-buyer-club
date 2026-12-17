<?php

namespace App\Http\Requests\Admin;

class BlogCategoryUpdateRequest extends BlogCategoryStoreRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('blog_category.update');
    }
}
