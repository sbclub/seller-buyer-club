@props(['post', 'headingLevel' => 'h3'])
{{-- One article card. The whole card is clickable through the title link; the category link sits above it. --}}
<article {{ $attributes->class(['sbc-blog-card']) }}>
    <div class="sbc-blog-card-media">
        @if($post->featuredImageUrl())
            <img src="{{ $post->featuredImageUrl() }}" alt="{{ $post->featured_image_alt ?: $post->title }}" loading="lazy">
        @else
            <div class="sbc-blog-placeholder" aria-hidden="true">
                <img src="{{ asset('assets/marketplace/images/sbc-logo-icon.svg') }}" alt="">
            </div>
        @endif
    </div>
    <div class="sbc-blog-card-body">
        @if($post->category && $post->category->is_active)
            <a href="{{ $post->category->url() }}" class="sbc-blog-chip">{{ $post->category->name }}</a>
        @endif
        <{{ $headingLevel }} class="sbc-blog-card-title">
            <a href="{{ $post->url() }}" class="stretched-link">{{ $post->title }}</a>
        </{{ $headingLevel }}>
        <p class="sbc-blog-card-text">{{ $post->summary(140) }}</p>
        <div class="sbc-blog-meta">
            <span><i class="bi bi-calendar3"></i> <time datetime="{{ $post->published_at->toAtomString() }}">{{ $post->localPublishedAt()->format('M d, Y') }}</time></span>
            <span><i class="bi bi-clock"></i> {{ $post->reading_time }} min read</span>
        </div>
    </div>
</article>
