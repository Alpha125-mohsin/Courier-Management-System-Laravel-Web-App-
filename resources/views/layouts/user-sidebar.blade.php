<div class="sidebar">
    <div class="logo">
        <h4><i class="fas fa-user me-2"></i> Customer Portal</h4>
        <small class="text-muted">Track & Manage Your Shipments</small>
    </div>
    
    <!-- User Info Card -->
    <div class="user-info-card p-3 mb-3 bg-light rounded">
        <div class="d-flex align-items-center">
            <div class="avatar me-3">
                <img src="{{ auth()->user()->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&color=fff&background=667eea' }}" 
                     alt="{{ auth()->user()->name }}" 
                     class="rounded-circle" 
                     style="width: 50px; height: 50px; object-fit: cover;">
            </div>
            <div>
                <h6 class="mb-0">{{ auth()->user()->name }}</h6>
                <small class="text-muted">
                    <i class="fas fa-envelope me-1"></i> {{ auth()->user()->email }}
                </small>
                <br>
                <small class="text-muted">
                    <i class="fas fa-phone me-1"></i> {{ auth()->user()->phone ?? 'Not provided' }}
                </small>
            </div>
        </div>
    </div>
    
    <nav class="nav flex-column p-3">
        <!-- Dashboard -->
        <a href="{{ route('user.dashboard') }}" class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
            <i class="fas fa-home me-2"></i> Dashboard
        </a>
        
        <div class="mt-3 text-uppercase small text-muted">My Shipments</div>
        
        <!-- My Sent Couriers -->
        <a href="{{ route('user.couriers') }}?type=sent" 
           class="nav-link {{ request()->routeIs('user.couriers') && request()->get('type') == 'sent' ? 'active' : '' }}">
            <i class="fas fa-paper-plane me-2"></i> Sent Couriers
            @php
                $sentCount = auth()->user()->sentCouriers()->count();
                $pendingSentCount = auth()->user()->sentCouriers()
                    ->whereIn('status', ['booked', 'in_transit', 'out_for_delivery'])
                    ->count();
            @endphp
            @if($pendingSentCount > 0)
                <span class="badge bg-warning float-end">{{ $pendingSentCount }}</span>
            @endif
        </a>
        
        <!-- My Received Couriers -->
        <a href="{{ route('user.couriers') }}?type=received" 
           class="nav-link {{ request()->routeIs('user.couriers') && request()->get('type') == 'received' ? 'active' : '' }}">
            <i class="fas fa-inbox me-2"></i> Received Couriers
            @php
                $receivedCount = auth()->user()->receivedCouriers()->count();
                $pendingReceivedCount = auth()->user()->receivedCouriers()
                    ->whereIn('status', ['booked', 'in_transit', 'out_for_delivery'])
                    ->count();
            @endphp
            @if($pendingReceivedCount > 0)
                <span class="badge bg-warning float-end">{{ $pendingReceivedCount }}</span>
            @endif
        </a>
        
        <!-- Shipment Status Filters -->
        <div class="accordion" id="shipmentStatusAccordion">
            <div class="accordion-item border-0">
                <h2 class="accordion-header">
                    <button class="nav-link accordion-button collapsed p-0 bg-transparent" 
                            type="button" 
                            data-bs-toggle="collapse" 
                            data-bs-target="#userStatusCollapse">
                        <i class="fas fa-filter me-2"></i> Filter by Status
                        <i class="fas fa-chevron-down ms-auto"></i>
                    </button>
                </h2>
                <div id="userStatusCollapse" class="accordion-collapse collapse" data-bs-parent="#shipmentStatusAccordion">
                    <div class="accordion-body p-0 ps-4">
                        <a href="{{ route('user.couriers') }}?status=booked&type={{ request()->get('type', 'sent') }}" 
                           class="nav-link {{ request()->get('status') == 'booked' ? 'active' : '' }}">
                            <i class="fas fa-clock me-2"></i> Booked
                            <span class="badge bg-primary float-end">
                                {{ auth()->user()->sentCouriers()->where('status', 'booked')->count() }}
                            </span>
                        </a>
                        <a href="{{ route('user.couriers') }}?status=in_transit&type={{ request()->get('type', 'sent') }}" 
                           class="nav-link {{ request()->get('status') == 'in_transit' ? 'active' : '' }}">
                            <i class="fas fa-truck me-2"></i> In Transit
                            <span class="badge bg-info float-end">
                                {{ auth()->user()->sentCouriers()->where('status', 'in_transit')->count() }}
                            </span>
                        </a>
                        <a href="{{ route('user.couriers') }}?status=out_for_delivery&type={{ request()->get('type', 'sent') }}" 
                           class="nav-link {{ request()->get('status') == 'out_for_delivery' ? 'active' : '' }}">
                            <i class="fas fa-shipping-fast me-2"></i> Out for Delivery
                            <span class="badge bg-warning float-end">
                                {{ auth()->user()->sentCouriers()->where('status', 'out_for_delivery')->count() }}
                            </span>
                        </a>
                        <a href="{{ route('user.couriers') }}?status=delivered&type={{ request()->get('type', 'sent') }}" 
                           class="nav-link {{ request()->get('status') == 'delivered' ? 'active' : '' }}">
                            <i class="fas fa-check-circle me-2"></i> Delivered
                            <span class="badge bg-success float-end">
                                {{ auth()->user()->sentCouriers()->where('status', 'delivered')->count() }}
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Track -->
        <div class="mt-3">
            <div class="input-group">
                <input type="text" 
                       class="form-control form-control-sm" 
                       placeholder="Enter tracking number"
                       id="quickTrackInput"
                       value="{{ request()->get('tracking_no', '') }}">
                <button class="btn btn-sm btn-primary" onclick="quickTrack()">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </div>
        
        <div class="mt-3 text-uppercase small text-muted">Account</div>
        
        <!-- My Profile -->
        <a href="{{ route('user.profile') }}" class="nav-link {{ request()->routeIs('user.profile') ? 'active' : '' }}">
            <i class="fas fa-user-cog me-2"></i> My Profile
        </a>
        
        <!-- Change Password -->
        <a href="{{ route('user.profile') }}#password" class="nav-link">
            <i class="fas fa-key me-2"></i> Change Password
        </a>
        
        <!-- Billing -->
        <a href="{{ route('user.couriers') }}?payment_status=unpaid&type=sent" 
           class="nav-link {{ request()->get('payment_status') == 'unpaid' ? 'active' : '' }}">
            <i class="fas fa-credit-card me-2"></i> Billing
            @php
                $unpaidAmount = auth()->user()->sentCouriers()
                    ->whereIn('payment_status', ['unpaid', 'partial'])
                    ->sum('price');
            @endphp
            @if($unpaidAmount > 0)
                <span class="badge bg-danger float-end">₹{{ number_format($unpaidAmount) }}</span>
            @endif
        </a>
        
        <hr class="text-muted">
        
        <!-- Track Page -->
        <a href="{{ route('track') }}" class="nav-link">
            <i class="fas fa-search-location me-2"></i> Track Shipment
        </a>
        
        <!-- Support -->
        <a href="#" class="nav-link" onclick="openSupport()">
            <i class="fas fa-headset me-2"></i> Customer Support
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
    
    <!-- User Stats Footer -->
    <div class="sidebar-footer p-3 border-top">
        <div class="row text-center">
            <div class="col-4 border-end">
                <small class="text-muted d-block">Total</small>
                <strong class="text-primary">
                    {{ auth()->user()->totalCouriersCount() }}
                </strong>
            </div>
            <div class="col-4 border-end">
                <small class="text-muted d-block">Pending</small>
                <strong class="text-warning">
                    {{ auth()->user()->pendingCouriersCount() }}
                </strong>
            </div>
            <div class="col-4">
                <small class="text-muted d-block">Delivered</small>
                <strong class="text-success">
                    {{ auth()->user()->deliveredCouriersCount() }}
                </strong>
            </div>
        </div>
    </div>
