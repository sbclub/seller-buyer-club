{{--
    Home page, "Enterprise Editorial" design (design-references/home-2-enterprise-editorial.html).
    Every number here is counted live and left out while it is zero. Every promise matches the policy pages.
--}}
@extends('marketplace.layouts.app')

@section('title', 'Home')
@section('meta_description', 'Source sports goods in bulk from verified Indian manufacturers through the SBC team.')
@section('body_class', 'sbc-home')

@php
    $returnHours = config('sbc.returns.report_window_hours');

    $stats = array_filter([
        ['value' => $platformStats['manufacturers'], 'label' => 'Verified '.Str::plural('manufacturer', $platformStats['manufacturers']), 'url' => route('manufacturers.index')],
        ['value' => $platformStats['products'], 'label' => 'Approved '.Str::plural('product', $platformStats['products']), 'url' => route('products.index')],
        ['value' => $platformStats['categories'], 'label' => Str::plural('Sport', $platformStats['categories']).' with products', 'url' => route('products.index')],
        ['value' => $platformStats['states'], 'label' => Str::plural('State', $platformStats['states']).' with manufacturers', 'url' => route('manufacturers.index')],
    ], fn ($stat) => $stat['value'] > 0);

    $audiences = [
        'buyers' => ['label' => 'For buyers', 'features' => [
            ['icon' => 'search', 'title' => 'Compare checked suppliers', 'text' => 'Filter approved products by sport, manufacturer and price. Minimum quantity, stock and lead time are shown the same way on each one.'],
            ['icon' => 'box-seam', 'title' => 'Sample before you scale', 'text' => 'Order a sample from the product page and check the finish before you commit to a bulk quantity.'],
            ['icon' => 'shield-check', 'title' => 'Protected orders', 'text' => 'You pay SBC, not a stranger. Goods are inspected at our warehouse before dispatch, and your details stay with SBC.'],
        ]],
        'manufacturers' => ['label' => 'For manufacturers', 'features' => [
            ['icon' => 'patch-check', 'title' => 'Get verified once', 'text' => 'Send your GST, PAN and business documents a single time. Approved suppliers carry the Verified badge.'],
            ['icon' => 'bar-chart-steps', 'title' => 'Price by volume', 'text' => 'Set a unit price for each order size, so bulk buyers see their rate at once.'],
            ['icon' => 'inboxes', 'title' => 'Orders, not cold calls', 'text' => 'SBC confirms quantity and specifications with the buyer, then brings you the order. You deliver to our warehouse and we ship.'],
        ]],
    ];

    $steps = [
        ['title' => 'Search and ask', 'text' => 'Compare approved products and send one request with your quantity and date. You get a reference number straight away.', 'tags' => ['Filter by sport and price', 'No account needed'], 'icon' => 'search-heart', 'tone' => 'teal'],
        ['title' => 'Approve a sample', 'text' => 'Ask for a sample, check quality and size, then agree the price and specifications for your volume with SBC.', 'tags' => ['Sample request form', 'Agreed specifications'], 'icon' => 'box2-heart', 'tone' => 'orange'],
        ['title' => 'Production and quality check', 'text' => 'The manufacturer makes your order and delivers it to SBC. We inspect it against what was agreed.', 'tags' => ['Warehouse inspection', 'Manufacturer paid in stages'], 'icon' => 'clipboard2-data', 'tone' => 'indigo'],
        ['title' => 'Packed and dispatched', 'text' => 'SBC packs the goods and hands them to a logistics partner. If something is wrong, tell us and we handle it.', 'tags' => ['Standard packaging', "Report defects within {$returnHours} hours"], 'icon' => 'truck', 'tone' => 'pink'],
    ];

    $commitments = [
        ['tab' => 'Verification', 'hint' => 'Before a supplier is listed', 'text' => 'No supplier goes live until our team has checked its GST, PAN and business details.', 'icon' => 'patch-check', 'tone' => 'navy', 'source' => 'How verification works', 'url' => route('pages.faq')],
        ['tab' => 'Inspection', 'hint' => 'Before goods leave', 'text' => 'Every order passes through our own warehouse, where it is inspected and packed before dispatch.', 'icon' => 'clipboard2-check', 'tone' => 'accent', 'source' => 'Shipping Policy', 'url' => route('pages.shipping-policy')],
        ['tab' => 'Payment', 'hint' => 'While your order is made', 'text' => 'You pay SBC, not a stranger. The manufacturer is paid in stages as the order moves forward.', 'icon' => 'shield-lock', 'tone' => 'teal', 'source' => 'Checkout Terms', 'url' => route('pages.checkout-terms')],
    ];

    $sportIcons = ['cricket' => 'trophy', 'football' => 'dribbble', 'gym' => 'heart-pulse', 'yoga' => 'flower1', 'outdoor' => 'tree', 'badminton' => 'record-circle'];
