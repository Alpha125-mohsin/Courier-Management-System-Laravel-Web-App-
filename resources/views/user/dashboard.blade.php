@extends('layouts.user')

@section('title', 'User Dashboard')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="mb-0">Welcome, {{ Auth::user()->name }}</h2>
            <p class="text-muted">Track and manage your couriers</p>
        </div>
    </div>
    
    <!-- Quick Track -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="stat-card">
                <h5 class="mb-3">Quick Track Your Courier</h5>
                <div class="row">
                    <div class="col-md-8">
                        <div class="input-group">
                            <input type="text" 
                                   class="form-control form-control-lg" 
                                   id="trackingNumber" 
                                   placeholder="Enter tracking number (e.g., TRK202401010001)">
                            <button class="btn btn-primary btn-lg" onclick="quickTrack()">
                                <i class="fas fa-search me-2"></i> Track Now
                            </button>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <a href="{{ route('track') }}" class="btn btn-outline-primary btn-lg w-100">
                            <i class="fas fa-search-location me-2"></i> Advanced Track
                        </a>
                    </div>
                </div>
                
                <div class="mt-3" id="trackingResult"></div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- Sent Couriers -->
        <div class="col-lg-6 mb-4">
            <div class="stat-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Recent Sent Couriers</h5>
                    <a href="{{ route('user.couriers') }}" class="btn btn-sm btn-primary">View All</a>
                </div>
                
                @if($sentCouriers->count() > 0)
                    <div class="list-group">
                        @foreach($sentCouriers as $courier)
                        <div class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">{{ $courier->tracking_no }}</h6>
                                <small class="text-muted">{{ $courier->booking_date->format('d M') }}</small>
                            </div>
                            <p class="mb-1">
                                To: {{ $courier->receiver->name }} ({{ $courier->to_branch }})
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="status-badge status-{{ $courier->status }}">
                                    {{ str_replace('_', ' ', $courier->status) }}
                                </span>
                                <div>
                                    <a href="{{ route('user.print', $courier->tracking_no) }}" 
                                       class="btn btn-sm btn-outline-primary" 
                                       target="_blank">
                                        <i class="fas fa-print"></i>
                                    </a>
                                    <a href="{{ route('track') }}?tracking_no={{ $courier->tracking_no }}" 
                                       class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No sent couriers found</p>
                    </div>
                @endif
            </div>
        </div>
        
        <!-- Received Couriers -->
        <div class="col-lg-6 mb-4">
            <div class="stat-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Recent Received Couriers</h5>
                    <a href="{{ route('user.couriers') }}" class="btn btn-sm btn-primary">View All</a>
                </div>
                
                @if($receivedCouriers->count() > 0)
                    <div class="list-group">
                        @foreach($receivedCouriers as $courier)
                        <div class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">{{ $courier->tracking_no }}</h6>
                                <small class="text-muted">{{ $courier->booking_date->format('d M') }}</small>
                            </div>
                            <p class="mb-1">
                                From: {{ $courier->sender->name }} ({{ $courier->from_branch }})
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="status-badge status-{{ $courier->status }}">
                                    {{ str_replace('_', ' ', $courier->status) }}
                                </span>
                                <div>
                                    <a href="{{ route('user.print', $courier->tracking_no) }}" 
                                       class="btn btn-sm btn-outline-primary" 
                                       target="_blank">
                                        <i class="fas fa-print"></i>
                                    </a>
                                    <a href="{{ route('track') }}?tracking_no={{ $courier->tracking_no }}" 
                                       class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No received couriers found</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Courier Statistics -->
    <div class="row">
        <div class="col-12">
            <div class="stat-card">
                <h5 class="mb-3">Your Courier Statistics</h5>
                <div class="row text-center">
                    <div class="col-md-3 mb-3">
                        <div class="display-6 text-primary">
                            {{ $sentCouriers->count() + $receivedCouriers->count() }}
                        </div>
                        <small class="text-muted">Total Couriers</small>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="display-6 text-success">
                            {{ $sentCouriers->where('status', 'delivered')->count() + $receivedCouriers->where('status', 'delivered')->count() }}
                        </div>
                        <small class="text-muted">Delivered</small>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="display-6 text-warning">
                            {{ $sentCouriers->where('status', 'in_transit')->count() + $receivedCouriers->where('status', 'in_transit')->count() }}
                        </div>
                        <small class="text-muted">In Transit</small>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="display-6 text-info">
                            {{ $sentCouriers->where('status', 'booked')->count() + $receivedCouriers->where('status', 'booked')->count() }}
                        </div>
                        <small class="text-muted">Booked</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function quickTrack() {
        const trackingNo = document.getElementById('trackingNumber').value;
        if (!trackingNo) {
            alert('Please enter tracking number');
            return;
        }
        
        document.getElementById('trackingResult').innerHTML = `
            <div class="alert alert-info">
                <i class="fas fa-spinner fa-spin me-2"></i> Tracking...
            </div>
        `;
        
        fetch('{{ route("quick.track") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ tracking_no: trackingNo })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('trackingResult').innerHTML = `
                    <div class="alert alert-success">
                        <h6>Tracking Result:</h6>
                        <p><strong>Tracking No:</strong> ${data.data.tracking_no}</p>
                        <p><strong>Status:</strong> <span class="status-badge status-${data.data.status}">
                            ${data.data.status.replace('_', ' ').toUpperCase()}
                        </span></p>
                        <p><strong>Current Location:</strong> ${data.data.current_location || 'N/A'}</p>
                        <p><strong>Expected Delivery:</strong> ${data.data.expected_delivery_date}</p>
                        <a href="/track?tracking_no=${data.data.tracking_no}" class="btn btn-sm btn-primary">
                            View Full Details
                        </a>
                    </div>
                `;
            } else {
                document.getElementById('trackingResult').innerHTML = `
                    <div class="alert alert-danger">
                        ${data.message}
                    </div>
                `;
            }
        });
    }
</script>
@endsection