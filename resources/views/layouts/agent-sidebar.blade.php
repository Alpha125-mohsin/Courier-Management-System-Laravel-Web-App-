<div class="sidebar">
    <div class="logo">
        <h4><i class="fas fa-user-tie me-2"></i> Agent Portal</h4>
        <small class="text-muted">
            @if(auth()->check() && auth()->user()->agent && auth()->user()->agent->branch)
                {{ auth()->user()->agent->branch->city }} Branch
            @else
                Courier System
            @endif
        </small>
    </div>
    
    <!-- Agent Info Card -->
    <div class="agent-info-card p-3 mb-3 bg-light rounded">
        <div class="d-flex align-items-center">
            <div class="avatar me-3">
                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            </div>
            <div>
                <h6 class="mb-0">{{ auth()->user()->name }}</h6>
                <small class="text-muted">
                    @if(auth()->user()->agent)
                        <i class="fas fa-id-badge me-1"></i> {{ auth()->user()->agent->agent_code }}
                    @endif
                </small>
                <br>
                <small class="text-success">
                    <i class="fas fa-circle me-1"></i> Online
                </small>
            </div>
        </div>
    </div>
    
    <nav class="nav flex-column p-3">
        <!-- Dashboard -->
        <a href="{{ route('agent.dashboard') }}" class="nav-link {{ request()->routeIs('agent.dashboard') ? 'active' : '' }}">
            <i class="fas fa-tachometer-alt me-2"></i> Dashboard
        </a>
        
        <div class="mt-3 text-uppercase small text-muted">Courier Operations</div>
        
        <!-- All Couriers -->
        <a href="{{ route('agent.couriers.index') }}" class="nav-link {{ request()->routeIs('agent.couriers.index') ? 'active' : '' }}">
            <i class="fas fa-boxes me-2"></i> All Couriers
            @if(auth()->user()->agent && auth()->user()->agent->couriers()->where('status', 'booked')->count() > 0)
                <span class="badge bg-danger float-end">{{ auth()->user()->agent->couriers()->where('status', 'booked')->count() }}</span>
            @endif
        </a>
        
        <!-- Create New Courier -->
        <a href="{{ route('agent.couriers.create') }}" class="nav-link {{ request()->routeIs('agent.couriers.create') ? 'active' : '' }}">
            <i class="fas fa-plus-circle me-2"></i> New Courier
        </a>
        
        <!-- Branch Couriers -->
        <a href="{{ route('agent.branch.couriers') }}" class="nav-link {{ request()->routeIs('agent.branch.couriers') ? 'active' : '' }}">
            <i class="fas fa-building me-2"></i> Branch Couriers
        </a>
        
        <!-- Courier Statuses -->
        <div class="accordion" id="courierStatusAccordion">
            <div class="accordion-item border-0">
                <h2 class="accordion-header">
                    <button class="nav-link accordion-button collapsed p-0 bg-transparent" 
                            type="button" 
                            data-bs-toggle="collapse" 
                            data-bs-target="#statusCollapse">
                        <i class="fas fa-list-alt me-2"></i> Courier Status
                        <i class="fas fa-chevron-down ms-auto"></i>
                    </button>
                </h2>
                <div id="statusCollapse" class="accordion-collapse collapse" data-bs-parent="#courierStatusAccordion">
                    <div class="accordion-body p-0 ps-4">
                        <a href="{{ route('agent.couriers.index') }}?status=booked" 
                           class="nav-link {{ request()->get('status') == 'booked' ? 'active' : '' }}">
                            <i class="fas fa-calendar-plus me-2"></i> Booked
                            @if(auth()->user()->agent)
                                <span class="badge bg-warning float-end">{{ auth()->user()->agent->couriers()->where('status', 'booked')->count() }}</span>
                            @endif
                        </a>
                        <a href="{{ route('agent.couriers.index') }}?status=in_transit" 
                           class="nav-link {{ request()->get('status') == 'in_transit' ? 'active' : '' }}">
                            <i class="fas fa-truck me-2"></i> In Transit
                            @if(auth()->user()->agent)
                                <span class="badge bg-info float-end">{{ auth()->user()->agent->couriers()->where('status', 'in_transit')->count() }}</span>
                            @endif
                        </a>
                        <a href="{{ route('agent.couriers.index') }}?status=out_for_delivery" 
                           class="nav-link {{ request()->get('status') == 'out_for_delivery' ? 'active' : '' }}">
                            <i class="fas fa-shipping-fast me-2"></i> Out for Delivery
                            @if(auth()->user()->agent)
                                <span class="badge bg-primary float-end">{{ auth()->user()->agent->couriers()->where('status', 'out_for_delivery')->count() }}</span>
                            @endif
                        </a>
                        <a href="{{ route('agent.couriers.index') }}?status=delivered" 
                           class="nav-link {{ request()->get('status') == 'delivered' ? 'active' : '' }}">
                            <i class="fas fa-check-circle me-2"></i> Delivered
                            @if(auth()->user()->agent)
                                <span class="badge bg-success float-end">{{ auth()->user()->agent->couriers()->where('status', 'delivered')->count() }}</span>
                            @endif
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mt-3 text-uppercase small text-muted">Reports</div>
        
        <!-- Branch Report -->
        <a href="{{ route('agent.branch.report') }}" class="nav-link {{ request()->routeIs('agent.branch.report') ? 'active' : '' }}">
            <i class="fas fa-chart-pie me-2"></i> Branch Report
        </a>
        
        <!-- Daily Report -->
        <a href="{{ route('agent.couriers.index') }}?date={{ date('Y-m-d') }}" 
           class="nav-link {{ request()->get('date') == date('Y-m-d') ? 'active' : '' }}">
            <i class="fas fa-calendar-day me-2"></i> Today's Couriers
        </a>
        
        <div class="mt-3 text-uppercase small text-muted">Profile</div>
        
        <!-- Agent Profile -->
        <a href="{{ route('agent.profile') }}" class="nav-link {{ request()->routeIs('agent.profile') ? 'active' : '' }}">
            <i class="fas fa-user-circle me-2"></i> My Profile
        </a>
        
        <!-- My Performance -->
        <a href="{{ route('agent.profile') }}#performance" class="nav-link">
            <i class="fas fa-chart-line me-2"></i> My Performance
        </a>
        
        <hr class="text-muted">
        
        <!-- Quick Track -->
        <a href="{{ route('track') }}" class="nav-link">
            <i class="fas fa-search me-2"></i> Track Courier
        </a>
        
        <!-- Logout -->
        <a href="{{ route('logout') }}" class="nav-link text-danger"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="fas fa-sign-out-alt me-2"></i> Logout
        </a>
        
        <!-- Hidden Logout Form -->
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </nav>
    
    <!-- Agent Stats Footer -->
    <div class="sidebar-footer p-3 border-top">
        <div class="row text-center">
            <div class="col-6 border-end">
                <small class="text-muted d-block">Today's</small>
                <strong class="text-primary" id="todaysCount">
                    {{ auth()->user()->agent ? auth()->user()->agent->couriers()->whereDate('created_at', today())->count() : 0 }}
                </strong>
            </div>
            <div class="col-6">
                <small class="text-muted d-block">Delivered</small>
                <strong class="text-success" id="deliveredCount">
                    {{ auth()->user()->agent ? auth()->user()->agent->couriers()->where('status', 'delivered')->count() : 0 }}
                </strong>
            </div>
        </div>
    </div>
