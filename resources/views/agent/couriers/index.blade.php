@extends('layouts.agent')

@section('title', 'My Couriers')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="mb-0">My Couriers</h2>
                <a href="{{ route('agent.couriers.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus-circle me-2"></i> New Courier
                </a>
            </div>
            <p class="text-muted mb-0">Showing couriers for {{ Auth::user()->agent->branch->city }} branch</p>
        </div>
    </div>
    
    <!-- Quick Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Total</h6>
                        <h3 class="mb-0">{{ $couriers->total() }}</h3>
                    </div>
                    <div class="stat-icon" style="background: #9b59b6;">
                        <i class="fas fa-box"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Pending</h6>
                        <h3 class="mb-0">{{ $couriers->where('status', 'booked')->count() }}</h3>
                    </div>
                    <div class="stat-icon" style="background: #f39c12;">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">In Transit</h6>
                        <h3 class="mb-0">{{ $couriers->where('status', 'in_transit')->count() }}</h3>
                    </div>
                    <div class="stat-icon" style="background: #3498db;">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Delivered</h6>
                        <h3 class="mb-0">{{ $couriers->where('status', 'delivered')->count() }}</h3>
                    </div>
                    <div class="stat-icon" style="background: #27ae60;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Courier List -->
    <div class="row">
        <div class="col-12">
            <div class="stat-card">
                @if($couriers->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Tracking No</th>
                                    <th>Sender</th>
                                    <th>Receiver</th>
                                    <th>From/To</th>
                                    <th>Status</th>
                                    <th>Payment</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($couriers as $courier)
                                <tr>
                                    <td>
                                        <strong>{{ $courier->tracking_no }}</strong><br>
                                        <small class="text-muted">{{ $courier->courier_type }}</small>
                                    </td>
                                    <td>{{ $courier->sender->name }}</td>
                                    <td>{{ $courier->receiver->name }}</td>
                                    <td>
                                        <small>
                                            {{ $courier->from_branch }} → {{ $courier->to_branch }}
                                        </small>
                                    </td>
                                    <td>
                                        <span class="status-badge status-{{ $courier->status }}">
                                            {{ str_replace('_', ' ', $courier->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="small">
                                            <strong>Rs. {{ number_format($courier->price, 2) }}</strong><br>
                                            @if($courier->payment_status == 'paid')
                                                <span class="badge bg-success">Paid</span>
                                            @elseif($courier->payment_status == 'partial')
                                                <span class="badge bg-warning">Partial</span>
                                            @else
                                                <span class="badge bg-danger">Unpaid</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>{{ $courier->booking_date->format('d/m/Y') }}</td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('agent.couriers.show', $courier->id) }}" 
                                               class="btn btn-info" 
                                               title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <button class="btn btn-warning" 
                                                    title="Update Status"
                                                    onclick="updateStatus({{ $courier->id }}, '{{ $courier->status }}')">
                                                <i class="fas fa-sync"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-3">
                        {{ $couriers->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
                        <h5 class="text-muted">No couriers found</h5>
                        <p class="text-muted">You haven't created any couriers yet</p>
                        <a href="{{ route('agent.couriers.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus-circle me-2"></i> Create Your First Courier
                        </a>
                    </div>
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
                <form id="statusForm" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="status" class="form-label">Status *</label>
                        <select class="form-select" id="modalStatus" name="status" required>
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
                        <input type="text" class="form-control" id="modalLocation" name="location" 
                               placeholder="Current location">
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="modalDescription" name="description" 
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

<script>
    function updateStatus(courierId, currentStatus) {
        // Set form action
        document.getElementById('statusForm').action = `/agent/couriers/${courierId}/status`;
        
        // Set current status as selected
        document.getElementById('modalStatus').value = currentStatus;
        
        // Show modal
        new bootstrap.Modal(document.getElementById('statusModal')).show();
    }
</script>
@endsection