@extends('layouts.agent')

@section('title', 'Courier Details - ' . ($courier->tracking_no ?? ''))

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h1 class="h3 mb-0">Courier Details</h1>
                    <p class="text-muted mb-0">View complete courier information and tracking history</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('agent.couriers.index') }}" class="btn btn-light border">
                        <i class="fas fa-arrow-left me-1"></i> Back to List
                    </a>
                    <button type="button" class="btn btn-primary" onclick="printDetails()">
                        <i class="fas fa-print me-1"></i> Print
                    </button>
                </div>
            </div>
            
            <!-- Tracking Header -->
            <div class="card border mb-3">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary-subtle p-3 rounded me-3">
                                    <i class="fas fa-box text-primary fa-2x"></i>
                                </div>
                                <div>
                                    <h2 class="mb-1">{{ $courier->tracking_no }}</h2>
                                    <div class="d-flex gap-3">
                                        <span class="badge bg-{{ $courier->status_color }} fs-6">
                                            {{ str_replace('_', ' ', $courier->status) }}
                                        </span>
                                        <span class="text-muted">
                                            <i class="fas fa-calendar me-1"></i>
                                            {{ $courier->booking_date->format('d M, Y') }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex justify-content-end h-100">
                                <div class="text-end">
                                    <h4 class="text-success mb-1">₹{{ number_format($courier->price, 2) }}</h4>
                                    <p class="text-muted mb-0">Total Amount</p>
                                    <div class="mt-2">
                                        <small class="text-muted">Type: </small>
                                        <span class="badge bg-secondary">{{ ucfirst($courier->courier_type) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="row">
        <!-- Left Column: Sender/Receiver Info -->
        <div class="col-lg-6 mb-4">
            <!-- Sender Information -->
            <div class="card border h-100">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-user me-2"></i>
                        Sender Information
                    </h5>
                </div>
                <div class="card-body">
                    @if($courier->sender)
                    <div class="row">
                        <div class="col-md-3 text-center mb-3">
                            <div class="bg-primary-subtle p-3 rounded-circle d-inline-block">
                                <i class="fas fa-user fa-2x text-primary"></i>
                            </div>
                        </div>
                        <div class="col-md-9">
                            <table class="table table-sm">
                                <tbody>
                                    <tr>
                                        <th width="30%">Name:</th>
                                        <td>{{ $courier->sender->name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Phone:</th>
                                        <td>
                                            <a href="tel:{{ $courier->sender->phone }}" class="text-decoration-none">
                                                <i class="fas fa-phone me-1"></i>
                                                {{ $courier->sender->phone }}
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Email:</th>
                                        <td>
                                            @if($courier->sender->email)
                                            <a href="mailto:{{ $courier->sender->email }}" class="text-decoration-none">
                                                <i class="fas fa-envelope me-1"></i>
                                                {{ $courier->sender->email }}
                                            </a>
                                            @else
                                            <span class="text-muted">Not provided</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Address:</th>
                                        <td>{{ $courier->sender->address ?? 'Not provided' }}</td>
                                    </tr>
                                    <tr>
                                        <th>City:</th>
                                        <td>{{ $courier->sender->city ?? 'Not provided' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @else
                    <div class="text-center py-4">
                        <i class="fas fa-user-slash fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Sender information not available</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column: Receiver Info -->
        <div class="col-lg-6 mb-4">
            <!-- Receiver Information -->
            <div class="card border h-100">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-user-check me-2"></i>
                        Receiver Information
                    </h5>
                </div>
                <div class="card-body">
                    @if($courier->receiver)
                    <div class="row">
                        <div class="col-md-3 text-center mb-3">
                            <div class="bg-success-subtle p-3 rounded-circle d-inline-block">
                                <i class="fas fa-user-check fa-2x text-success"></i>
                            </div>
                        </div>
                        <div class="col-md-9">
                            <table class="table table-sm">
                                <tbody>
                                    <tr>
                                        <th width="30%">Name:</th>
                                        <td>{{ $courier->receiver->name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Phone:</th>
                                        <td>
                                            <a href="tel:{{ $courier->receiver->phone }}" class="text-decoration-none">
                                                <i class="fas fa-phone me-1"></i>
                                                {{ $courier->receiver->phone }}
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Email:</th>
                                        <td>
                                            @if($courier->receiver->email)
                                            <a href="mailto:{{ $courier->receiver->email }}" class="text-decoration-none">
                                                <i class="fas fa-envelope me-1"></i>
                                                {{ $courier->receiver->email }}
                                            </a>
                                            @else
                                            <span class="text-muted">Not provided</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Address:</th>
                                        <td>{{ $courier->receiver->address ?? 'Not provided' }}</td>
                                    </tr>
                                    <tr>
                                        <th>City:</th>
                                        <td>{{ $courier->receiver->city ?? 'Not provided' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @else
                    <div class="text-center py-4">
                        <i class="fas fa-user-slash fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Receiver information not available</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Courier Details -->
    <div class="row">
        <div class="col-lg-8 mb-4">
            <!-- Courier Information -->
            <div class="card border h-100">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        Courier Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-sm">
                                <tbody>
                                    <tr>
                                        <th width="40%">Tracking Number:</th>
                                        <td>
                                            <span class="badge bg-primary">{{ $courier->tracking_no }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Booking Date:</th>
                                        <td>
                                            <i class="fas fa-calendar me-1 text-muted"></i>
                                            {{ $courier->booking_date->format('d M, Y') }}
                                            <small class="text-muted ms-2">{{ $courier->booking_date->format('h:i A') }}</small>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Courier Type:</th>
                                        <td>
                                            <span class="badge bg-secondary">
                                                {{ ucfirst($courier->courier_type) }}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Payment Mode:</th>
                                        <td>
                                            <span class="badge bg-info">
                                                {{ ucfirst($courier->payment_mode) }}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Delivery Type:</th>
                                        <td>
                                            @if($courier->delivery_type == 'express')
                                            <span class="badge bg-danger">
                                                <i class="fas fa-bolt me-1"></i>Express
                                            </span>
                                            @else
                                            <span class="badge bg-warning">Standard</span>
                                            @endif
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-sm">
                                <tbody>
                                    <tr>
                                        <th width="40%">Weight:</th>
                                        <td>
                                            <i class="fas fa-weight me-1 text-muted"></i>
                                            {{ number_format($courier->weight, 2) }} kg
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Dimensions:</th>
                                        <td>
                                            @if($courier->length && $courier->width && $courier->height)
                                            {{ $courier->length }} × {{ $courier->width }} × {{ $courier->height }} cm
                                            @else
                                            <span class="text-muted">Not specified</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Total Amount:</th>
                                        <td>
                                            <h5 class="text-success mb-0">₹{{ number_format($courier->price, 2) }}</h5>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Payment Status:</th>
                                        <td>
                                            @if($courier->payment_status == 'paid')
                                            <span class="badge bg-success">Paid</span>
                                            @else
                                            <span class="badge bg-warning">Pending</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Insurance:</th>
                                        <td>
                                            @if($courier->insurance_amount > 0)
                                            <span class="badge bg-info">Insured: ₹{{ number_format($courier->insurance_amount) }}</span>
                                            @else
                                            <span class="badge bg-secondary">Not Insured</span>
                                            @endif
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Branch Information -->
                    <div class="row mt-4 pt-3 border-top">
                        <div class="col-md-6">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <i class="fas fa-location-arrow me-2"></i>
                                        Pickup From
                                    </h6>
                                    <p class="mb-1 fw-semibold">{{ $courier->from_branch }}</p>
                                    @if($courier->sender && $courier->sender->address)
                                    <p class="text-muted small mb-0">{{ $courier->sender->address }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <i class="fas fa-map-marker-alt me-2"></i>
                                        Deliver To
                                    </h6>
                                    <p class="mb-1 fw-semibold">{{ $courier->to_branch }}</p>
                                    @if($courier->receiver && $courier->receiver->address)
                                    <p class="text-muted small mb-0">{{ $courier->receiver->address }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Additional Information -->
                    @if($courier->description || $courier->special_instructions)
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <i class="fas fa-sticky-note me-2"></i>
                                        Additional Information
                                    </h6>
                                    @if($courier->description)
                                    <div class="mb-2">
                                        <small class="text-muted d-block">Description:</small>
                                        <p class="mb-0">{{ $courier->description }}</p>
                                    </div>
                                    @endif
                                    @if($courier->special_instructions)
                                    <div>
                                        <small class="text-muted d-block">Special Instructions:</small>
                                        <p class="mb-0 text-danger">{{ $courier->special_instructions }}</p>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column: Status Timeline -->
        <div class="col-lg-4 mb-4">
            <!-- Status Timeline -->
            <div class="card border h-100">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-history me-2"></i>
                        Tracking History
                    </h5>
                </div>
                <div class="card-body">
                    @if($courier->statusLogs && count($courier->statusLogs) > 0)
                    <div class="timeline">
                        @foreach($courier->statusLogs->sortBy('created_at') as $log)
                        <div class="timeline-item {{ $loop->last ? 'active' : '' }}">
                            <div class="timeline-marker">
                                @if($loop->last)
                                <i class="fas fa-circle text-primary"></i>
                                @else
                                <i class="fas fa-check-circle text-success"></i>
                                @endif
                            </div>
                            <div class="timeline-content">
                                <div class="d-flex justify-content-between">
                                    <h6 class="mb-1">{{ ucfirst($log->status) }}</h6>
                                    <small class="text-muted">{{ $log->created_at->format('h:i A') }}</small>
                                </div>
                                <p class="text-muted small mb-1">{{ $log->created_at->format('d M, Y') }}</p>
                                @if($log->remarks)
                                <p class="small mb-0">{{ $log->remarks }}</p>
                                @endif
                                @if($log->location)
                                <small class="text-muted">
                                    <i class="fas fa-map-marker-alt me-1"></i>
                                    {{ $log->location }}
                                </small>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-4">
                        <i class="fas fa-history fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No tracking history available</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Quick Actions -->
            @if(in_array($courier->status, ['booked', 'in_transit', 'out_for_delivery']))
            <div class="card border mt-3">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-bolt me-2"></i>
                        Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('agent.couriers.update-status', $courier->id) }}" method="POST" id="updateStatusForm">
                        @csrf
                        @method('PATCH')
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Update Status</label>
                            <select class="form-select" name="status" id="statusSelect">
                                @if($courier->status == 'booked')
                                <option value="in_transit">In Transit</option>
                                <option value="out_for_delivery">Out for Delivery</option>
                                <option value="delivered">Delivered</option>
                                @elseif($courier->status == 'in_transit')
                                <option value="out_for_delivery">Out for Delivery</option>
                                <option value="delivered">Delivered</option>
                                @elseif($courier->status == 'out_for_delivery')
                                <option value="delivered">Delivered</option>
                                @endif
                                <option value="failed">Delivery Failed</option>
                                <option value="returned">Returned</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Remarks (Optional)</label>
                            <textarea class="form-control" name="remarks" rows="2" placeholder="Add any remarks..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Location (Optional)</label>
                            <input type="text" class="form-control" name="location" placeholder="Current location...">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-sync-alt me-1"></i>
                            Update Status
                        </button>
                    </form>
                </div>
            </div>
            @endif

            <!-- Agent Information -->
            <div class="card border mt-3">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-user-tie me-2"></i>
                        Assigned Agent
                    </h5>
                </div>
                <div class="card-body">
                    @if($courier->agent)
                    <div class="d-flex align-items-center">
                        <div class="bg-info-subtle p-3 rounded-circle me-3">
                            <i class="fas fa-user-tie fa-lg text-info"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">{{ $courier->agent->user->name ?? 'Unknown' }}</h6>
                            <p class="text-muted small mb-1">
                                Code: {{ $courier->agent->agent_code }}
                            </p>
                            <p class="text-muted small mb-0">
                                <i class="fas fa-phone me-1"></i>
                                {{ $courier->agent->user->phone ?? 'Not available' }}
                            </p>
                        </div>
                    </div>
                    @else
                    <div class="text-center py-2">
                        <i class="fas fa-user-slash fa-2x text-muted mb-2"></i>
                        <p class="text-muted small">No agent assigned</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Delivery Proof (if delivered) -->
    @if($courier->status == 'delivered' && $courier->delivery_proof)
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-camera me-2"></i>
                        Delivery Proof
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Delivery Signature</h6>
                            @if($courier->delivery_signature)
                            <div class="border rounded p-3 bg-light">
                                <img src="{{ asset('storage/' . $courier->delivery_signature) }}" 
                                     alt="Delivery Signature" 
                                     class="img-fluid"
                                     style="max-height: 150px;">
                            </div>
                            @else
                            <p class="text-muted">No signature available</p>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <h6>Delivery Time</h6>
                            @if($courier->delivered_at)
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle me-2"></i>
                                Delivered on: {{ $courier->delivered_at->format('d M, Y h:i A') }}
                            </div>
                            @endif
                            @if($courier->delivery_proof)
                            <a href="{{ asset('storage/' . $courier->delivery_proof) }}" 
                               target="_blank" 
                               class="btn btn-outline-primary">
                                <i class="fas fa-external-link-alt me-1"></i>
                                View Proof Document
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<style>
    .card {
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    
    .card-header {
        border-bottom: 1px solid rgba(0,0,0,0.1);
    }
    
    .timeline {
        position: relative;
        padding-left: 30px;
    }
    
    .timeline-item {
        position: relative;
        padding-bottom: 20px;
    }
    
    .timeline-item:last-child {
        padding-bottom: 0;
    }
    
    .timeline-marker {
        position: absolute;
        left: -30px;
        top: 0;
        z-index: 2;
        color: #6c757d;
    }
    
    .timeline-item.active .timeline-marker {
        color: #0d6efd;
    }
    
    .timeline-content {
        position: relative;
    }
    
    .timeline-item:not(:last-child):before {
        content: '';
        position: absolute;
        left: -24px;
        top: 5px;
        bottom: -20px;
        width: 2px;
        background-color: #e9ecef;
    }
    
    /* Print styles */
    @media print {
        .btn, .card-header, .timeline-marker, .timeline-item:before {
            display: none !important;
        }
        
        .card {
            border: 1px solid #000 !important;
            box-shadow: none !important;
        }
        
        .timeline-item {
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }
        
        h1, h2, h3, h4, h5, h6 {
            color: #000 !important;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Confirm status update
        const form = document.getElementById('updateStatusForm');
        if (form) {
            form.addEventListener('submit', function(e) {
                const status = document.getElementById('statusSelect').value;
                const confirmMessage = getConfirmMessage(status);
                
                if (!confirm(confirmMessage)) {
                    e.preventDefault();
                }
            });
        }
    });
    
    function getConfirmMessage(status) {
        const messages = {
            'in_transit': 'Mark this courier as "In Transit"? This will notify the sender.',
            'out_for_delivery': 'Mark this courier as "Out for Delivery"? This will notify the receiver.',
            'delivered': 'Mark this courier as "Delivered"? Please ensure you have collected delivery proof.',
            'failed': 'Mark this delivery as "Failed"? Please provide reasons in remarks.',
            'returned': 'Mark this courier as "Returned"? This will notify the sender.'
        };
        
        return messages[status] || 'Are you sure you want to update the status?';
    }
    
    function printDetails() {
        window.print();
    }
    
    // Auto-refresh page every 60 seconds if courier is not delivered
    @if(!in_array($courier->status, ['delivered', 'failed', 'returned', 'cancelled']))
        setTimeout(function() {
            window.location.reload();
        }, 60000); // 60 seconds
    @endif
</script>
@endsection