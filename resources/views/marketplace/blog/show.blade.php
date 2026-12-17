@extends('marketplace.layouts.app')

@php
    $shareUrl = urlencode($post->url());
    $shareTitle = urlencode($post->title);
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'BlogPosting',
        'headline' => \Illuminate\Support\Str::limit($post->title, 110, ''),
        'description' => $post->metaDescription(),
        'datePublished' => $post->published_at->toAtomString(),
        'dateModified' => $post->updated_at->toAtomString(),
        'mainEntityOfPage' => $post->url(),
        'author' => ['@type' => 'Organization', 'name' => 'Seller Buyer Club'],
        'publisher' => [
            '@type' => 'Organization',
            'name' => 'Seller Buyer Club',
            'logo' => ['@type' => 'ImageObject', 'url' => asset('assets/marketplace/images/sbc-logo-icon.svg')],
        ],
    ];
    if ($post->featuredImageUrl()) {
        $schema['image'] = [$post->featuredImageUrl()];
    }
    if ($post->category) {
        $schema['articleSection'] = $post->category->name;
    }
    if ($post->tags->isNotEmpty()) {
        $schema['keywords'] = $post->tags->pluck('name')->implode(', ');
    }
@endphp

@section('title', $post->metaTitle())
@section('meta_description', $post->metaDescription())

@push('meta')
    <link rel="canonical" href="{{ $post->url() }}">
    <meta property="og:type" content="article">
    <meta property="og:title" content="{{ $post->metaTitle() }}">
    <meta property="og:description" content="{{ $post->metaDescription() }}">
    <meta property="og:url" content="{{ $post->url() }}">
    <meta property="og:site_name" content="Seller Buyer Club">
    @if($post->featuredImageUrl())
        <meta property="og:image" content="{{ $post->featuredImageUrl() }}">
        <meta name="twitter:card" content="summary_large_image">
    @endif
    <meta property="article:published_time" content="{{ $post->published_at->toAtomString() }}">
    <meta property="article:modified_time" content="{{ $post->updated_at->toAtomString() }}">
    @if($post->category)
        <meta property="article:section" content="{{ $post->category->name }}">
    @endif
    @foreach($post->tags as $tag)
        <meta property="article:tag" content="{{ $tag->name }}">
    @endforeach
    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush

