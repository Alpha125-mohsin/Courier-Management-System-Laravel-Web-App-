<div class="sidebar">
    <div class="logo">
        <h4><i class="fas fa-shipping-fast me-2"></i> Courier System</h4>
        <small class="text-muted">Admin Panel</small>
    </div>
    
    <nav class="nav flex-column p-3">
        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fas fa-tachometer-alt me-2"></i> Dashboard
        </a>
        
        <div class="mt-3 text-uppercase small text-muted">Management</div>
        
        <a href="{{ route('admin.agents.index') }}" class="nav-link {{ request()->routeIs('admin.agents.*') ? 'active' : '' }}">
            <i class="fas fa-users me-2"></i> Agents
        </a>
        
        <a href="{{ route('admin.customers.index') }}" class="nav-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
            <i class="fas fa-user-tie me-2"></i> Customers
        </a>
        
        <a href="{{ route('admin.couriers.index') }}" class="nav-link {{ request()->routeIs('admin.couriers.*') ? 'active' : '' }}">
            <i class="fas fa-box me-2"></i> Couriers
        </a>
        
        <div class="mt-3 text-uppercase small text-muted">Reports</div>
        
        <a href="{{ route('admin.reports.index') }}" class="nav-link {{ request()->routeIs('admin.reports.index') ? 'active' : '' }}">
            <i class="fas fa-chart-bar me-2"></i> Reports
        </a>
        
       
        
     
        
        <div class="mt-3 text-uppercase small text-muted">Settings</div>
        
        <a href="{{ route('admin.profile') }}" class="nav-link {{ request()->routeIs('admin.profile') ? 'active' : '' }}">
            <i class="fas fa-cog me-2"></i> Profile
        </a>
        
        <hr class="text-muted">
        
        <a href="{{ route('track') }}" class="nav-link">
            <i class="fas fa-search me-2"></i> Track Courier
        </a>
        
        <a href="{{ route('logout') }}" class="nav-link"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="fas fa-sign-out-alt me-2"></i> Logout
        </a>
    </nav>
</div>