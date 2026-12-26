{{-- Every entry leads to a working page and is shown only to roles that may open it. --}}
@php
    $userOpen = request()->routeIs('admin.users.*', 'admin.roles.*');
    $supplierOpen = request()->routeIs('admin.manufacturers.*', 'admin.manufacturer-imports.*');
    $catalogOpen = request()->routeIs('admin.categories.*', 'admin.category-attributes.*', 'admin.products.*');
    $sampleOpen = request()->routeIs('admin.sample-requests.*');
    $blogOpen = request()->routeIs('admin.blog-posts.*', 'admin.blog-categories.*');
@endphp
<aside class="admin-sidebar" :class="{ 'show': sidebarOpen }">
    <a href="{{ auth()->user()->homeUrl() }}" class="sidebar-header">
        <i class="bi bi-boxes sidebar-brand-icon"></i>
        <span>SBC Admin</span>
    </a>

    <div class="sidebar-body">
        <ul class="sidebar-menu">
            @can('dashboard.view')
                <li class="sidebar-item">
                    <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid-1x2 sidebar-icon"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
            @endcan

            @canany(['user.view', 'role.view', 'manufacturer.view', 'buyer.view'])
                <li class="sidebar-label">Management</li>
            @endcanany

            @canany(['user.view', 'role.view'])
                <li class="sidebar-item">
                    <a href="#userMenu" class="sidebar-link sidebar-has-submenu {{ $userOpen ? '' : 'collapsed' }}" data-bs-toggle="collapse" role="button" aria-controls="userMenu" aria-expanded="{{ $userOpen ? 'true' : 'false' }}">
                        <i class="bi bi-people sidebar-icon"></i>
                        <span>User Management</span>
                    </a>
                    <ul class="collapse sidebar-submenu {{ $userOpen ? 'show' : '' }}" id="userMenu">
                        @can('user.view')
                            <li><a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">Admin Users</a></li>
                        @endcan
                        @can('role.view')
                            <li><a href="{{ route('admin.roles.index') }}" class="sidebar-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">Roles & Permissions</a></li>
                        @endcan
                    </ul>
                </li>
            @endcanany

            @can('manufacturer.view')
                <li class="sidebar-item">
                    <a href="#mfgMenu" class="sidebar-link sidebar-has-submenu {{ $supplierOpen ? '' : 'collapsed' }}" data-bs-toggle="collapse" role="button" aria-controls="mfgMenu" aria-expanded="{{ $supplierOpen ? 'true' : 'false' }}">
                        <i class="bi bi-building sidebar-icon"></i>
                        <span>Manufacturers</span>
                    </a>
                    <ul class="collapse sidebar-submenu {{ $supplierOpen ? 'show' : '' }}" id="mfgMenu">
                        <li><a href="{{ route('admin.manufacturers.index') }}" class="sidebar-link {{ request()->routeIs('admin.manufacturers.index', 'admin.manufacturers.show', 'admin.manufacturers.edit') && ! request()->hasAny(['queue', 'approval_status']) ? 'active' : '' }}">All Manufacturers</a></li>
                        <li><a href="{{ route('admin.manufacturers.index', ['queue' => 'review']) }}" class="sidebar-link {{ request('queue') === 'review' ? 'active' : '' }}">Awaiting Review</a></li>
                        <li><a href="{{ route('admin.manufacturers.index', ['approval_status' => 'draft']) }}" class="sidebar-link {{ $supplierOpen && request('approval_status') === 'draft' ? 'active' : '' }}">Private Drafts</a></li>
                        @can('manufacturer.create')
                            <li><a href="{{ route('admin.manufacturers.create') }}" class="sidebar-link {{ request()->routeIs('admin.manufacturers.create') ? 'active' : '' }}">Register Manufacturer</a></li>
                            <li><a href="{{ route('admin.manufacturer-imports.index') }}" class="sidebar-link {{ request()->routeIs('admin.manufacturer-imports.*') ? 'active' : '' }}">Import from Spreadsheet</a></li>
                        @endcan
                    </ul>
                </li>
            @endcan

            @can('buyer.view')
                <li class="sidebar-item">
                    <a href="{{ route('admin.buyers.index') }}" class="sidebar-link {{ request()->routeIs('admin.buyers.*') ? 'active' : '' }}">
                        <i class="bi bi-person-badge sidebar-icon"></i>
                        <span>Buyers</span>
                    </a>
                </li>
            @endcan

            @canany(['category.view', 'attribute.view', 'product.view'])
                <li class="sidebar-label">Marketplace</li>
                <li class="sidebar-item">
                    <a href="#catalogMenu" class="sidebar-link sidebar-has-submenu {{ $catalogOpen ? '' : 'collapsed' }}" data-bs-toggle="collapse" role="button" aria-controls="catalogMenu" aria-expanded="{{ $catalogOpen ? 'true' : 'false' }}">
                        <i class="bi bi-tags sidebar-icon"></i>
                        <span>Catalog</span>
                    </a>
                    <ul class="collapse sidebar-submenu {{ $catalogOpen ? 'show' : '' }}" id="catalogMenu">
                        @can('category.view')
                            <li><a href="{{ route('admin.categories.index') }}" class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">Categories</a></li>
                        @endcan
                        @can('attribute.view')
                            <li><a href="{{ route('admin.category-attributes.index') }}" class="sidebar-link {{ request()->routeIs('admin.category-attributes.*') ? 'active' : '' }}">Attributes</a></li>
                        @endcan
                        @can('product.view')
                            <li><a href="{{ route('admin.products.index') }}" class="sidebar-link {{ request()->routeIs('admin.products.*') && request('status') !== 'pending_approval' ? 'active' : '' }}">Products</a></li>
                            <li><a href="{{ route('admin.products.index', ['status' => 'pending_approval']) }}" class="sidebar-link {{ request()->routeIs('admin.products.*') && request('status') === 'pending_approval' ? 'active' : '' }}">Product Approval</a></li>
                        @endcan
                    </ul>
                </li>
            @endcanany

            @canany(['inquiry.view', 'contact_message.view', 'return_request.view', 'sample_request.view'])
                <li class="sidebar-label">Customer Requests</li>
            @endcanany

            @can('inquiry.view')
                <li class="sidebar-item">
                    <a href="{{ route('admin.inquiries.index') }}" class="sidebar-link {{ request()->routeIs('admin.inquiries.*') ? 'active' : '' }}">
                        <i class="bi bi-chat-square-text sidebar-icon"></i>
                        <span>Inquiries</span>
                    </a>
                </li>
            @endcan

            @can('contact_message.view')
                <li class="sidebar-item">
                    <a href="{{ route('admin.contact-messages.index') }}" class="sidebar-link {{ request()->routeIs('admin.contact-messages.*') ? 'active' : '' }}">
                        <i class="bi bi-envelope-open sidebar-icon"></i>
                        <span>Contact Messages</span>
                    </a>
                </li>
            @endcan

            @can('return_request.view')
                <li class="sidebar-item">
                    <a href="{{ route('admin.return-requests.index') }}" class="sidebar-link {{ request()->routeIs('admin.return-requests.*') ? 'active' : '' }}">
                        <i class="bi bi-arrow-repeat sidebar-icon"></i>
                        <span>Return Requests</span>
                    </a>
                </li>
            @endcan

            @can('sample_request.view')
                <li class="sidebar-item">
                    <a href="#sampleMenu" class="sidebar-link sidebar-has-submenu {{ $sampleOpen ? '' : 'collapsed' }}" data-bs-toggle="collapse" role="button" aria-controls="sampleMenu" aria-expanded="{{ $sampleOpen ? 'true' : 'false' }}">
                        <i class="bi bi-box-seam sidebar-icon"></i>
                        <span>Sample Requests</span>
                    </a>
                    <ul class="collapse sidebar-submenu {{ $sampleOpen ? 'show' : '' }}" id="sampleMenu">
                        <li><a href="{{ route('admin.sample-requests.index') }}" class="sidebar-link {{ $sampleOpen && ! request('status') ? 'active' : '' }}">All Requests</a></li>
                        <li><a href="{{ route('admin.sample-requests.index', ['status' => 'requested']) }}" class="sidebar-link {{ $sampleOpen && request('status') === 'requested' ? 'active' : '' }}">Pending</a></li>
                        <li><a href="{{ route('admin.sample-requests.index', ['status' => 'approved']) }}" class="sidebar-link {{ $sampleOpen && request('status') === 'approved' ? 'active' : '' }}">Approved</a></li>
                        <li><a href="{{ route('admin.sample-requests.index', ['status' => 'delivered']) }}" class="sidebar-link {{ $sampleOpen && request('status') === 'delivered' ? 'active' : '' }}">Delivered</a></li>
                    </ul>
                </li>
            @endcan

            @canany(['blog_post.view', 'blog_category.view', 'home_page.update'])
                <li class="sidebar-label">Content</li>
            @endcanany

            @can('home_page.update')
                <li class="sidebar-item">
                    <a href="{{ route('admin.home-page.index') }}" class="sidebar-link {{ request()->routeIs('admin.home-page.*') ? 'active' : '' }}">
                        <i class="bi bi-house-gear sidebar-icon"></i>
                        <span>Home Page</span>
                    </a>
                </li>
            @endcan

            @canany(['blog_post.view', 'blog_category.view'])
                <li class="sidebar-item">
                    <a href="#blogMenu" class="sidebar-link sidebar-has-submenu {{ $blogOpen ? '' : 'collapsed' }}" data-bs-toggle="collapse" role="button" aria-controls="blogMenu" aria-expanded="{{ $blogOpen ? 'true' : 'false' }}">
                        <i class="bi bi-journal-richtext sidebar-icon"></i>
                        <span>Blog</span>
                    </a>
                    <ul class="collapse sidebar-submenu {{ $blogOpen ? 'show' : '' }}" id="blogMenu">
                        @can('blog_post.view')
                            <li><a href="{{ route('admin.blog-posts.index') }}" class="sidebar-link {{ request()->routeIs('admin.blog-posts.index', 'admin.blog-posts.show', 'admin.blog-posts.edit') ? 'active' : '' }}">All Posts</a></li>
                        @endcan
                        @can('blog_post.create')
                            <li><a href="{{ route('admin.blog-posts.create') }}" class="sidebar-link {{ request()->routeIs('admin.blog-posts.create') ? 'active' : '' }}">Add Post</a></li>
                        @endcan
                        @can('blog_category.view')
                            <li><a href="{{ route('admin.blog-categories.index') }}" class="sidebar-link {{ request()->routeIs('admin.blog-categories.*') ? 'active' : '' }}">Categories</a></li>
                        @endcan
                    </ul>
                </li>
            @endcanany

            <li class="sidebar-label">System</li>

            <li class="sidebar-item">
                <a href="{{ route('admin.profile') }}" class="sidebar-link {{ request()->routeIs('admin.profile') ? 'active' : '' }}">
                    <i class="bi bi-person-gear sidebar-icon"></i>
                    <span>My Profile</span>
                </a>
            </li>

            @can('dashboard.view')
                <li class="sidebar-item">
                    <a href="{{ route('admin.design-references') }}" class="sidebar-link" target="_blank" rel="noopener">
                        <i class="bi bi-palette sidebar-icon"></i>
                        <span>Home Page Designs</span>
                    </a>
                </li>
            @endcan
        </ul>
    </div>
</aside>
