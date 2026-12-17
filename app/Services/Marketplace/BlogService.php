<?php

namespace App\Services\Marketplace;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogTag;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class BlogService
{
    public const PER_PAGE = 8;

    /**
     * @param  array{search?: ?string, category_id?: ?string, tag_id?: ?string, exclude_id?: ?string}  $filters
     */
    public function paginate(array $filters = []): LengthAwarePaginator
    {
        return $this->published()
            ->when(filled($filters['search'] ?? null), function (Builder $query) use ($filters) {
                $term = '%'.addcslashes(trim($filters['search']), '%_\\').'%';
                $query->where(fn ($q) => $q->where('title', 'like', $term)->orWhere('excerpt', 'like', $term)->orWhere('content', 'like', $term));
            })
            ->when(filled($filters['category_id'] ?? null), fn ($q) => $q->where('blog_category_id', $filters['category_id']))
            ->when(filled($filters['tag_id'] ?? null), fn ($q) => $q->whereHas('tags', fn ($t) => $t->whereKey($filters['tag_id'])))
            ->when(filled($filters['exclude_id'] ?? null), fn ($q) => $q->whereKeyNot($filters['exclude_id']))
            ->orderByDesc('published_at')
            ->paginate(self::PER_PAGE)
            ->withQueryString();
    }

    public function featured(): ?BlogPost
    {
        return $this->published()->where('is_featured', true)->orderByDesc('published_at')->first();
    }

    /**
     * @return Collection<int, BlogPost>
     */
    public function latest(int $limit = 3): Collection
    {
        return $this->published()->orderByDesc('published_at')->limit($limit)->get();
    }

    public function findCategory(string $slug): BlogCategory
    {
        return BlogCategory::query()->active()->where('slug', $slug)->firstOrFail();
    }

    public function findTag(string $slug): BlogTag
    {
        return BlogTag::query()->where('slug', $slug)->whereHas('posts', fn ($q) => $q->published())->firstOrFail();
    }

    public function findPost(string $slug): BlogPost
    {
        return $this->published()->with('author:id,name')->where('slug', $slug)->firstOrFail();
    }

    /**
     * Related articles for internal linking: hand-picked posts first, then posts sharing the most
     * tags (same category ranked higher), then the latest posts to fill any remaining slots.
     *
     * @return Collection<int, BlogPost>
     */
    public function related(BlogPost $post, int $limit = 3): Collection
    {
        $related = $post->relatedPosts()->published()->with(['category', 'tags'])->limit($limit)->get();

        if ($related->count() < $limit) {
            $tagIds = $post->tags->pluck('id');
            $exclude = $related->pluck('id')->push($post->id);

            $similar = $this->published()
                ->whereKeyNot($exclude->all())
                ->where(function (Builder $query) use ($post, $tagIds) {
                    $query->whereHas('tags', fn ($t) => $t->whereKey($tagIds->all()))
                        ->when($post->blog_category_id, fn ($q) => $q->orWhere('blog_category_id', $post->blog_category_id));
                })
                ->withCount(['tags as shared_tags_count' => fn ($t) => $t->whereKey($tagIds->all())])
                ->orderByDesc('shared_tags_count')
                ->orderByRaw('CASE WHEN blog_category_id = ? THEN 1 ELSE 0 END DESC', [$post->blog_category_id ?? ''])
                ->orderByDesc('published_at')
                ->limit($limit - $related->count())
                ->get();

            $related = $related->concat($similar);
        }

        if ($related->count() < $limit) {
            $related = $related->concat(
                $this->published()
                    ->whereKeyNot($related->pluck('id')->push($post->id)->all())
                    ->orderByDesc('published_at')
                    ->limit($limit - $related->count())
                    ->get()
            );
        }

        return $related->values();
    }

    /**
     * @return array{previous: ?BlogPost, next: ?BlogPost}
     */
    public function adjacent(BlogPost $post): array
    {
        return [
            'previous' => $this->published()->where('published_at', '<', $post->published_at)->orderByDesc('published_at')->first(),
            'next' => $this->published()->where('published_at', '>', $post->published_at)->orderBy('published_at')->first(),
        ];
    }

    /**
     * @return array{categories: Collection, recent: Collection, tags: Collection}
     */
    public function sidebar(?BlogPost $current = null): array
    {
        return [
            'categories' => BlogCategory::query()
                ->active()
                ->withCount(['posts' => fn ($q) => $q->published()])
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get()
                ->where('posts_count', '>', 0)
                ->values(),
            'recent' => $this->published()
                ->when($current, fn ($q) => $q->whereKeyNot($current->id))
                ->orderByDesc('published_at')
                ->limit(4)
                ->get(),
            'tags' => BlogTag::query()
                ->whereHas('posts', fn ($q) => $q->published())
                ->withCount(['posts' => fn ($q) => $q->published()])
                ->orderByDesc('posts_count')
                ->orderBy('name')
                ->limit(15)
                ->get(),
        ];
    }

    /**
     * Count one view per post per browser session. Done with a plain query so the post's
     * updated_at and activity log are not touched.
     */
    public function recordView(BlogPost $post): void
    {
        $viewed = session()->get('blog_viewed', []);

        if (in_array($post->id, $viewed, true)) {
            return;
        }

        BlogPost::query()->toBase()->where('id', $post->id)->increment('views_count');
        session()->put('blog_viewed', array_slice([...$viewed, $post->id], -100));
    }

    private function published(): Builder
    {
        return BlogPost::query()->published()->with(['category', 'tags']);
    }
}
