<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', 'Seller Buyer Club — B2B marketplace connecting verified manufacturers and wholesale buyers.')">
    <title>@yield('title', 'Home') - Seller Buyer Club</title>
    @stack('meta')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link href="{{ asset('assets/marketplace/css/layout.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/marketplace/css/animations.css') }}" rel="stylesheet">
    @stack('styles')
</head>

<body class="@yield('body_class')">
    @yield('announcement')
    @include('marketplace.partials.navbar')

    <main>
        @error('form')
            <div class="container pt-3"><div class="alert alert-danger mb-0" role="alert"><i class="bi bi-exclamation-triangle me-2"></i>{{ $message }}</div></div>
        @enderror
        @yield('content')
    </main>

    @include('marketplace.partials.footer')

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.5/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script src="{{ asset('assets/marketplace/js/marketplace.js') }}"></script>
    @stack('scripts')
</body>

</html>