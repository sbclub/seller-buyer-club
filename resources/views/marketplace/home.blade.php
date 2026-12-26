{{--
    Home page, "Enterprise Editorial" design (design-references/home-2-enterprise-editorial.html).
    Text and pictures come from $home: staff edit them under Admin > Home Page, and the originals are
    in App\Support\HomePageSections. Every number is counted live and left out while it is zero.
--}}
@extends('marketplace.layouts.app')

@section('title', 'Home')
@section('meta_description', 'Source sports goods in bulk from verified Indian manufacturers through the SBC team.')
@section('body_class', $home['announcement']['is_visible'] ? 'sbc-home' : 'sbc-home sbc-home--no-announce')

@php
    $stats = array_filter([
        ['value' => $platformStats['manufacturers'], 'label' => 'Verified '.Str::plural('manufacturer', $platformStats['manufacturers']), 'url' => route('manufacturers.index')],
        ['value' => $platformStats['products'], 'label' => 'Approved '.Str::plural('product', $platformStats['products']), 'url' => route('products.index')],
        ['value' => $platformStats['categories'], 'label' => Str::plural('Sport', $platformStats['categories']).' with products', 'url' => route('products.index')],
        ['value' => $platformStats['states'], 'label' => Str::plural('State', $platformStats['states']).' with manufacturers', 'url' => route('manufacturers.index')],
    ], fn ($stat) => $stat['value'] > 0);

    // The look of each card belongs to its place in the design, not to its text.
    $audiences = [
        'buyers' => ['tone' => 'teal', 'icons' => ['search', 'box-seam', 'shield-check']],
        'manufacturers' => ['tone' => 'orange', 'icons' => ['patch-check', 'bar-chart-steps', 'inboxes']],
    ];
    $stepLooks = [['search-heart', 'teal'], ['box2-heart', 'orange'], ['clipboard2-data', 'indigo'], ['truck', 'pink']];
    $commitmentLooks = [['patch-check', 'navy'], ['clipboard2-check', 'accent'], ['shield-lock', 'teal']];

    // The first word follows the last one again, so the headline rolls on without a jump.
    $words = $home['hero']['words'];
    $rollingWords = count($words) > 1 ? [...$words, $words[0]] : $words;

    // The top line repeats often enough to fill a wide screen twice, at the same speed for any text.
    $noteWidth = array_sum(array_map(fn ($note) => mb_strlen($note) * 7.2 + 66, $home['announcement']['notes']));
    $noteCopies = (int) ceil(2600 / $noteWidth);

    $sportIcons = ['cricket' => 'trophy', 'football' => 'dribbble', 'gym' => 'heart-pulse', 'yoga' => 'flower1', 'outdoor' => 'tree', 'badminton' => 'record-circle'];
@endphp

@push('styles')
    <script>document.documentElement.classList.add('ed-js');</script>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
    @if($latestPosts->isNotEmpty() && $home['blog']['is_visible'])
        <link href="{{ asset('assets/marketplace/css/blog.css') }}" rel="stylesheet">
    @endif
    <link href="{{ asset('assets/marketplace/css/home.css') }}" rel="stylesheet">
@endpush

@push('scripts')
    {{-- Without the script nothing may stay hidden, so the marker class goes if it cannot load. --}}
    <script src="{{ asset('assets/marketplace/js/home.js') }}" onerror="document.documentElement.classList.remove('ed-js')"></script>
@endpush

{{-- Moving line above the header. It only repeats what the page says, so screen readers skip it. --}}
@if($home['announcement']['is_visible'])
    @section('announcement')
        <div class="ed-announce" aria-hidden="true">
            <div class="ed-announce__track" style="animation-duration: {{ (int) round($noteWidth * $noteCopies / 43) }}s">
                @for($copy = 0; $copy < $noteCopies * 2; $copy++)
                    @foreach($home['announcement']['notes'] as $note)
                        <span>{{ $note }}</span>
                    @endforeach
                @endfor
            </div>
        </div>
    @endsection
@endif

