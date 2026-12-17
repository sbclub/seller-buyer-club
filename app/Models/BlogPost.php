<?php

namespace App\Models;

use App\Enums\BlogPostStatus;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class BlogPost extends Model
{
    use HasUuid, LogsActivity, SoftDeletes;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'status' => BlogPostStatus::class,
            'published_at' => 'datetime',
            'is_featured' => 'boolean',
            'reading_time' => 'integer',
            'views_count' => 'integer',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        // The article body is left out on purpose: logging it on every edit would bloat the log.
        return LogOptions::defaults()
            ->logOnly(['title', 'slug', 'status', 'published_at', 'blog_category_id', 'is_featured', 'featured_image', 'excerpt', 'meta_title', 'meta_description'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(BlogTag::class, 'blog_post_tag')->orderBy('name');
    }

    /**
     * Posts the editor hand-picked as "related" for internal linking.
     */
    public function relatedPosts(): BelongsToMany
    {
        return $this->belongsToMany(self::class, 'blog_post_related', 'blog_post_id', 'related_post_id')
            ->withPivot('sort_order')
            ->orderByPivot('sort_order');
    }

    /**
     * Published and not scheduled for the future.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('status', BlogPostStatus::Published)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function isLive(): bool
    {
        return $this->status === BlogPostStatus::Published
            && $this->published_at !== null
            && $this->published_at->lte(now());
    }

    public function isScheduled(): bool
    {
        return $this->status === BlogPostStatus::Published
            && $this->published_at !== null
            && $this->published_at->isFuture();
    }

    /**
     * Human status for admin badges: Draft, Scheduled or Published.
     *
     * @return array{label: string, color: string}
     */
    public function statusBadge(): array
    {
        return match (true) {
            $this->isScheduled() => ['label' => 'Scheduled', 'color' => 'info'],
            $this->isLive() => ['label' => 'Published', 'color' => 'success'],
            default => ['label' => 'Draft', 'color' => 'secondary'],
        };
    }

    /**
     * Publish date in the site's display timezone, for showing to people.
     */
    public function localPublishedAt(): ?Carbon
    {
        return $this->published_at?->copy()->timezone(config('app.display_timezone'));
    }

    public function featuredImageUrl(): ?string
    {
        return $this->featured_image ? asset('storage/'.$this->featured_image) : null;
    }

    public function url(): string
    {
        return route('blog.show', $this->slug);
    }

    public function summary(int $limit = 160): string
    {
        $text = filled($this->excerpt) ? $this->excerpt : strip_tags(str_replace('<', ' <', (string) $this->content));

        return Str::limit(trim(preg_replace('/\s+/u', ' ', html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8'))), $limit);
    }

    public function metaTitle(): string
    {
        return $this->meta_title ?: $this->title;
    }

    public function metaDescription(): string
    {
        return $this->meta_description ?: $this->summary(160);
    }
}
