{{-- Blog sidebar: search, categories, recent posts and tags so every page links into the rest of the blog. --}}
<aside class="sbc-blog-sidebar">
    <div class="sbc-blog-widget">
        <form method="GET" action="{{ route('blog.index') }}" role="search">
            <label for="blog-search" class="visually-hidden">Search articles</label>
            <div class="input-group">
                <input type="search" id="blog-search" name="q" class="form-control" placeholder="Search articles…" value="{{ $search ?? '' }}" maxlength="100">
                <button class="btn btn-sbc-primary" type="submit" aria-label="Search"><i class="bi bi-search"></i></button>
            </div>
        </form>
    </div>

    @if($showToc ?? false)
        <div class="sbc-blog-widget sbc-blog-toc" data-blog-toc hidden>
            <h2 class="sbc-blog-widget-title">In this article</h2>
            <ol class="list-unstyled mb-0" data-blog-toc-list></ol>
        </div>
    @endif

    @if($sidebar['categories']->isNotEmpty())
        <div class="sbc-blog-widget">
            <h2 class="sbc-blog-widget-title">Categories</h2>
            <ul class="sbc-blog-cat-list">
                @foreach($sidebar['categories'] as $category)
                    @php($isCurrent = ($activeCategory ?? null)?->is($category) || ($currentPost ?? null)?->blog_category_id === $category->id)
                    <li>
                        <a href="{{ $category->url() }}" @class(['active' => $isCurrent]) @if($isCurrent) aria-current="page" @endif>
                            <span>{{ $category->name }}</span>
                            <span class="sbc-blog-count">{{ $category->posts_count }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($sidebar['recent']->isNotEmpty())
        <div class="sbc-blog-widget">
            <h2 class="sbc-blog-widget-title">Recent articles</h2>
            <ul class="sbc-blog-recent">
                @foreach($sidebar['recent'] as $recent)
                    <li>
                        <a href="{{ $recent->url() }}" class="sbc-blog-recent-item">
                            <span class="sbc-blog-recent-thumb">
                                @if($recent->featuredImageUrl())
                                    <img src="{{ $recent->featuredImageUrl() }}" alt="" loading="lazy">
                                @else
                                    <img src="{{ asset('assets/marketplace/images/sbc-logo-icon.svg') }}" alt="" class="is-logo">
                                @endif
                            </span>
                            <span>
                                <span class="sbc-blog-recent-title">{{ $recent->title }}</span>
                                <span class="sbc-blog-recent-date">{{ $recent->localPublishedAt()->format('M d, Y') }}</span>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($sidebar['tags']->isNotEmpty())
        <div class="sbc-blog-widget">
            <h2 class="sbc-blog-widget-title">Popular tags</h2>
            <div class="sbc-blog-tags">
                @foreach($sidebar['tags'] as $tag)
                    <a href="{{ $tag->url() }}" @class(['sbc-blog-tag', 'active' => (bool) ($activeTag ?? null)?->is($tag)])>#{{ $tag->name }}</a>
                @endforeach
            </div>
        </div>
    @endif

    <div class="sbc-blog-widget sbc-blog-cta">
        <h2 class="h5 fw-bold">Source smarter with SBC</h2>
        <p>Connect with verified Indian manufacturers and get wholesale pricing upfront.</p>
        <div class="d-grid gap-2">
            <a href="{{ route('manufacturers.index') }}" class="btn btn-sbc-accent">Find Manufacturers</a>
            <a href="{{ route('register.manufacturer') }}" class="btn btn-outline-light">Join as Manufacturer</a>
        </div>
    </div>
</aside>
