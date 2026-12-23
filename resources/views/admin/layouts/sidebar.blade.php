<aside class="admin-sidebar" :class="{ 'show': sidebarOpen }">
    <a href="#" class="sidebar-header">
        <i class="bi bi-boxes sidebar-brand-icon"></i>
        <span>SBC Admin</span>
    </a>

    <div class="sidebar-body">
        <ul class="sidebar-menu">
            <li class="sidebar-item">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2 sidebar-icon"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="sidebar-label">Management</li>

            <li class="sidebar-item">
                <a href="#userMenu" class="sidebar-link sidebar-has-submenu" data-bs-toggle="collapse" aria-expanded="false">
                    <i class="bi bi-people sidebar-icon"></i>
                    <span>User Management</span>
                </a>
                <ul class="collapse sidebar-submenu" id="userMenu">
                    <li><a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">Admin Users</a></li>
                    <li><a href="{{ route('admin.roles.index') }}" class="sidebar-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">Roles & Permissions</a></li>
                </ul>
            </li>

            <li class="sidebar-item">
                <a href="#mfgMenu" class="sidebar-link sidebar-has-submenu" data-bs-toggle="collapse" aria-expanded="false">
                    <i class="bi bi-building sidebar-icon"></i>
                    <span>Manufacturers</span>
                </a>
                <ul class="collapse sidebar-submenu" id="mfgMenu">
                    <li><a href="{{ route('admin.manufacturers.index') }}" class="sidebar-link {{ request()->routeIs('admin.manufacturers.index', 'admin.manufacturers.show', 'admin.manufacturers.edit') ? 'active' : '' }}">All Manufacturers</a></li>
                    @can('manufacturer.create')
                        <li><a href="{{ route('admin.manufacturers.create') }}" class="sidebar-link {{ request()->routeIs('admin.manufacturers.create') ? 'active' : '' }}">Register Manufacturer</a></li>
                    @endcan
                    <li><a href="{{ route('admin.manufacturers.index', ['approval_status' => 'pending']) }}" class="sidebar-link {{ request('approval_status') === 'pending' ? 'active' : '' }}">Pending Approval</a></li>
                    <li><a href="#" class="sidebar-link">Documents Verification</a></li>
                    <li><a href="#" class="sidebar-link">Verification History</a></li>
                </ul>
            </li>

            <li class="sidebar-item">
                <a href="{{ route('admin.buyers.index') }}" class="sidebar-link {{ request()->routeIs('admin.buyers.*') ? 'active' : '' }}">
                    <i class="bi bi-person-badge sidebar-icon"></i>
                    <span>Buyers</span>
                </a>
            </li>

            <li class="sidebar-label">Marketplace</li>

            <li class="sidebar-item">
                <a href="#catalogMenu" class="sidebar-link sidebar-has-submenu" data-bs-toggle="collapse" aria-expanded="false">
                    <i class="bi bi-tags sidebar-icon"></i>
                    <span>Catalog</span>
                </a>
                <ul class="collapse sidebar-submenu" id="catalogMenu">
                    <li><a href="{{ route('admin.categories.index') }}" class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">Categories</a></li>
                    <li><a href="{{ route('admin.category-attributes.index') }}" class="sidebar-link {{ request()->routeIs('admin.category-attributes.*') ? 'active' : '' }}">Attributes</a></li>
                    <li><a href="{{ route('admin.products.index') }}" class="sidebar-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">Products</a></li>
                    <li><a href="{{ route('admin.products.index', ['status' => 'pending_approval']) }}" class="sidebar-link {{ request('status') === 'pending_approval' ? 'active' : '' }}">Product Approval</a></li>
                </ul>
            </li>

            <li class="sidebar-item">
                <a href="{{ route('admin.inquiries.index') }}" class="sidebar-link {{ request()->routeIs('admin.inquiries.*') ? 'active' : '' }}">
                    <i class="bi bi-chat-square-text sidebar-icon"></i>
                    <span>Inquiries</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="{{ route('admin.contact-messages.index') }}" class="sidebar-link {{ request()->routeIs('admin.contact-messages.*') ? 'active' : '' }}">
                    <i class="bi bi-envelope-open sidebar-icon"></i>
                    <span>Contact Messages</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="{{ route('admin.return-requests.index') }}" class="sidebar-link {{ request()->routeIs('admin.return-requests.*') ? 'active' : '' }}">
                    <i class="bi bi-arrow-repeat sidebar-icon"></i>
                    <span>Return Requests</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="#sampleMenu" class="sidebar-link sidebar-has-submenu {{ request()->routeIs('admin.sample-requests.*') ? '' : 'collapsed' }}" data-bs-toggle="collapse" aria-expanded="{{ request()->routeIs('admin.sample-requests.*') ? 'true' : 'false' }}">
                    <i class="bi bi-box-seam sidebar-icon"></i>
                    <span>Sample Requests</span>
                </a>
                <ul class="collapse sidebar-submenu {{ request()->routeIs('admin.sample-requests.*') ? 'show' : '' }}" id="sampleMenu">
                    <li><a href="{{ route('admin.sample-requests.index') }}" class="sidebar-link {{ request()->routeIs('admin.sample-requests.*') && !request('status') ? 'active' : '' }}">All Requests</a></li>
                    <li><a href="{{ route('admin.sample-requests.index', ['status' => 'requested']) }}" class="sidebar-link {{ request('status') === 'requested' ? 'active' : '' }}">Pending</a></li>
                    <li><a href="{{ route('admin.sample-requests.index', ['status' => 'approved']) }}" class="sidebar-link {{ request('status') === 'approved' ? 'active' : '' }}">Approved</a></li>
                    <li><a href="{{ route('admin.sample-requests.index', ['status' => 'delivered']) }}" class="sidebar-link {{ request('status') === 'delivered' ? 'active' : '' }}">Delivered</a></li>
                </ul>
            </li>

            @canany(['blog_post.view', 'blog_category.view'])
                @php($blogOpen = request()->routeIs('admin.blog-posts.*', 'admin.blog-categories.*'))
                <li class="sidebar-label">Content</li>

                <li class="sidebar-item">
                    <a href="#blogMenu" class="sidebar-link sidebar-has-submenu {{ $blogOpen ? '' : 'collapsed' }}" data-bs-toggle="collapse" aria-expanded="{{ $blogOpen ? 'true' : 'false' }}">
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

            <li class="sidebar-label">Operations</li>

            <li class="sidebar-item">
                <a href="#orderMenu" class="sidebar-link sidebar-has-submenu" data-bs-toggle="collapse" aria-expanded="false">
                    <i class="bi bi-cart3 sidebar-icon"></i>
                    <span>Orders</span>
                </a>
                <ul class="collapse sidebar-submenu" id="orderMenu">
                    <li><a href="#" class="sidebar-link">All Orders</a></li>
                    <li><a href="#" class="sidebar-link">Production</a></li>
                    <li><a href="#" class="sidebar-link">Quality Check</a></li>
                    <li><a href="#" class="sidebar-link">Ready To Ship</a></li>
                    <li><a href="#" class="sidebar-link">Delivered</a></li>
                </ul>
            </li>

            <li class="sidebar-item">
                <a href="#qcMenu" class="sidebar-link sidebar-has-submenu" data-bs-toggle="collapse" aria-expanded="false">
                    <i class="bi bi-clipboard2-check sidebar-icon"></i>
                    <span>Quality Inspection</span>
                </a>
                <ul class="collapse sidebar-submenu" id="qcMenu">
                    <li><a href="#" class="sidebar-link">Pending</a></li>
                    <li><a href="#" class="sidebar-link">Assigned</a></li>
                    <li><a href="#" class="sidebar-link">Completed</a></li>
                </ul>
            </li>

            <li class="sidebar-label">System</li>

            @can('dashboard.view')
                <li class="sidebar-item">
                    <a href="{{ route('admin.design-references') }}" class="sidebar-link" target="_blank" rel="noopener">
                        <i class="bi bi-palette sidebar-icon"></i>
                        <span>Home Page Designs</span>
                    </a>
                </li>
            @endcan

            <li class="sidebar-item">
                <a href="#" class="sidebar-link">
                    <i class="bi bi-graph-up sidebar-icon"></i>
                    <span>Reports</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="#" class="sidebar-link">
                    <i class="bi bi-gear sidebar-icon"></i>
                    <span>Settings</span>
                </a>
            </li>
        </ul>
    </div>
</aside>
