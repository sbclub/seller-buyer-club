<?php

namespace App\Http\Requests\Admin;

class BlogPostUpdateRequest extends BlogPostStoreRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('blog_post.update');
    }
}
