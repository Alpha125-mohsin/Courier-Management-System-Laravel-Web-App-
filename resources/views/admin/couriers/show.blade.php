@extends('layouts.admin')

@section('title', 'Courier Details')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-0">Courier Details</h2>
                    <p class="text-muted mb-0">Tracking No: {{ $courier->tracking_no }}</p>
                </div>
                <div class="btn-group">
                    <a href="{{ route('admin.couriers.edit', $courier->id) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i> Edit
                    </a>
                    <a href="{{ route('admin.couriers.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i> Back
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- Courier Information -->
        <div class="col-lg-8">
            <div class="row">
                <!-- Sender Info -->
                <div class="col-md-6 mb-4">
                    <div class="stat-card h-100">
                        <h5 class="mb-3">
                            <i class="fas fa-user-circle text-primary me-2"></i> Sender Information
                        </h5>
                        <div class="mb-3">
                            <h6>{{ $courier->sender->name }}</h6>
                            <p class="mb-1">
                                <i class="fas fa-phone text-muted me-2"></i>
                                {{ $courier->sender->phone }}
                            </p>
                            <p class="mb-1">
                                <i class="fas fa-envelope text-muted me-2"></i>
                                {{ $courier->sender->email ?? 'N/A' }}
                            </p>
                            <p class="mb-1">
                                <i class="fas fa-map-marker-alt text-muted me-2"></i>
                                {{ $courier->sender->address }}, {{ $courier->sender->city }}
                            </p>
                        </div>
                        <div class="mt-3">
                            <span class="badge bg-info">Total Shipments: {{ $courier->sender->total_shipments }}</span>
                        </div>
                    </div>
                </div>
                
                <!-- Receiver Info -->
                <div class="col-md-6 mb-4">
                    <div class="stat-card h-100">
                        <h5 class="mb-3">
                            <i class="fas fa-user-circle text-success me-2"></i> Receiver Information
                        </h5>
                        <div class="mb-3">
                            <h6>{{ $courier->receiver->name }}</h6>
                            <p class="mb-1">
                                <i class="fas fa-phone text-muted me-2"></i>
                                {{ $courier->receiver->phone }}
                            </p>
                            <p class="mb-1">
                                <i class="fas fa-envelope text-muted me-2"></i>
                                {{ $courier->receiver->email ?? 'N/A' }}
                            </p>
                            <p class="mb-1">
                                <i class="fas fa-map-marker-alt text-muted me-2"></i>
                                {{ $courier->receiver->address }}, {{ $courier->receiver->city }}
                            </p>
                        </div>
                        <div class="mt-3">
                            <span class="badge bg-success">Customer Code: {{ $courier->receiver->customer_code }}</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Shipment Details -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="stat-card">
                        <h5 class="mb-3">
                            <i class="fas fa-box text-warning me-2"></i> Shipment Details
                        </h5>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Tracking Number</label>
                                <div class="form-control bg-light">{{ $courier->tracking_no }}</div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Courier Type</label>
                                <div class="form-control bg-light">{{ $courier->courier_type }}</div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Weight</label>
                                <div class="form-control bg-light">{{ $courier->weight }} kg</div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">From Branch</label>
                                <div class="form-control bg-light">{{ $courier->from_branch }}</div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">To Branch</label>
                                <div class="form-control bg-light">{{ $courier->to_branch }}</div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Current Location</label>
                                <div class="form-control bg-light">{{ $courier->current_location ?? 'N/A' }}</div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Price</label>
                                <div class="form-control bg-light">Rs. {{ number_format($courier->price, 2) }}</div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Payment Status</label>
                                <div class="form-control bg-light">
                                    <span class="badge bg-{{ $courier->payment_status == 'paid' ? 'success' : ($courier->payment_status == 'partial' ? 'warning' : 'danger') }}">
                                        {{ ucfirst($courier->payment_status) }}
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Status</label>
                                <div class="form-control bg-light">
                                    <span class="status-badge status-{{ $courier->status }}">
                                        {{ str_replace('_', ' ', $courier->status) }}
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Booking Date</label>
                                <div class="form-control bg-light">{{ $courier->booking_date->format('d M Y') }}</div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Expected Delivery</label>
                                <div class="form-control bg-light">{{ $courier->expected_delivery_date->format('d M Y') }}</div>
                            </div>
                            @if($courier->actual_delivery_date)
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Actual Delivery</label>
                                <div class="form-control bg-light">{{ $courier->actual_delivery_date->format('d M Y') }}</div>
                            </div>
                            @endif
                        </div>
                        
                        @if($courier->description)
                        <div class="mt-3">
                            <label class="form-label">Description</label>
                            <div class="form-control bg-light">{{ $courier->description }}</div>
                        </div>
                        @endif
                        
                        @if($courier->notes)
                        <div class="mt-3">
                            <label class="form-label">Notes</label>
                            <div class="form-control bg-light">{{ $courier->notes }}</div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- Status Timeline -->
            <div class="row">
                <div class="col-12">
                    <div class="stat-card">
                        <h5 class="mb-3">
                            <i class="fas fa-history text-info me-2"></i> Status Timeline
                        </h5>
                        <div class="status-timeline">
                            @foreach($courier->statusLogs as $log)
                            <div class="status-point {{ $loop->first ? 'active' : '' }}">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1">{{ str_replace('_', ' ', ucfirst($log->status)) }}</h6>
                                        @if($log->location)
                                            <p class="mb-1 small">
                                                <i class="fas fa-map-marker-alt me-1"></i>
                                                {{ $log->location }}
                                            </p>
                                        @endif
                                        @if($log->description)
                                            <p class="mb-1 small">{{ $log->description }}</p>
                                        @endif
                                    </div>
                                    <div class="text-end">
                                        <small class="text-muted">{{ $log->created_at->format('d M Y') }}</small><br>
                                        <small class="text-muted">{{ $log->created_at->format('h:i A') }}</small><br>
                                        <small class="text-muted">By: {{ $log->updatedBy->name }}</small>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Agent Information -->
            <div class="stat-card mb-4">
                <h5 class="mb-3">
                    <i class="fas fa-user-tie text-primary me-2"></i> Assigned Agent
                </h5>
                <div class="text-center mb-3">
                    <div class="avatar-placeholder mb-3" style="width: 80px; height: 80px; margin: 0 auto;">
                        <i class="fas fa-user-circle fa-4x text-primary"></i>
                    </div>
                    <h5>{{ $courier->agent->user->name }}</h5>
                    <p class="text-muted mb-1">{{ $courier->agent->designation }}</p>
                    <p class="mb-1">
                        <i class="fas fa-id-card me-1"></i>
                        {{ $courier->agent->agent_code }}
                    </p>
                    <p class="mb-1">
                        <i class="fas fa-building me-1"></i>
                        {{ $courier->agent->branch->name }}
                    </p>
                    <p class="mb-0">
                        <i class="fas fa-phone me-1"></i>
                        {{ $courier->agent->user->phone }}
                    </p>
                </div>
                <div class="text-center">
                    <span class="badge bg-{{ $courier->agent->status == 'active' ? 'success' : 'danger' }}">
                        {{ ucfirst($courier->agent->status) }}
                    </span>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="stat-card mb-4">
                <h5 class="mb-3">Quick Actions</h5>
                <div class="d-grid gap-2">
                    <button class="btn btn-primary" onclick="printDetails()">
                        <i class="fas fa-print me-2"></i> Print Details
                    </button>
                    <a href="{{ route('track') }}?tracking_no={{ $courier->tracking_no }}" 
                       target="_blank" 
                       class="btn btn-info">
                        <i class="fas fa-external-link-alt me-2"></i> Public Tracking
                    </a>
                    <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#statusModal">
                        <i class="fas fa-sync me-2"></i> Update Status
                    </button>
                    <button class="btn btn-danger" onclick="confirmDelete({{ $courier->id }})">
                        <i class="fas fa-trash me-2"></i> Delete Courier
                    </button>
                    <form id="delete-form-{{ $courier->id }}" 
                          action="{{ route('admin.couriers.destroy', $courier->id) }}" 
                          method="POST" 
                          class="d-none">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            </div>
            
            <!-- SMS Logs -->
            <div class="stat-card">
                <h5 class="mb-3">
                    <i class="fas fa-sms text-success me-2"></i> SMS Notifications
                </h5>
                @if($courier->smsLogs->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($courier->smsLogs->take(5) as $sms)
                        <div class="list-group-item px-0">
                            <div class="d-flex justify-content-between">
                                <small class="text-muted">{{ $sms->created_at->format('h:i A') }}</small>
                                <span class="badge bg-{{ $sms->status == 'sent' ? 'success' : 'danger' }}">
                                    {{ ucfirst($sms->status) }}
                                </span>
                            </div>
                            <p class="mb-1 small">{{ Str::limit($sms->message, 50) }}</p>
                            <small class="text-muted">To: {{ $sms->phone_number }}</small>
                        </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted text-center mb-0">No SMS notifications sent yet</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Status Update Modal -->
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update Courier Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('admin.couriers.status.update', $courier->id) }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="status" class="form-label">Status *</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="">Select Status</option>
                            <option value="booked">Booked</option>
                            <option value="in_transit">In Transit</option>
                            <option value="out_for_delivery">Out for Delivery</option>
                            <option value="delivered">Delivered</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="location" class="form-label">Location</label>
                        <input type="text" class="form-control" id="location" name="location" 
                               placeholder="Current location">
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" 
                                  rows="3" placeholder="Status update description"></textarea>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i> Update Status
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .status-timeline {
        position: relative;
        padding-left: 30px;
    }
    
    .status-timeline:before {
        content: '';
        position: absolute;
        left: 15px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #e0e0e0;
    }
    
    .status-point {
        position: relative;
        margin-bottom: 25px;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 8px;
        border-left: 4px solid #3498db;
    }
    
    .status-point.active {
        border-left-color: #27ae60;
        background: #e8f5e9;
    }
    
    .status-point:before {
        content: '';
        position: absolute;
        left: -28px;
        top: 20px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #3498db;
        border: 2px solid white;
        box-shadow: 0 0 0 2px #3498db;
    }
    
    .status-point.active:before {
        background: #27ae60;
        box-shadow: 0 0 0 2px #27ae60;
    }
</style>

<script>
    function printDetails() {
        window.open('{{ route("user.print", $courier->tracking_no) }}', '_blank');
    }
    
    function confirmDelete(id) {
        if (confirm('Are you sure you want to delete this courier? This action cannot be undone.')) {
            document.getElementById(`delete-form-${id}`).submit();
        }
    }
</script>
@endsection