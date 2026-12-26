@extends('marketplace.layouts.app')

@php
    $pageTitle = $activeCategory?->meta_title ?: ($activeCategory ? $activeCategory->name.' Articles' : ($activeTag ? 'Articles tagged '.$activeTag->name : 'Blog'));
    $pageDescription = $activeCategory?->meta_description ?: \Illuminate\Support\Str::limit(strip_tags($intro), 160);
    $canonical = $activeCategory?->url() ?? $activeTag?->url() ?? route('blog.index');
    if ($posts->currentPage() > 1) {
        $canonical .= '?page='.$posts->currentPage();
    }
@endphp

@section('title', $search ? 'Search: '.$search : $pageTitle)
@section('meta_description', $pageDescription)

@push('meta')
    <link rel="canonical" href="{{ $canonical }}">
    @if($search)
        <meta name="robots" content="noindex, follow">
    @endif
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $pageTitle }} - Seller Buyer Club">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ $canonical }}">
@endpush

@push('styles')
    <link href="{{ asset('assets/marketplace/css/pages.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/marketplace/css/blog.css') }}" rel="stylesheet">
@endpush

@section('content')
    <section class="sbc-page-hero sbc-blog-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb sbc-blog-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    @if($activeCategory || $activeTag || $search)
                        <li class="breadcrumb-item"><a href="{{ route('blog.index') }}">Blog</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $activeCategory?->name ?? ($activeTag ? '#'.$activeTag->name : 'Search') }}</li>
                    @else
                        <li class="breadcrumb-item active" aria-current="page">Blog</li>
                    @endif
                </ol>
            </nav>
            <p class="sbc-page-kicker" data-aos="fade-up">{{ $activeCategory ? 'Category' : ($activeTag ? 'Tag' : 'Blog') }}</p>
            <h1 data-aos="fade-up" data-aos-delay="60">{{ $heading }}</h1>
            <p class="lead" data-aos="fade-up" data-aos-delay="120">{{ $intro }}</p>
        </div>
    </section>

    @if($sidebar['categories']->isNotEmpty())
        <nav class="sbc-blog-catbar" aria-label="Blog categories">
            <div class="container">
                <div class="sbc-blog-catbar-scroll">
                    <a href="{{ route('blog.index') }}" @class(['active' => ! $activeCategory && ! $activeTag && ! $search])>All articles</a>
                    @foreach($sidebar['categories'] as $category)
                        <a href="{{ $category->url() }}" @class(['active' => $activeCategory?->is($category)])>{{ $category->name }}</a>
                    @endforeach
                </div>
            </div>
        </nav>
    @endif

    <div class="sbc-page-body sbc-blog-body">
        <div class="container">
            <div class="row g-4 g-xl-5">
                <div class="col-lg-8">
                    @if($featured)
                        <article class="sbc-blog-featured mb-4" data-aos="fade-up">
                            <div class="sbc-blog-featured-media">
                                @if($featured->featuredImageUrl())
                                    <img src="{{ $featured->featuredImageUrl() }}" alt="{{ $featured->featured_image_alt ?: $featured->title }}">
                                @else
                                    <div class="sbc-blog-placeholder" aria-hidden="true"><img src="{{ asset('assets/marketplace/images/sbc-logo-icon.svg') }}" alt=""></div>
                                @endif
                                <span class="sbc-blog-featured-badge"><i class="bi bi-star-fill"></i> Featured</span>
                            </div>
                            <div class="sbc-blog-featured-body">
                                @if($featured->category && $featured->category->is_active)
                                    <a href="{{ $featured->category->url() }}" class="sbc-blog-chip">{{ $featured->category->name }}</a>
                                @endif
                                <h2 class="sbc-blog-featured-title"><a href="{{ $featured->url() }}" class="stretched-link">{{ $featured->title }}</a></h2>
                                <p class="sbc-blog-card-text">{{ $featured->summary(220) }}</p>
                                <div class="sbc-blog-meta">
                                    <span><i class="bi bi-calendar3"></i> {{ $featured->localPublishedAt()->format('M d, Y') }}</span>
                                    <span><i class="bi bi-clock"></i> {{ $featured->reading_time }} min read</span>
                                    <span class="sbc-blog-readmore">Read article <i class="bi bi-arrow-right"></i></span>
                                </div>
                            </div>
                        </article>
                    @endif

                    @if($posts->isEmpty() && ! $featured)
                        <div class="sbc-blog-empty" data-aos="fade-up">
                            <i class="bi bi-journal-text"></i>
                            @if($search)
                                <h2>No articles match “{{ $search }}”</h2>
                                <p>Try a different word, or browse the categories.</p>
                            @else
                                <h2>No articles here yet</h2>
                                <p>New guides and market updates are on the way.</p>
                            @endif
                            @if($search || $activeCategory || $activeTag)
                                <a href="{{ route('blog.index') }}" class="btn btn-sbc-primary mt-2">View all articles</a>
                            @else
                                <a href="{{ route('products.index') }}" class="btn btn-sbc-primary mt-2">Browse sports goods</a>
                            @endif
                        </div>
                    @else
                        <div class="row g-4">
                            @foreach($posts as $listedPost)
                                <div class="col-md-6" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 2) * 80 }}">
                                    <x-marketplace.blog-card :post="$listedPost" class="h-100" />
                                </div>
                            @endforeach
                        </div>
                        <x-pagination.footer :paginator="$posts" class="mt-4" />
                    @endif
                </div>

                <div class="col-lg-4">
                    @include('marketplace.blog._sidebar', ['currentPost' => null])
                </div>
            </div>
        </div>
    </div>
@endsection