</div>

<style>
    .agent-info-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        margin: 10px;
    }
    
    .agent-info-card .avatar {
        border: 3px solid rgba(255, 255, 255, 0.3);
    }
    
    .agent-info-card h6 {
        color: white;
    }
    
    .agent-info-card small {
        color: rgba(255, 255, 255, 0.8);
    }
    
    .accordion-button {
        color: #6c757d;
        font-weight: 500;
        box-shadow: none !important;
    }
    
    .accordion-button:not(.collapsed) {
        color: #0d6efd;
        background-color: transparent;
    }
    
    .sidebar-footer {
        background-color: #f8f9fa;
    }
    
    .nav-link {
        transition: all 0.3s ease;
        border-radius: 5px;
        margin-bottom: 2px;
    }
    
    .nav-link:hover {
        background-color: rgba(13, 110, 253, 0.1);
        transform: translateX(5px);
    }
    
    .nav-link.active {
        background-color: #0d6efd;
        color: white !important;
        box-shadow: 0 2px 5px rgba(13, 110, 253, 0.3);
    }
</style>

<script>
    // Auto-refresh counts every 30 seconds
    function refreshAgentStats() {
        fetch('{{ route("agent.dashboard") }}?stats=mini')
            .then(response => response.json())
            .then(data => {
                document.getElementById('todaysCount').textContent = data.today || 0;
                document.getElementById('deliveredCount').textContent = data.delivered || 0;
            });
    }
    
    // Refresh every 30 seconds
    setInterval(refreshAgentStats, 30000);
</script>