@endphp

@push('styles')
    <script>document.documentElement.classList.add('ed-js');</script>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
    @if(($latestPosts ?? collect())->isNotEmpty())
        <link href="{{ asset('assets/marketplace/css/blog.css') }}" rel="stylesheet">
    @endif
    <link href="{{ asset('assets/marketplace/css/home.css') }}" rel="stylesheet">
@endpush

@push('scripts')
    {{-- Without the script nothing may stay hidden, so the marker class goes if it cannot load. --}}
    <script src="{{ asset('assets/marketplace/js/home.js') }}" onerror="document.documentElement.classList.remove('ed-js')"></script>
@endpush

{{-- Moving line above the header. It only repeats what the page says, so screen readers skip it. --}}
@section('announcement')
    <div class="ed-announce" aria-hidden="true">
        <div class="ed-announce__track">
            @for($copy = 0; $copy < 4; $copy++)
                @foreach(['Every manufacturer document-checked by SBC', 'Request a quote without an account', 'Goods inspected at our warehouse before dispatch', 'Lower unit prices for larger orders', 'One SBC contact for the whole order'] as $note)
                    <span>{{ $note }}</span>
                @endforeach
            @endfor
        </div>
    </div>
@endsection

@section('content')
    {{-- Hero --}}
    <section class="ed-hero">
        <div class="container">
            <div>
                <a href="{{ route('quote.create') }}" class="ed-pill" data-reveal><b>New</b> Request a quote without an account</a>
                <h1 data-reveal style="--d:80ms">
                    <span class="visually-hidden">Source sports goods in bulk from Indian manufacturers.</span>
                    <span aria-hidden="true">Source <span class="ed-slot"><span class="ed-slot__inner" data-slot>@foreach(['sports goods', 'cricket bats', 'footballs', 'yoga mats', 'gym gear', 'camping tents', 'sports goods'] as $word)<span>{{ $word }}</span>@endforeach</span></span><br>in bulk from <em>Indian</em> manufacturers.</span>
                </h1>
                <p class="ed-lead" data-reveal style="--d:160ms">Compare prices and minimum quantities, then send one request. The SBC team deals with the manufacturer, checks the goods and arranges dispatch.</p>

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
                    <a href="{{ route('quote.create') }}" class="ed-btn ed-btn--accent">Request a Quote <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                    @guest
                        <a href="{{ route('register.manufacturer') }}" class="ed-btn ed-btn--line">List your factory</a>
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
                <div class="ed-visual__frame"><img src="{{ marketplace_image('sports/hero-workshop.svg') }}" alt="Illustration of a sports goods workshop with cricket bats, balls and packed cartons" width="800" height="920" data-hero-photo></div>
                <div class="ed-chip ed-chip--1" data-depth="18"><span class="ed-ic ed-tone--teal"><i class="bi bi-patch-check-fill" aria-hidden="true"></i></span><span>Verified manufacturer<small>GST · PAN · business details</small></span></div>
                @if($priceExample)
                    <a href="{{ route('products.show', $priceExample['product']) }}" class="ed-chip ed-chip--2" data-depth="-24"><span class="ed-ic ed-tone--orange"><i class="bi bi-graph-down-arrow" aria-hidden="true"></i></span><span>{{ $priceExample['price'] }} / unit<small>{{ Str::limit($priceExample['product']->name, 26) }}<br>{{ number_format($priceExample['quantity']) }}+ units @if($priceExample['saving'] > 0)· save {{ $priceExample['saving'] }}%@endif</small></span></a>
                @else
                    <div class="ed-chip ed-chip--2" data-depth="-24"><span class="ed-ic ed-tone--orange"><i class="bi bi-graph-down-arrow" aria-hidden="true"></i></span><span>Volume pricing<small>Lower unit price for larger orders</small></span></div>
                @endif
                <div class="ed-chip ed-chip--3" data-depth="14"><span class="ed-ic ed-tone--indigo"><i class="bi bi-clipboard2-check" aria-hidden="true"></i></span><span>Checked before dispatch<small>At SBC’s own warehouse</small></span></div>
            </div>
        </div>
    </section>

    {{-- Statement: the words darken as the page scrolls --}}
    <section class="ed-statement" aria-label="Our promise">
        <div class="container">
            <span class="ed-kicker" data-reveal>Why we built SBC</span>
            <p data-statement>Sourcing in bulk shouldn’t mean guessing who to trust. We <mark>check every manufacturer</mark>, show <mark>prices by order size</mark>, and <mark>inspect the goods</mark> before they are dispatched — so buyers and makers can simply do business.</p>
        </div>
    </section>

    {{-- Buyers / manufacturers --}}
    <section class="ed-section ed-section--flush-top" id="solutions">
        <div class="container">
            <span class="ed-kicker" data-reveal>One team, two sides</span>
            <h2 class="ed-h2" data-reveal style="--d:80ms">Built for <em>both</em> sides of the deal.</h2>
            <div class="ed-switch" role="tablist" aria-label="Who are you?" data-tabs data-active="0" data-reveal style="--d:160ms">
                <span class="ed-switch__pill" aria-hidden="true"></span>
                @foreach($audiences as $key => $audience)
                    <button type="button" role="tab" id="tab-{{ $key }}" aria-controls="panel-{{ $key }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}">{{ $audience['label'] }}</button>
                @endforeach
            </div>
            <div class="ed-audience">
                @foreach($audiences as $key => $audience)
                    <div @class(['ed-panel', 'ed-panel--'.$key, 'is-active' => $loop->first]) role="tabpanel" id="panel-{{ $key }}" aria-labelledby="tab-{{ $key }}">
                        @foreach($audience['features'] as $feature)
                            <article class="ed-feature">
                                <div class="ed-ic ed-ic--lg {{ $key === 'buyers' ? 'ed-tone--teal' : 'ed-tone--orange' }}"><i class="bi bi-{{ $feature['icon'] }}" aria-hidden="true"></i></div>
                                <h3>{{ $feature['title'] }}</h3>
                                <p>{{ $feature['text'] }}</p>
                            </article>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Process: cards that stack while scrolling --}}
    <section class="ed-section ed-section--tight-top" id="process">
        <div class="container ed-stack-wrap">
            <div class="ed-stack-intro">
                <span class="ed-kicker" data-reveal>The process</span>
                <h2 class="ed-h2" data-reveal style="--d:80ms">Four steps.<br><em>Zero guesswork.</em></h2>
                <p class="ed-lead" data-reveal style="--d:160ms">SBC stays your contact at each stage, so you always know who to ask and what happens next.</p>
            </div>
            <div>
                @foreach($steps as $step)
                    <article class="ed-stack-card" style="--i:{{ $loop->index }}" data-stack-card>
                        <div>
                            <span class="ed-stack-card__num" aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }}</span>
                            <h3>{{ $step['title'] }}</h3>
                            <p>{{ $step['text'] }}</p>
                            <ul>@foreach($step['tags'] as $tag)<li>{{ $tag }}</li>@endforeach</ul>
                        </div>
                        <div class="ed-stack-card__art ed-tone--{{ $step['tone'] }}" aria-hidden="true"><i class="bi bi-{{ $step['icon'] }}"></i></div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Network map with live counts --}}
    <section class="ed-section ed-network" id="network">
        <div class="container">
            <div>
                <span class="ed-kicker ed-kicker--on-dark" data-reveal>The network</span>
                <h2 class="ed-h2" data-reveal style="--d:80ms">Manufacturing hubs, <em>connected</em> to buyers nationwide.</h2>
                <p class="ed-lead" data-reveal style="--d:160ms">From sports goods centres such as Jalandhar and Meerut to shops, academies and institutions across India. SBC handles the request, the inspection and the dispatch.</p>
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

    {{-- Sports: moves sideways while the page scrolls on large screens, swipes on small ones --}}
    @if($popularCategories->isNotEmpty())
        <section class="ed-rail" id="sports" aria-labelledby="sports-heading" data-rail>
            <div class="ed-rail__sticky">
                <div class="container">
                    <span class="ed-kicker">Sports</span>
                    <h2 class="ed-h2 mb-0" id="sports-heading">Browse the <em>catalogue</em>.</h2>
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
    <section class="ed-section" id="products">
        <div class="container">
            <div class="ed-head">
                <div>
                    <span class="ed-kicker" data-reveal>Just listed</span>
                    <h2 class="ed-h2" data-reveal style="--d:80ms">Explore <em>products</em>.</h2>
                    @if($latestProducts->isNotEmpty())<p class="ed-lead" data-reveal style="--d:160ms">Prices are per unit, from the largest order to the smallest.</p>@endif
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

    {{-- Live manufacturers --}}
    <section class="ed-section ed-section--flush-top" id="manufacturers">
        <div class="container">
            <div class="ed-head">
                <div>
                    <span class="ed-kicker" data-reveal>Trusted suppliers</span>
                    <h2 class="ed-h2" data-reveal style="--d:80ms">Featured <em>manufacturers</em>.</h2>
                    @if($featuredManufacturers->isNotEmpty())<p class="ed-lead" data-reveal style="--d:160ms">Document-verified suppliers with approved products.</p>@endif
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

    {{-- What SBC commits to. The design has customer quotes here; add those once real ones exist. --}}
    <section class="ed-section ed-section--flush-top" aria-labelledby="commitments-heading">
        <div class="container">
            <span class="ed-kicker" id="commitments-heading">What SBC stands behind</span>
            <div class="ed-quotes">
                <div class="ed-quote-stage">
                    @foreach($commitments as $commitment)
                        <div @class(['ed-quote', 'is-active' => $loop->first]) role="tabpanel" id="commitment-{{ $loop->index }}" aria-labelledby="commitment-tab-{{ $loop->index }}">
                            <p>{{ $commitment['text'] }}</p>
                            <div class="ed-quote__source"><span class="ed-quote__mark ed-solid--{{ $commitment['tone'] }}"><i class="bi bi-{{ $commitment['icon'] }}" aria-hidden="true"></i></span><span><b>{{ $commitment['tab'] }}</b><a href="{{ $commitment['url'] }}">{{ $commitment['source'] }}</a></span></div>
                        </div>
                    @endforeach
                </div>
                <div class="ed-quote-tabs" role="tablist" aria-labelledby="commitments-heading" data-tabs data-advance="6000">
                    @foreach($commitments as $commitment)
                        <button class="ed-quote-tab" role="tab" type="button" id="commitment-tab-{{ $loop->index }}" aria-controls="commitment-{{ $loop->index }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}"><b>{{ $commitment['tab'] }}</b><span>{{ $commitment['hint'] }}</span><i class="ed-quote-tab__bar" aria-hidden="true"></i></button>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Latest from the blog (only once articles are published) --}}
    @if(($latestPosts ?? collect())->isNotEmpty())
        <section class="ed-section ed-section--flush-top">
            <div class="container">
                <div class="ed-head">
                    <div>
                        <span class="ed-kicker" data-reveal>Latest from the Blog</span>
                        <h2 class="ed-h2" data-reveal style="--d:80ms">Notes on <em>sourcing</em> well.</h2>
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

    {{-- FAQ: short versions of the answers on the FAQ page --}}
    <section class="ed-section ed-section--flush-top" id="faq">
        <div class="container">
            <div class="text-center">
                <span class="ed-kicker" data-reveal>FAQ</span>
                <h2 class="ed-h2" data-reveal style="--d:80ms">Questions, <em>answered</em>.</h2>
            </div>
            <div class="ed-faq" data-faq>
                @foreach([
                    ['How are manufacturers verified?', 'Each manufacturer sends its GST, PAN and business details. The SBC team checks them before the profile or any product goes live.'],
                    ['Do I need an account to buy?', 'No. Send a quote request with what you need, how many and by when. You get a reference number straight away, and the SBC team replies with prices.'],
                    ['Can I order a sample before a bulk order?', 'Yes. Use “Order Sample” on a product page. SBC arranges it with the manufacturer, so you can check the goods before you commit to a quantity.'],
                    ['Can I contact manufacturers directly?', 'No. SBC handles all contact, payment and coordination. Your phone, email and address are not passed to the manufacturer.'],
                    ['What if something arrives damaged or wrong?', "Report it within {$returnHours} hours of delivery, with photos, through the form on the Returns & Exchanges page. SBC reviews each report."],
                ] as [$question, $answer])
                    <div @class(['ed-faq__item', 'is-open' => $loop->first])>
                        <h3><button type="button" aria-expanded="{{ $loop->first ? 'true' : 'false' }}" aria-controls="faq-{{ $loop->index }}">{{ $question }}<span class="ed-faq__plus" aria-hidden="true"><i class="bi bi-plus-lg"></i></span></button></h3>
                        <div class="ed-faq__body" id="faq-{{ $loop->index }}"><div><p>{{ $answer }}</p></div></div>
                    </div>
                @endforeach
            </div>
            <p class="text-center mt-4 mb-0"><a href="{{ route('pages.faq') }}" class="ed-link">Read all questions</a></p>
        </div>
    </section>

    {{-- Call to action --}}
    <section class="ed-section ed-section--flush-top">
        <div class="container">
            <div class="ed-cta" data-cta data-reveal>
                <img src="{{ marketplace_image('sports/workshop.svg') }}" alt="" loading="lazy">
                <div class="ed-cta__inner">
                    <span class="ed-kicker ed-kicker--on-dark">Ready when you are</span>
                    <h2 class="ed-h2">Tell us what you need. <em>We’ll find who makes it.</em></h2>
                    <p>Which sports goods, how many and by when. One request, one reference number and one team until delivery.</p>
                    <div class="ed-actions">
                        <a href="{{ route('quote.create') }}" class="ed-btn ed-btn--accent">Request a Quote <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                        @guest<a href="{{ route('register.manufacturer') }}" class="ed-btn ed-btn--line">Join as Manufacturer</a>@endguest
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
