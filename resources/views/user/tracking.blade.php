@extends('layouts.agent')


@section('title', 'Track Courier')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="tracking-container">
                <div class="text-center mb-4">
                    <h2 class="mb-3"><i class="fas fa-search-location text-primary"></i> Track Your Courier</h2>
                    <p class="text-muted">Enter your tracking number to get real-time updates</p>
                </div>
                
                <form action="{{ route('track.courier') }}" method="POST">
                    @csrf
                    
                    <!-- <div class="mb-4">
                        <label for="tracking_no" class="form-label">Tracking Number</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-barcode"></i></span>
                            <input type="text" 
                                   class="form-control form-control-lg" 
                                   id="tracking_no" 
                                   name="tracking_no" 
                                   placeholder="Enter tracking number (e.g., TRK202401010001)"
                                   required
                                   value="{{ old('tracking_no') }}">
                        </div>
                        @error('tracking_no')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div> -->
                    
                    @if(!Auth::check())
                    <div class="mb-4">
                        <label for="phone" class="form-label">Phone Number (Optional)</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-phone"></i></span>
                            <input type="text" 
                                   class="form-control" 
                                   id="phone" 
                                   name="phone" 
                                   placeholder="Enter your phone number for verification"
                                   value="{{ old('phone') }}">
                        </div>
                        <small class="text-muted">Required if you're not logged in</small>
                    </div>
                    @endif
                    
                    <div class="d-grid">
                        
                    </div>
                </form>
                
                <div class="mt-4" id="tracking-result"></div>
                
                <div class="mt-5">
                    <h5 class="mb-3">Quick Track</h5>
                    <div class="input-group">
                        <input type="text" 
                               class="form-control" 
                               id="quick-track-input" 
                               placeholder="Enter tracking number for quick status">
                        <button class="btn btn-outline-primary" onclick="quickTrack()">
                            <i class="fas fa-bolt"></i> Quick Check
                        </button>
                    </div>
                </div>
                
                <div class="mt-4">
                    <h5 class="mb-3">Status Guide</h5>
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <span class="status-badge status-booked me-2">Booked</span>
                            <small class="text-muted">Courier has been booked</small>
                        </div>
                        <div class="col-md-6 mb-2">
                            <span class="status-badge status-in_transit me-2">In Transit</span>
                            <small class="text-muted">Courier is on the way</small>
                        </div>
                        <div class="col-md-6 mb-2">
                            <span class="status-badge status-out_for_delivery me-2">Out for Delivery</span>
                            <small class="text-muted">Courier is out for delivery</small>
                        </div>
                        <div class="col-md-6 mb-2">
                            <span class="status-badge status-delivered me-2">Delivered</span>
                            <small class="text-muted">Courier has been delivered</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection