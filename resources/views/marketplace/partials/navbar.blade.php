<nav class="sbc-navbar navbar navbar-expand-lg">
    <div class="container">
        <a class="sbc-brand-lockup" href="{{ route('home') }}">
            <img src="{{ asset('assets/marketplace/images/sbc-logo-icon.svg') }}" alt="" class="sbc-brand-icon" width="42" height="42">
            <span class="sbc-brand-text">
                <strong>SBC</strong>
                <small>SELLER BUYER CLUB</small>
            </span>
        </a>
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#sbcNav" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="sbcNav">
            <ul class="navbar-nav mx-auto gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link sbc-nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link sbc-nav-link" href="{{ route('products.index') }}">Categories</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link sbc-nav-link {{ request()->routeIs('manufacturers.*') ? 'active' : '' }}" href="{{ route('manufacturers.index') }}">Manufacturers</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link sbc-nav-link {{ request()->routeIs('products.*') && !request()->routeIs('home') ? 'active' : '' }}" href="{{ route('products.index') }}">Products</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link sbc-nav-link {{ request()->routeIs('blog.*') ? 'active' : '' }}" href="{{ route('blog.index') }}">Blog</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link sbc-nav-link" href="{{ route('home') }}#about">About Us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link sbc-nav-link" href="{{ route('home') }}#contact">Contact Us</a>
                </li>
            </ul>
            <div class="d-flex flex-wrap gap-2 align-items-center pt-3 pt-lg-0">
                <a href="{{ route('login') }}" class="btn btn-sbc-ghost btn-sm px-3">Join as Buyer</a>
                <a href="{{ route('register.manufacturer') }}" class="btn btn-sbc-accent btn-sm px-3">Join as Manufacturer</a>
            </div>
        </div>
    </div>
</nav>
