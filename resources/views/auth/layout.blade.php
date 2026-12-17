<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — Seller Buyer Club</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('assets/marketplace/css/layout.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/marketplace/css/auth.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="sbc-auth-body">
    <div class="sbc-auth-shell">
        <aside class="sbc-auth-aside">
            <a href="{{ route('home') }}" class="sbc-brand sbc-auth-brand">Seller<span>Buyer</span>Club</a>
            <div class="sbc-auth-aside-content">
                @yield('aside')
            </div>
            <div class="sbc-auth-aside-footer">
                <small>&copy; {{ date('Y') }} Seller Buyer Club. India's B2B marketplace.</small>
            </div>
        </aside>
        <main class="sbc-auth-main">
            <div class="sbc-auth-main-inner">
                @if(session('status'))
                    <div class="alert alert-success">{{ session('status') }}</div>
                @endif
                @error('form')
                    <div class="alert alert-danger" role="alert"><i class="bi bi-exclamation-triangle me-2"></i>{{ $message }}</div>
                @enderror
                @yield('content')
            </div>
        </main>
    </div>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.5/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
