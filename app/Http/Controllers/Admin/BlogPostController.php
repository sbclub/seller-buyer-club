<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BlogPostStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BlogPostIndexRequest;
use App\Http\Requests\Admin\BlogPostStoreRequest;
use App\Http\Requests\Admin\BlogPostUpdateRequest;
use App\Models\BlogPost;
use App\Services\Admin\BlogPostService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Spatie\Activitylog\Models\Activity;
use Throwable;

class BlogPostController extends Controller
{
    public function __construct(private readonly BlogPostService $service) {}

    public function index(BlogPostIndexRequest $request): View
    {
        $filters = $request->validated();

        return view('admin.blog-posts.index', [
            'posts' => $this->service->paginate($filters, (int) ($filters['per_page'] ?? 15)),
            'categories' => $this->service->categoryOptions(),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', BlogPost::class);

        return view('admin.blog-posts.create', $this->formData(new BlogPost(['status' => BlogPostStatus::Draft])));
    }

    public function store(BlogPostStoreRequest $request): RedirectResponse
    {
        try {
            $post = $this->service->create($request->validated(), $request->user());
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            return $this->failedSave($exception);
        }

        return redirect()->route('admin.blog-posts.edit', $post)->with('status', $this->savedMessage($post, 'created'));
    }

    public function show(BlogPost $blogPost): View
    {
        $this->authorize('view', $blogPost);

        $blogPost->load(['category', 'author', 'tags', 'relatedPosts']);

        return view('admin.blog-posts.show', [
            'post' => $blogPost,
            'activities' => Activity::forSubject($blogPost)->with('causer')->latest()->limit(15)->get(),
        ]);
    }

    public function edit(BlogPost $blogPost): View
    {
        $this->authorize('update', $blogPost);

        return view('admin.blog-posts.edit', $this->formData($blogPost->load(['tags', 'relatedPosts'])));
    }

    public function update(BlogPostUpdateRequest $request, BlogPost $blogPost): RedirectResponse
    {
        try {
            $post = $this->service->update($blogPost, $request->validated());
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            return $this->failedSave($exception);
        }

        return redirect()->route('admin.blog-posts.edit', $post)->with('status', $this->savedMessage($post, 'updated'));
    }

    public function destroy(BlogPost $blogPost): RedirectResponse
    {
        $this->authorize('delete', $blogPost);
        $this->service->delete($blogPost);

        return redirect()->route('admin.blog-posts.index')->with('status', "“{$blogPost->title}” was deleted.");
    }

    private function formData(BlogPost $post): array
    {
        return [
            'post' => $post,
            'categories' => $this->service->categoryOptions(),
            'tagSuggestions' => $this->service->tagSuggestions(),
            'linkablePosts' => $this->service->linkablePosts($post),
            'maxRelated' => BlogPostStoreRequest::MAX_RELATED,
        ];
    }

    private function savedMessage(BlogPost $post, string $action): string
    {
        return match (true) {
            $post->isScheduled() => "Post {$action}. It will go live on {$post->localPublishedAt()->format('M d, Y \a\t h:i A T')}.",
            $post->isLive() => "Post {$action} and published on the blog.",
            default => "Post {$action} as a draft. It is not visible on the website yet.",
        };
    }

    private function failedSave(Throwable $exception): RedirectResponse
    {
        report($exception);

        return back()
            ->withInput()
            ->withErrors(['form' => 'The post could not be saved because of a server error. Your changes are still in the form — please try again. If you attached an image, select it again.']);
    }
}