@section('content')
    {{-- Hero --}}
    <section class="ed-hero">
        <div class="container">
            <div>
                @if($home['hero']['pill'])
                    <a href="{{ route('quote.create') }}" class="ed-pill" data-reveal>@if($home['hero']['badge'])<b>{{ $home['hero']['badge'] }}</b> @endif{{ $home['hero']['pill'] }}</a>
                @endif
                <h1 data-reveal style="--d:80ms">
                    <span class="visually-hidden">{{ $home['hero']['heading_start'] }} {{ $words[0] }} {{ str_replace(['*', "\n"], ['', ' '], $home['hero']['heading_end']) }}</span>
                    <span aria-hidden="true">{{ $home['hero']['heading_start'] }} <span class="ed-slot" style="--ed-word: {{ max(array_map('mb_strlen', $words)) }}"><span class="ed-slot__inner" data-slot>@foreach($rollingWords as $word)<span>{{ $word }}</span>@endforeach</span></span><br>{{ accent_text($home['hero']['heading_end']) }}</span>
                </h1>
                <p class="ed-lead" data-reveal style="--d:160ms">{{ $home['hero']['lead'] }}</p>

                <form action="{{ route('products.index') }}" method="GET" class="ed-search" role="search" data-reveal style="--d:220ms">
                    <select name="category_id" aria-label="Sport">
                        <option value="">All sports</option>
                        @foreach($popularCategories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    <input type="search" name="search" aria-label="Search sports goods" placeholder="Search sports goods">
                    <button type="submit" aria-label="Search"><i class="bi bi-search" aria-hidden="true"></i></button>
                </form>

                <div class="ed-actions" data-reveal style="--d:280ms">
                    <a href="{{ route('quote.create') }}" class="ed-btn ed-btn--accent">{{ $home['hero']['button'] }} <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                    @guest
                        <a href="{{ route('register.manufacturer') }}" class="ed-btn ed-btn--line">{{ $home['hero']['button_guest'] }}</a>
                    @else
                        <a href="{{ route('products.index') }}" class="ed-btn ed-btn--line">Browse products</a>
                    @endguest
                </div>

                <div class="ed-proof" data-reveal style="--d:340ms">
                    <div class="ed-proof__icons" aria-hidden="true">
                        <span class="ed-solid--navy"><i class="bi bi-trophy"></i></span><span class="ed-solid--accent"><i class="bi bi-dribbble"></i></span><span class="ed-solid--teal"><i class="bi bi-heart-pulse"></i></span><span class="ed-solid--violet"><i class="bi bi-flower1"></i></span>
                    </div>
                    @if($platformStats['products'] > 0)
                        <p><b>{{ number_format($platformStats['products']) }} approved {{ Str::plural('product', $platformStats['products']) }}</b> from {{ number_format($platformStats['manufacturers']) }} verified {{ Str::plural('manufacturer', $platformStats['manufacturers']) }}.<br>Each one checked by SBC staff before it is listed.</p>
                    @else
                        <p><b>New manufacturers are being verified.</b><br>Send a request now and the SBC team will source it.</p>
                    @endif
                </div>
            </div>

            <div class="ed-visual" data-hero-visual>
                <div class="ed-visual__frame"><img src="{{ $home['hero']['image_url'] }}" alt="{{ $home['hero']['image_alt'] }}" @class(['is-photo' => $home['hero']['has_own_image']]) data-hero-photo></div>
                <div class="ed-chip ed-chip--1" data-depth="18"><span class="ed-ic ed-tone--teal"><i class="bi bi-patch-check-fill" aria-hidden="true"></i></span><span>{{ $home['hero']['label_top_title'] }}<small>{{ $home['hero']['label_top_text'] }}</small></span></div>
                @if($priceExample)
                    <a href="{{ route('products.show', $priceExample['product']) }}" class="ed-chip ed-chip--2" data-depth="-24"><span class="ed-ic ed-tone--orange"><i class="bi bi-graph-down-arrow" aria-hidden="true"></i></span><span>{{ $priceExample['price'] }} / unit<small>{{ Str::limit($priceExample['product']->name, 26) }}<br>{{ number_format($priceExample['quantity']) }}+ units @if($priceExample['saving'] > 0)· save {{ $priceExample['saving'] }}%@endif</small></span></a>
                @else
                    <div class="ed-chip ed-chip--2" data-depth="-24"><span class="ed-ic ed-tone--orange"><i class="bi bi-graph-down-arrow" aria-hidden="true"></i></span><span>Volume pricing<small>Lower unit price for larger orders</small></span></div>
                @endif
                <div class="ed-chip ed-chip--3" data-depth="14"><span class="ed-ic ed-tone--indigo"><i class="bi bi-clipboard2-check" aria-hidden="true"></i></span><span>{{ $home['hero']['label_bottom_title'] }}<small>{{ $home['hero']['label_bottom_text'] }}</small></span></div>
            </div>
        </div>
    </section>

    {{-- Statement: the words darken as the page scrolls --}}
    @if($home['statement']['is_visible'])
        <section class="ed-statement" aria-label="Our promise">
            <div class="container">
                <span class="ed-kicker" data-reveal>{{ $home['statement']['kicker'] }}</span>
                <p data-statement>{{ accent_text(str_replace("\n", ' ', $home['statement']['text']), 'mark') }}</p>
            </div>
        </section>
    @endif

    {{-- Buyers / manufacturers --}}
    @if($home['audiences']['is_visible'])
        <section class="ed-section ed-section--flush-top" id="solutions">
            <div class="container">
                <span class="ed-kicker" data-reveal>{{ $home['audiences']['kicker'] }}</span>
                <h2 class="ed-h2" data-reveal style="--d:80ms">{{ accent_text($home['audiences']['heading']) }}</h2>
                <div class="ed-switch" role="tablist" aria-label="Who are you?" data-tabs data-active="0" data-reveal style="--d:160ms">
                    <span class="ed-switch__pill" aria-hidden="true"></span>
                    @foreach($audiences as $key => $audience)
                        <button type="button" role="tab" id="tab-{{ $key }}" aria-controls="panel-{{ $key }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}">{{ $home['audiences'][$key.'_label'] }}</button>
                    @endforeach
                </div>
                <div class="ed-audience">
                    @foreach($audiences as $key => $audience)
                        <div @class(['ed-panel', 'ed-panel--'.$key, 'is-active' => $loop->first]) role="tabpanel" id="panel-{{ $key }}" aria-labelledby="tab-{{ $key }}">
                            @foreach($home['audiences'][$key] as $feature)
                                <article class="ed-feature">
                                    <div class="ed-ic ed-ic--lg ed-tone--{{ $audience['tone'] }}"><i class="bi bi-{{ $audience['icons'][$loop->index] }}" aria-hidden="true"></i></div>
                                    <h3>{{ $feature['title'] }}</h3>
                                    <p>{{ $feature['text'] }}</p>
                                </article>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Process: cards that stack while scrolling --}}
    @if($home['process']['is_visible'])
        <section class="ed-section ed-section--tight-top" id="process">
            <div class="container ed-stack-wrap">
                <div class="ed-stack-intro">
                    <span class="ed-kicker" data-reveal>{{ $home['process']['kicker'] }}</span>
                    <h2 class="ed-h2" data-reveal style="--d:80ms">{{ accent_text($home['process']['heading']) }}</h2>
                    <p class="ed-lead" data-reveal style="--d:160ms">{{ $home['process']['lead'] }}</p>
                </div>
                <div>
                    @foreach($home['process']['steps'] as $step)
                        @php([$icon, $tone] = $stepLooks[$loop->index])
                        <article class="ed-stack-card" style="--i:{{ $loop->index }}" data-stack-card>
                            <div>
                                <span class="ed-stack-card__num" aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }}</span>
                                <h3>{{ $step['title'] }}</h3>
                                <p>{{ $step['text'] }}</p>
                                <ul>@foreach(array_filter([$step['tag_1'], $step['tag_2']]) as $tag)<li>{{ $tag }}</li>@endforeach</ul>
                            </div>
                            <div class="ed-stack-card__art ed-tone--{{ $tone }}" aria-hidden="true"><i class="bi bi-{{ $icon }}"></i></div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Network map with live counts --}}
    @if($home['network']['is_visible'])
        <section class="ed-section ed-network" id="network">
            <div class="container">
                <div>
                    <span class="ed-kicker ed-kicker--on-dark" data-reveal>{{ $home['network']['kicker'] }}</span>
                    <h2 class="ed-h2" data-reveal style="--d:80ms">{{ accent_text($home['network']['heading']) }}</h2>
                    <p class="ed-lead" data-reveal style="--d:160ms">{{ $home['network']['lead'] }}</p>
                    @if($stats)
                        <div class="ed-stats" data-reveal style="--d:240ms">
                            @foreach($stats as $stat)
                                <a href="{{ $stat['url'] }}"><b data-count="{{ $stat['value'] }}">{{ number_format($stat['value']) }}</b><span>{{ $stat['label'] }}</span></a>
                            @endforeach
                        </div>
                    @endif
                </div>
                <div data-reveal data-map style="--d:120ms">
                    @include('marketplace.partials.trade-map')
                </div>
            </div>
        </section>
    @endif

    {{-- Sports: moves sideways while the page scrolls on large screens, swipes on small ones --}}
    @if($popularCategories->isNotEmpty() && $home['sports']['is_visible'])
        <section class="ed-rail" id="sports" aria-labelledby="sports-heading" data-rail>
            <div class="ed-rail__sticky">
                <div class="container">
                    <span class="ed-kicker">{{ $home['sports']['kicker'] }}</span>
                    <h2 class="ed-h2 mb-0" id="sports-heading">{{ accent_text($home['sports']['heading']) }}</h2>
                </div>
                <div class="ed-rail__track" data-rail-track>
                    @foreach($popularCategories as $category)
                        @php($listed = $category->public_products_count > 0)
                        <a href="{{ $listed ? route('products.index', ['category_id' => $category->id]) : route('quote.create', ['category_id' => $category->id]) }}" class="ed-rail-card ed-rail-card--{{ $loop->index % 6 }}">
                            <span class="ed-rail-card__count">{{ $listed ? number_format($category->public_products_count).' '.Str::plural('product', $category->public_products_count) : 'Sourced on request' }}</span>
                            <div>
                                <h3>{{ $category->name }}</h3>
                                @if($category->description)<p>{{ Str::limit($category->description, 90) }}</p>@endif
                            </div>
                            <span class="ed-rail-card__go">{{ $listed ? 'Explore' : 'Request a quote' }} <i class="bi bi-arrow-up-right" aria-hidden="true"></i></span>
                            <i class="bi bi-{{ $sportIcons[$category->slug] ?? 'grid' }} ed-rail-card__icon" aria-hidden="true"></i>
                        </a>
                    @endforeach
                </div>
                <div class="ed-rail__progress" aria-hidden="true"><i data-rail-progress></i></div>
            </div>
        </section>
    @endif

    {{-- Live products --}}
    @if($home['products']['is_visible'])
        <section class="ed-section" id="products">
            <div class="container">
                <div class="ed-head">
                    <div>
                        <span class="ed-kicker" data-reveal>{{ $home['products']['kicker'] }}</span>
                        <h2 class="ed-h2" data-reveal style="--d:80ms">{{ accent_text($home['products']['heading']) }}</h2>
                        @if($latestProducts->isNotEmpty() && $home['products']['lead'])<p class="ed-lead" data-reveal style="--d:160ms">{{ $home['products']['lead'] }}</p>@endif
                    </div>
                    @if($latestProducts->isNotEmpty())
                        <a href="{{ route('products.index') }}" class="ed-btn ed-btn--line">See all products <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                    @endif
                </div>
                @if($latestProducts->isEmpty())
                    <x-marketplace.sourcing-request title="Looking for something specific?" text="New listings are being checked. Tell SBC what you need and the team will source it." />
                @else
                    <div class="row g-4">
                        @foreach($latestProducts as $product)
                            <div class="col-sm-6 col-lg-4 col-xl-3" data-reveal style="--d:{{ ($loop->index % 4) * 70 }}ms">
                                @include('marketplace.components.product-card', ['product' => $product])
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    @endif

    {{-- Live manufacturers --}}
    @if($home['manufacturers']['is_visible'])
        <section class="ed-section ed-section--flush-top" id="manufacturers">
            <div class="container">
                <div class="ed-head">
                    <div>
                        <span class="ed-kicker" data-reveal>{{ $home['manufacturers']['kicker'] }}</span>
                        <h2 class="ed-h2" data-reveal style="--d:80ms">{{ accent_text($home['manufacturers']['heading']) }}</h2>
                        @if($featuredManufacturers->isNotEmpty() && $home['manufacturers']['lead'])<p class="ed-lead" data-reveal style="--d:160ms">{{ $home['manufacturers']['lead'] }}</p>@endif
                    </div>
                    @if($featuredManufacturers->isNotEmpty())
                        <a href="{{ route('manufacturers.index') }}" class="ed-btn ed-btn--line">See all manufacturers <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                    @endif
                </div>
                @if($featuredManufacturers->isEmpty())
                    <x-marketplace.sourcing-request title="New manufacturers are being verified" text="You do not have to wait. Tell SBC what you need and the team will source it." />
                @else
                    <div class="sbc-mfg-featured-grid">
                        @foreach($featuredManufacturers as $manufacturer)
                            <div class="sbc-mfg-featured-grid__item" data-reveal style="--d:{{ ($loop->index % 2) * 80 }}ms">
                                @include('marketplace.components.manufacturer-featured-row', ['manufacturer' => $manufacturer])
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    @endif

    {{-- What SBC commits to. The design has customer quotes here; staff can enter those once real ones exist. --}}
    @if($home['commitments']['is_visible'])
        <section class="ed-section ed-section--flush-top" aria-labelledby="commitments-heading">
            <div class="container">
                <span class="ed-kicker" id="commitments-heading">{{ $home['commitments']['kicker'] }}</span>
                <div class="ed-quotes">
                    <div class="ed-quote-stage">
                        @foreach($home['commitments']['items'] as $commitment)
                            @php([$icon, $tone] = $commitmentLooks[$loop->index])
                            <div @class(['ed-quote', 'is-active' => $loop->first]) role="tabpanel" id="commitment-{{ $loop->index }}" aria-labelledby="commitment-tab-{{ $loop->index }}">
                                <p>{{ $commitment['text'] }}</p>
                                <div class="ed-quote__source"><span class="ed-quote__mark ed-solid--{{ $tone }}"><i class="bi bi-{{ $icon }}" aria-hidden="true"></i></span><span><b>{{ $commitment['tab'] }}</b>@if($commitment['link_label'] && $commitment['link_page'])<a href="{{ route($commitment['link_page']) }}">{{ $commitment['link_label'] }}</a>@else{{ $commitment['hint'] }}@endif</span></div>
                            </div>
                        @endforeach
                    </div>
                    <div class="ed-quote-tabs" role="tablist" aria-labelledby="commitments-heading" data-tabs data-advance="6000">
                        @foreach($home['commitments']['items'] as $commitment)
                            <button class="ed-quote-tab" role="tab" type="button" id="commitment-tab-{{ $loop->index }}" aria-controls="commitment-{{ $loop->index }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}"><b>{{ $commitment['tab'] }}</b><span>{{ $commitment['hint'] }}</span><i class="ed-quote-tab__bar" aria-hidden="true"></i></button>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Latest from the blog (only once articles are published) --}}
    @if($latestPosts->isNotEmpty() && $home['blog']['is_visible'])
        <section class="ed-section ed-section--flush-top">
            <div class="container">
                <div class="ed-head">
                    <div>
                        <span class="ed-kicker" data-reveal>{{ $home['blog']['kicker'] }}</span>
                        <h2 class="ed-h2" data-reveal style="--d:80ms">{{ accent_text($home['blog']['heading']) }}</h2>
                    </div>
                    <a href="{{ route('blog.index') }}" class="ed-btn ed-btn--line">Read the Blog <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                </div>
                <div class="row g-4">
                    @foreach($latestPosts as $latestPost)
                        <div class="col-md-6 col-lg-4" data-reveal style="--d:{{ $loop->index * 80 }}ms">
                            <x-marketplace.blog-card :post="$latestPost" class="h-100" />
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- FAQ: short answers, with a link to the full page --}}
    @if($home['faq']['is_visible'])
        <section class="ed-section ed-section--flush-top" id="faq">
            <div class="container">
                <div class="text-center">
                    <span class="ed-kicker" data-reveal>{{ $home['faq']['kicker'] }}</span>
                    <h2 class="ed-h2" data-reveal style="--d:80ms">{{ accent_text($home['faq']['heading']) }}</h2>
                </div>
                <div class="ed-faq" data-faq>
                    @foreach($home['faq']['items'] as $item)
                        <div @class(['ed-faq__item', 'is-open' => $loop->first])>
                            <h3><button type="button" aria-expanded="{{ $loop->first ? 'true' : 'false' }}" aria-controls="faq-{{ $loop->index }}">{{ $item['question'] }}<span class="ed-faq__plus" aria-hidden="true"><i class="bi bi-plus-lg"></i></span></button></h3>
                            <div class="ed-faq__body" id="faq-{{ $loop->index }}"><div><p>{!! nl2br(e($item['answer'])) !!}</p></div></div>
                        </div>
                    @endforeach
                </div>
                <p class="text-center mt-4 mb-0"><a href="{{ route('pages.faq') }}" class="ed-link">Read all questions</a></p>
            </div>
        </section>
    @endif

    {{-- Call to action --}}
    @if($home['banner']['is_visible'])
        <section class="ed-section ed-section--flush-top">
            <div class="container">
                <div class="ed-cta" data-cta data-reveal>
                    <img src="{{ $home['banner']['image_url'] }}" alt="" loading="lazy">
                    <div class="ed-cta__inner">
                        <span class="ed-kicker ed-kicker--on-dark">{{ $home['banner']['kicker'] }}</span>
                        <h2 class="ed-h2">{{ accent_text($home['banner']['heading']) }}</h2>
                        <p>{{ $home['banner']['text'] }}</p>
                        <div class="ed-actions">
                            <a href="{{ route('quote.create') }}" class="ed-btn ed-btn--accent">{{ $home['banner']['button'] }} <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                            @guest<a href="{{ route('register.manufacturer') }}" class="ed-btn ed-btn--line">{{ $home['banner']['button_guest'] }}</a>@endguest
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif
@endsection