</div>

<style>
    .user-info-card {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
        margin: 10px;
    }
    
    .user-info-card h6 {
        color: white;
    }
    
    .user-info-card small {
        color: rgba(89, 27, 27, 0.9);
    }
    
    .sidebar-footer strong {
        font-size: 1.2rem;
    }
    
    #quickTrackInput {
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
    }
    
    #quickTrackInput + .btn {
        border-top-left-radius: 0;
        border-bottom-left-radius: 0;
    }
    
    .nav-link {
        transition: all 0.3s ease;
        border-radius: 5px;
        margin-bottom: 2px;
    }
    
    .nav-link:hover {
        background-color: rgba(25, 135, 84, 0.1);
        transform: translateX(5px);
    }
    
    .nav-link.active {
        background-color: #198754;
        color: white !important;
        box-shadow: 0 2px 5px rgba(25, 135, 84, 0.3);
    }
</style>

<script>
    function quickTrack() {
        var trackingNo = document.getElementById('quickTrackInput').value.trim();
        if (!trackingNo) {
            Swal.fire('Error', 'Please enter a tracking number', 'error');
            return;
        }
        
        window.location.href = '{{ route("track") }}?tracking_no=' + trackingNo;
    }
    
    // Enter key for quick track
    document.getElementById('quickTrackInput').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            quickTrack();
        }
    });
    
    function openSupport() {
        Swal.fire({
            title: 'Customer Support',
            html: `
                <div class="text-start">
                    <p><strong>Need help?</strong> Contact our support team:</p>
                    <ul>
                        <li><i class="fas fa-phone text-primary me-2"></i> Phone: +1 234 567 8900</li>
                        <li><i class="fas fa-envelope text-primary me-2"></i> Email: support@courier.com</li>
                        <li><i class="fas fa-clock text-primary me-2"></i> Hours: 9AM - 6PM (Mon-Sat)</li>
                    </ul>
                </div>
            `,
            icon: 'info',
            confirmButtonText: 'Got it!'
        });
    }
</script>