@extends('layouts.admin')

@section('title', 'Customer Details')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-0">Customer Details</h2>
                    <p class="text-muted mb-0">Customer Code: {{ $customer->customer_code }}</p>
                </div>
                <div class="btn-group">
                    <a href="{{ route('admin.customers.edit', $customer->id) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i> Edit
                    </a>
                    <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i> Back
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- Customer Information -->
        <div class="col-lg-4">
            <div class="stat-card mb-4">
                <div class="text-center mb-4">
                    <div class="avatar-placeholder mb-3" style="width: 100px; height: 100px; margin: 0 auto;">
                        <i class="fas fa-user-circle fa-5x text-primary"></i>
                    </div>
                    <h4>{{ $customer->name }}</h4>
                    <p class="text-muted">{{ $customer->type == 'both' ? 'Sender & Receiver' : ucfirst($customer->type) }}</p>
                    
                    <div class="mb-3">
                        <span class="badge bg-primary">{{ $customer->customer_code }}</span>
                        @if($customer->type == 'sender')
                            <span class="badge bg-info">Sender</span>
                        @elseif($customer->type == 'receiver')
                            <span class="badge bg-success">Receiver</span>
                        @else
                            <span class="badge bg-warning">Both</span>
                        @endif
                    </div>
                </div>
                
                <h5 class="mb-3">Contact Information</h5>
                <div class="mb-3">
                    <p class="mb-2">
                        <i class="fas fa-phone text-muted me-2"></i>
                        <strong>Phone:</strong> {{ $customer->phone }}
                    </p>
                    @if($customer->alternate_phone)
                    <p class="mb-2">
                        <i class="fas fa-phone-alt text-muted me-2"></i>
                        <strong>Alternate Phone:</strong> {{ $customer->alternate_phone }}
                    </p>
                    @endif
                    @if($customer->email)
                    <p class="mb-2">
                        <i class="fas fa-envelope text-muted me-2"></i>
                        <strong>Email:</strong> {{ $customer->email }}
                    </p>
                    @endif
                </div>
                
                <h5 class="mb-3">Address</h5>
                <div class="mb-3">
                    <p class="mb-1">
                        <i class="fas fa-map-marker-alt text-muted me-2"></i>
                        {{ $customer->address }}
                    </p>
                    <p class="mb-0">
                        {{ $customer->city }}, {{ $customer->state }}, {{ $customer->country }}
                    </p>
                </div>
                
                <div class="mt-4">
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="display-6 text-primary">{{ $customer->total_shipments }}</div>
                            <small class="text-muted">Total Shipments</small>
                        </div>
                        <div class="col-6">
                            <div class="display-6 text-success">
                                {{ $sentCouriers->total() + $receivedCouriers->total() }}
                            </div>
                            <small class="text-muted">All Couriers</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="stat-card">
                <h5 class="mb-3">Quick Actions</h5>
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.couriers.create') }}?sender_id={{ $customer->id }}" 
                       class="btn btn-primary">
                        <i class="fas fa-plus-circle me-2"></i> New Courier (as Sender)
                    </a>
                    <a href="{{ route('admin.couriers.create') }}?receiver_id={{ $customer->id }}" 
                       class="btn btn-success">
                        <i class="fas fa-plus-circle me-2"></i> New Courier (as Receiver)
                    </a>
                    <button class="btn btn-danger" onclick="confirmDelete({{ $customer->id }})">
                        <i class="fas fa-trash me-2"></i> Delete Customer
                    </button>
                    <form id="delete-form-{{ $customer->id }}" 
                          action="{{ route('admin.customers.destroy', $customer->id) }}" 
                          method="POST" 
                          class="d-none">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Courier History -->
        <div class="col-lg-8">
            <!-- Sent Couriers -->
            <div class="stat-card mb-4">
                <h5 class="mb-3">
                    <i class="fas fa-paper-plane text-primary me-2"></i> Sent Couriers
                    <span class="badge bg-primary">{{ $sentCouriers->total() }}</span>
                </h5>
                
                @if($sentCouriers->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Tracking No</th>
                                    <th>Receiver</th>
                                    <th>To Branch</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($sentCouriers as $courier)
                                <tr>
                                    <td>
                                        <strong>{{ $courier->tracking_no }}</strong>
                                    </td>
                                    <td>{{ $courier->receiver->name }}</td>
                                    <td>{{ $courier->to_branch }}</td>
                                    <td>
                                        <span class="status-badge status-{{ $courier->status }}">
                                            {{ str_replace('_', ' ', $courier->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $courier->booking_date->format('d/m/Y') }}</td>
                                    <td>
                                        <a href="{{ route('admin.couriers.show', $courier->id) }}" 
                                           class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-3">
                        {{ $sentCouriers->links('vendor.pagination.bootstrap-5') }}
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No sent couriers found</p>
                    </div>
                @endif
            </div>
            
            <!-- Received Couriers -->
            <div class="stat-card">
                <h5 class="mb-3">
                    <i class="fas fa-inbox text-success me-2"></i> Received Couriers
                    <span class="badge bg-success">{{ $receivedCouriers->total() }}</span>
                </h5>
                
                @if($receivedCouriers->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Tracking No</th>
                                    <th>Sender</th>
                                    <th>From Branch</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($receivedCouriers as $courier)
                                <tr>
                                    <td>
                                        <strong>{{ $courier->tracking_no }}</strong>
                                    </td>
                                    <td>{{ $courier->sender->name }}</td>
                                    <td>{{ $courier->from_branch }}</td>
                                    <td>
                                        <span class="status-badge status-{{ $courier->status }}">
                                            {{ str_replace('_', ' ', $courier->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $courier->booking_date->format('d/m/Y') }}</td>
                                    <td>
                                        <a href="{{ route('admin.couriers.show', $courier->id) }}" 
                                           class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-3">
                        {{ $receivedCouriers->links() }}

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
</div>

<script>
    function confirmDelete(id) {
        if (confirm('Are you sure you want to delete this customer? This will also delete all associated courier records.')) {
            document.getElementById(`delete-form-${id}`).submit();
        }
    }
</script>
@endsection