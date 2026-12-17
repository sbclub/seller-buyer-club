<?php

namespace App\Http\Requests\Admin;

use App\Enums\BlogPostStatus;
use App\Models\BlogPost;
use App\Services\Blog\BlogContentSanitizer;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BlogPostStoreRequest extends FormRequest
{
    public const MAX_RELATED = 6;

    public function authorize(): bool
    {
        return $this->user()->can('blog_post.create');
    }

    public function rules(): array
    {
        $post = $this->route('blogPost');

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('blog_posts', 'slug')->ignore($post instanceof BlogPost ? $post->id : null)],
            'blog_category_id' => ['nullable', 'uuid', Rule::exists('blog_categories', 'id')->whereNull('deleted_at')],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => [
                'required',
                'string',
                'max:200000',
                function (string $attribute, mixed $value, Closure $fail) {
                    if (app(BlogContentSanitizer::class)->isEmpty((string) $value)) {
                        $fail('Please write the article content.');
                    }
                },
            ],
            'status' => ['required', Rule::enum(BlogPostStatus::class)],
            'published_at' => ['nullable', 'date'],
            'is_featured' => ['sometimes', 'boolean'],
            'featured_image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'featured_image_alt' => ['nullable', 'string', 'max:255'],
            'remove_featured_image' => ['sometimes', 'boolean'],
            'tags' => ['nullable', 'string', 'max:500'],
            'related_post_ids' => ['nullable', 'array', 'max:'.self::MAX_RELATED],
            'related_post_ids.*' => [
                'uuid',
                'distinct',
                Rule::exists('blog_posts', 'id')->whereNull('deleted_at'),
                Rule::notIn($post instanceof BlogPost ? [$post->id] : []),
            ],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:320'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Please enter the post title.',
            'title.max' => 'The title must not be longer than 255 characters.',
            'slug.unique' => 'Another post already uses this URL slug. Choose a different one or leave it blank to generate one.',
            'blog_category_id.exists' => 'The selected category no longer exists. Please choose another.',
            'excerpt.max' => 'The short summary must not be longer than 500 characters.',
            'content.required' => 'Please write the article content.',
            'content.max' => 'The article is too long. Please keep it under 200,000 characters.',
            'status.required' => 'Please choose whether to save as draft or publish.',
            'status.enum' => 'Please choose a valid status.',
            'published_at.date' => 'Enter a valid publish date and time.',
            'featured_image.mimes' => 'The featured image must be a JPG, PNG or WEBP file.',
            'featured_image.max' => 'The featured image must not be larger than 4 MB.',
            'featured_image.file' => 'The featured image must be a JPG, PNG or WEBP file.',
            'featured_image.uploaded' => 'The featured image could not be uploaded. It may be larger than the server allows.',
            'tags.max' => 'Tags must not be longer than 500 characters in total.',
            'related_post_ids.max' => 'You can choose up to '.self::MAX_RELATED.' related posts.',
            'related_post_ids.*.exists' => 'One of the selected related posts no longer exists.',
            'related_post_ids.*.not_in' => 'A post cannot be related to itself.',
            'related_post_ids.*.distinct' => 'Each related post can only be selected once.',
            'meta_title.max' => 'The SEO title must not be longer than 255 characters.',
            'meta_description.max' => 'The SEO description must not be longer than 320 characters.',
        ];
    }

    public function attributes(): array
    {
        return [
            'blog_category_id' => 'category',
            'published_at' => 'publish date',
            'featured_image_alt' => 'image alt text',
            'meta_title' => 'SEO title',
            'meta_description' => 'SEO description',
        ];
    }

    protected function prepareForValidation(): void
    {
        $merge = [];

        foreach (['is_featured', 'remove_featured_image'] as $field) {
            if ($this->has($field)) {
                $merge[$field] = filter_var($this->input($field), FILTER_VALIDATE_BOOLEAN);
            }
        }

        if (filled($this->input('slug'))) {
            $merge['slug'] = Str::slug((string) $this->input('slug'));
        }

        if (is_array($this->input('related_post_ids'))) {
            $merge['related_post_ids'] = array_values(array_filter($this->input('related_post_ids'), 'filled'));
        }

        $this->merge($merge);
    }
}