@push('styles')
    <link href="{{ asset('assets/marketplace/css/pages.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/marketplace/css/blog.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="sbc-blog-progress" aria-hidden="true"><span data-blog-progress></span></div>

    <header class="sbc-page-hero sbc-blog-hero sbc-blog-post-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb sbc-blog-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('blog.index') }}">Blog</a></li>
                    @if($post->category && $post->category->is_active)
                        <li class="breadcrumb-item"><a href="{{ $post->category->url() }}">{{ $post->category->name }}</a></li>
                    @endif
                    <li class="breadcrumb-item active" aria-current="page">{{ \Illuminate\Support\Str::limit($post->title, 50) }}</li>
                </ol>
            </nav>
            <div class="sbc-blog-post-head">
                @if($post->category && $post->category->is_active)
                    <a href="{{ $post->category->url() }}" class="sbc-blog-chip sbc-blog-chip--light" data-aos="fade-up">{{ $post->category->name }}</a>
                @endif
                <h1 data-aos="fade-up" data-aos-delay="60">{{ $post->title }}</h1>
                @if($post->excerpt)
                    <p class="lead" data-aos="fade-up" data-aos-delay="120">{{ $post->excerpt }}</p>
                @endif
                <div class="sbc-blog-meta sbc-blog-meta--light" data-aos="fade-up" data-aos-delay="160">
                    <span><i class="bi bi-person-circle"></i> {{ $post->author?->name ?? 'SBC Team' }}</span>
                    <span><i class="bi bi-calendar3"></i> <time datetime="{{ $post->published_at->toAtomString() }}">{{ $post->localPublishedAt()->format('F d, Y') }}</time></span>
                    <span><i class="bi bi-clock"></i> {{ $post->reading_time }} min read</span>
                </div>
            </div>
        </div>
    </header>

    <div class="sbc-page-body sbc-blog-body pt-0">
        <div class="container">
            <div class="row g-4 g-xl-5">
                <div class="col-lg-8">
                    <article class="sbc-blog-article">
                        @if($post->featuredImageUrl())
                            <figure class="sbc-blog-article-cover">
                                <img src="{{ $post->featuredImageUrl() }}" alt="{{ $post->featured_image_alt ?: $post->title }}">
                            </figure>
                        @endif

                        <div class="sbc-blog-prose" data-blog-content>
                            {!! $post->content !!}
                        </div>

                        <footer class="sbc-blog-article-foot">
                            @if($post->tags->isNotEmpty())
                                <div class="sbc-blog-tags mb-3" aria-label="Tags">
                                    <span class="sbc-blog-foot-label">Tags:</span>
                                    @foreach($post->tags as $tag)
                                        <a href="{{ $tag->url() }}" class="sbc-blog-tag">#{{ $tag->name }}</a>
                                    @endforeach
                                </div>
                            @endif
                            <div class="sbc-blog-share">
                                <span class="sbc-blog-foot-label">Share:</span>
                                <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener" aria-label="Share on LinkedIn"><i class="bi bi-linkedin"></i></a>
                                <a href="https://wa.me/?text={{ $shareTitle }}%20{{ $shareUrl }}" target="_blank" rel="noopener" aria-label="Share on WhatsApp"><i class="bi bi-whatsapp"></i></a>
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener" aria-label="Share on Facebook"><i class="bi bi-facebook"></i></a>
                                <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}" target="_blank" rel="noopener" aria-label="Share on X"><i class="bi bi-twitter-x"></i></a>
                                <button type="button" class="sbc-blog-copy" data-copy-link="{{ $post->url() }}" aria-label="Copy link"><i class="bi bi-link-45deg"></i><span>Copy link</span></button>
                            </div>
                        </footer>
                    </article>

                    @if($adjacent['previous'] || $adjacent['next'])
                        <nav class="sbc-blog-adjacent" aria-label="More articles">
                            @if($adjacent['previous'])
                                <a href="{{ $adjacent['previous']->url() }}" class="sbc-blog-adjacent-link" rel="prev">
                                    <span class="sbc-blog-adjacent-label"><i class="bi bi-arrow-left"></i> Previous article</span>
                                    <span class="sbc-blog-adjacent-title">{{ $adjacent['previous']->title }}</span>
                                </a>
                            @else
                                <span></span>
                            @endif
                            @if($adjacent['next'])
                                <a href="{{ $adjacent['next']->url() }}" class="sbc-blog-adjacent-link text-end" rel="next">
                                    <span class="sbc-blog-adjacent-label">Next article <i class="bi bi-arrow-right"></i></span>
                                    <span class="sbc-blog-adjacent-title">{{ $adjacent['next']->title }}</span>
                                </a>
                            @endif
                        </nav>
                    @endif
                </div>

                <div class="col-lg-4 sbc-blog-aside-col">
                    @include('marketplace.blog._sidebar', ['currentPost' => $post, 'showToc' => true])
                </div>
            </div>

            @if($related->isNotEmpty())
                <section class="sbc-blog-related" aria-labelledby="related-heading">
                    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
                        <div>
                            <span class="section-eyebrow">Keep reading</span>
                            <h2 id="related-heading" class="sbc-blog-section-title">Related articles</h2>
                        </div>
                        @if($post->category && $post->category->is_active)
                            <a href="{{ $post->category->url() }}" class="btn btn-sbc-outline btn-sm">More in {{ $post->category->name }} <i class="bi bi-arrow-right"></i></a>
                        @else
                            <a href="{{ route('blog.index') }}" class="btn btn-sbc-outline btn-sm">All articles <i class="bi bi-arrow-right"></i></a>
                        @endif
                    </div>
                    <div class="row g-4">
                        @foreach($related as $relatedPost)
                            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 80 }}">
                                <x-marketplace.blog-card :post="$relatedPost" class="h-100" />
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/marketplace/js/blog.js') }}" defer></script>
@endpush
