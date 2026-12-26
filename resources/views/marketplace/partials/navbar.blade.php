{{-- $navSports comes from the view composer in AppServiceProvider. --}}
@php
    $user = auth()->user();
    $sportId = request()->routeIs('products.index') ? request('category_id') : null;
    $dashboardLabel = $user && \App\Support\AdminArea::homeFor($user) ? 'Admin panel' : 'My account';
@endphp
<header>
    <nav class="sbc-navbar navbar navbar-expand-xl" aria-label="Main">
        <div class="container">
            <a class="sbc-brand-lockup" href="{{ route('home') }}">
                <img src="{{ asset('assets/marketplace/images/sbc-logo-icon.svg') }}" alt="" class="sbc-brand-icon" width="42" height="42">
                <span class="sbc-brand-text">
                    <strong>SBC</strong>
                    <small>SELLER BUYER CLUB</small>
                </span>
            </a>
            <button class="navbar-toggler sbc-menu-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#sbcNav" aria-controls="sbcNav" aria-expanded="false" aria-label="Open menu">
                <i class="bi bi-list" aria-hidden="true"></i>
                <i class="bi bi-x-lg" aria-hidden="true"></i>
            </button>
            <div class="collapse navbar-collapse" id="sbcNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link sbc-nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link sbc-nav-link dropdown-toggle {{ $sportId ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Sports</a>
                        <ul class="dropdown-menu sbc-sport-menu">
                            @foreach($navSports as $sport)
                                <li>
                                    <a class="dropdown-item d-flex justify-content-between gap-4 {{ $sportId === $sport->id ? 'active' : '' }}" href="{{ route('products.index', ['category_id' => $sport->id]) }}">
                                        {{ $sport->name }}
                                        @if($sport->public_products_count)<span class="sbc-count">{{ $sport->public_products_count }}</span>@endif
                                    </a>
                                </li>
                            @endforeach
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('products.index') }}">All sports goods</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link sbc-nav-link {{ request()->routeIs('products.*') && ! $sportId ? 'active' : '' }}" href="{{ route('products.index') }}">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link sbc-nav-link {{ request()->routeIs('manufacturers.*') ? 'active' : '' }}" href="{{ route('manufacturers.index') }}">Manufacturers</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link sbc-nav-link {{ request()->routeIs('blog.*') ? 'active' : '' }}" href="{{ route('blog.index') }}">Blog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link sbc-nav-link {{ request()->routeIs('pages.about') ? 'active' : '' }}" href="{{ route('pages.about') }}">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link sbc-nav-link {{ request()->routeIs('pages.contact') ? 'active' : '' }}" href="{{ route('pages.contact') }}">Contact Us</a>
                    </li>
                </ul>
                <div class="sbc-nav-actions">
                    @auth
                        <a href="{{ $user->homeUrl() }}" class="btn btn-sbc-accent btn-sm px-3">{{ $dashboardLabel }}</a>
                        <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-sbc-ghost btn-sm px-3">Sign out</button></form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-sbc-ghost btn-sm px-3">Sign in</a>
                        <a href="{{ route('register.manufacturer') }}" class="btn btn-sbc-ghost btn-sm px-3 d-xl-none">Join as Manufacturer</a>
                        <a href="{{ route('quote.create') }}" class="btn btn-sbc-accent btn-sm px-3 d-xl-none">Request a Quote</a>
                        <div class="dropdown d-none d-xl-block">
                            <button type="button" class="btn btn-sbc-accent btn-sm px-3 dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">Join SBC</button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('quote.create') }}"><strong class="d-block">I want to buy</strong><span class="small text-muted">Request a Quote, no account needed</span></a></li>
                                <li><a class="dropdown-item" href="{{ route('register.manufacturer') }}"><strong class="d-block">I manufacture</strong><span class="small text-muted">Register as a manufacturer</span></a></li>
                            </ul>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>
</header>
