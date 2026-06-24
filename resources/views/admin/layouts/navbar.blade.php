<nav class="admin-navbar">
    <div class="navbar-left">
        <button class="sidebar-toggle" @click="sidebarOpen = !sidebarOpen">
            <i class="bi bi-list"></i>
        </button>
        <h1 class="navbar-page-title">@yield('title', 'Dashboard')</h1>
        
        <div class="navbar-search">
            <i class="bi bi-search navbar-search-icon"></i>
            <input type="text" class="form-control" placeholder="Search manufacturers, products, orders...">
        </div>
    </div>

    <div class="navbar-right">
        <button class="navbar-action">
            <i class="bi bi-bell"></i>
            <span class="navbar-badge"></span>
        </button>
        
        <div class="dropdown">
            <button class="user-profile" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div class="user-info">
                    <span class="user-name">{{ auth()->user()->name }}</span>
                    <span class="user-role">{{ auth()->user()->getRoleNames()->first() ?? 'User' }}</span>
                </div>
            </button>
            <ul class="dropdown-menu dropdown-menu-end mt-2">
                <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i> Profile</a></li>
                <li><a class="dropdown-item" href="#"><i class="bi bi-key me-2"></i> Change Password</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><form method="POST" action="{{ route('logout') }}">@csrf<button class="dropdown-item text-danger" type="submit"><i class="bi bi-box-arrow-right me-2"></i> Logout</button></form></li>
            </ul>
        </div>
    </div>
</nav>
