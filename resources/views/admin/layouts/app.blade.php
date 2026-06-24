<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Panel') - Seller Buyer Club</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- Custom CSS -->
    <link href="{{ asset('assets/admin/css/layout.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/admin/css/sidebar.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/admin/css/navbar.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/admin/css/dashboard.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/admin/css/components.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/admin/css/forms.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/admin/css/upload.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/admin/css/tabs.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/admin/css/manufacturer-form.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/admin/css/category-form.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/admin/css/product-form.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/admin/css/manufacturers.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/admin/css/buyers.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/admin/css/categories.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/admin/css/products.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/admin/css/responsive.css') }}" rel="stylesheet">

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>
    
    @stack('styles')
</head>
<body>
    <div x-data="{ sidebarOpen: false }" class="admin-wrapper">
        <!-- Sidebar Backdrop for Mobile -->
        <div class="sidebar-backdrop" :class="{ 'show': sidebarOpen }" @click="sidebarOpen = false"></div>

        <!-- Sidebar -->
        @include('admin.layouts.sidebar')

        <!-- Main Content -->
        <main class="admin-main">
            <!-- Navbar -->
            @include('admin.layouts.navbar')

            <!-- Content Area -->
            <div class="admin-content">
                @if(session('status'))<div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('status') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
                @if($errors->any())<div class="alert alert-danger"><strong>Please fix the following:</strong><ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
                @yield('content')
            </div>
            
            <!-- Footer -->
            <footer class="mt-auto py-3 px-4 border-top bg-white">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center">
                    <span class="text-muted small">&copy; {{ date('Y') }} Seller Buyer Club. All rights reserved.</span>
                    <span class="text-muted small mt-2 mt-sm-0">Version 1.0.0</span>
                </div>
            </footer>
        </main>
    </div>

    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    @stack('scripts')
</body>
</html>
