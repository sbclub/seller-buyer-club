<?php

namespace App\Services\Admin;

use App\Enums\BlogPostStatus;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogTag;
use App\Models\User;
use App\Services\Blog\BlogContentSanitizer;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BlogPostService
{
    private const SORTABLE = ['title', 'published_at', 'views_count', 'created_at'];

    public function __construct(private readonly BlogContentSanitizer $sanitizer) {}

    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = BlogPost::query()->with(['category', 'author']);

        if ($search = trim((string) ($filters['search'] ?? ''))) {
            $query->where(fn ($q) => $q->where('title', 'like', "%{$search}%")
                ->orWhere('slug', 'like', "%{$search}%")
                ->orWhere('excerpt', 'like', "%{$search}%"));
        }

        match ($filters['status'] ?? null) {
            'draft' => $query->where('status', BlogPostStatus::Draft),
            'published' => $query->published(),
            'scheduled' => $query->where('status', BlogPostStatus::Published)->where('published_at', '>', now()),
            default => null,
        };

        if (filled($filters['blog_category_id'] ?? null)) {
            $query->where('blog_category_id', $filters['blog_category_id']);
        }

        if (($filters['is_featured'] ?? '') !== '' && isset($filters['is_featured'])) {
            $query->where('is_featured', $filters['is_featured'] === '1');
        }

        $sortBy = in_array($filters['sort_by'] ?? null, self::SORTABLE, true) ? $filters['sort_by'] : 'created_at';
        $sortDir = ($filters['sort_dir'] ?? 'desc') === 'asc' ? 'asc' : 'desc';

        return $query->orderBy($sortBy, $sortDir)->paginate($perPage)->withQueryString();
    }

    public function create(array $data, ?User $author): BlogPost
    {
        $post = new BlogPost;
        $post->author_id = $author?->id;

        return $this->persist($post, $data);
    }

    public function update(BlogPost $post, array $data): BlogPost
    {
        return $this->persist($post, $data);
    }

    public function delete(BlogPost $post): void
    {
        // Soft delete: the image is kept so the post can be restored from the database if needed.
        $post->delete();
    }

    /**
     * @return Collection<int, BlogCategory>
     */
    public function categoryOptions(): Collection
    {
        return BlogCategory::query()->orderBy('sort_order')->orderBy('name')->get(['id', 'name', 'is_active']);
    }

    /**
     * Most used tags, offered as one-click suggestions in the post form.
     *
     * @return Collection<int, string>
     */
    public function tagSuggestions(int $limit = 15): Collection
    {
        return BlogTag::query()->withCount('posts')->orderByDesc('posts_count')->orderBy('name')->limit($limit)->pluck('name');
    }

    /**
     * Other posts the editor can link to (related posts and in-article links).
     *
     * @return Collection<int, array{id: string, title: string, url: string, live: bool}>
     */
    public function linkablePosts(?BlogPost $exclude = null): Collection
    {
        return BlogPost::query()
            ->when($exclude?->exists, fn ($q) => $q->whereKeyNot($exclude->id))
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->get(['id', 'title', 'slug', 'status', 'published_at'])
            ->map(fn (BlogPost $post) => [
                'id' => $post->id,
                'title' => $post->title,
                'url' => route('blog.show', $post->slug, false),
                'live' => $post->isLive(),
            ]);
    }

    private function persist(BlogPost $post, array $data): BlogPost
    {
        $storedImage = null;

        try {
            return DB::transaction(function () use ($post, $data, &$storedImage) {
                $content = $this->sanitizer->clean($data['content']);
                $status = BlogPostStatus::from($data['status']);

                $post->fill([
                    'blog_category_id' => $data['blog_category_id'] ?? null,
                    'title' => trim($data['title']),
                    'slug' => $this->uniqueSlug($data['slug'] ?? null, $data['title'], $post->exists ? $post->id : null),
                    'excerpt' => filled($data['excerpt'] ?? null) ? trim($data['excerpt']) : null,
                    'content' => $content,
                    'status' => $status,
                    'published_at' => $this->publishedAt($status, $data['published_at'] ?? null, $post),
                    'is_featured' => (bool) ($data['is_featured'] ?? false),
                    'reading_time' => $this->sanitizer->readingTime($content),
                    'featured_image_alt' => $data['featured_image_alt'] ?? null,
                    'meta_title' => $data['meta_title'] ?? null,
                    'meta_description' => $data['meta_description'] ?? null,
                ]);

                $oldImage = $post->featured_image;

                if (($data['featured_image'] ?? null) instanceof UploadedFile) {
                    $storedImage = $data['featured_image']->store('blog', 'public')
                        ?: throw new \RuntimeException('Unable to store the featured image.');
                    $post->featured_image = $storedImage;
                } elseif (! empty($data['remove_featured_image'])) {
                    $post->featured_image = null;
                }

                $post->save();

                $this->syncTags($post, $data['tags'] ?? null);
                $this->syncRelated($post, $data['related_post_ids'] ?? []);

                if ($oldImage && $oldImage !== $post->featured_image) {
                    DB::afterCommit(fn () => Storage::disk('public')->delete($oldImage));
                }

                return $post->refresh();
            });
        } catch (\Throwable $exception) {
            // Don't leave an orphaned upload behind when the save fails.
            if ($storedImage) {
                Storage::disk('public')->delete($storedImage);
            }

            throw $exception;
        }
    }

    private function publishedAt(BlogPostStatus $status, ?string $requested, BlogPost $post): ?Carbon
    {
        if (filled($requested)) {
            // The form shows local time (config app.display_timezone); store UTC.
            return Carbon::parse($requested, config('app.display_timezone'))->utc();
        }

        // Publishing without a date means "now"; keep the original date when re-saving a published post.
        if ($status === BlogPostStatus::Published) {
            return $post->published_at ?? now();
        }

        return null;
    }

    private function uniqueSlug(?string $slug, string $title, ?string $ignoreId): string
    {
        $base = Str::slug($slug ?: $title) ?: 'post-'.Str::lower(Str::random(6));
        $candidate = $base;
        $counter = 2;

        while (BlogPost::withTrashed()->where('slug', $candidate)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $candidate = "{$base}-{$counter}";
            $counter++;
        }

        return $candidate;
    }

    private function syncTags(BlogPost $post, ?string $tags): void
    {
        $names = collect(explode(',', (string) $tags))
            ->map(fn ($name) => trim(preg_replace('/\s+/u', ' ', $name)))
            ->filter(fn ($name) => $name !== '' && Str::slug($name) !== '')
            ->map(fn ($name) => Str::limit($name, 50, ''))
            ->unique(fn ($name) => Str::slug($name))
            ->take(20);

        $ids = $names->map(fn ($name) => BlogTag::firstOrCreate(['slug' => Str::slug($name)], ['name' => $name])->id);

        $post->tags()->sync($ids->all());
    }

    /**
     * @param  list<string>  $ids
     */
    private function syncRelated(BlogPost $post, array $ids): void
    {
        $sync = collect($ids)
            ->reject(fn ($id) => $id === $post->id)
            ->unique()
            ->values()
            ->mapWithKeys(fn ($id, $index) => [$id => ['sort_order' => $index]]);

        $post->relatedPosts()->sync($sync->all());
    }
}
