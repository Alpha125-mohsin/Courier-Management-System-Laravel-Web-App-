@extends('layouts.admin')

@section('title', 'Manage Couriers')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="mb-0">Manage Couriers</h2>
                <a href="{{ route('admin.couriers.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus-circle me-2"></i> New Courier
                </a>
            </div>
        </div>
    </div>
    
    <!-- Filters -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="stat-card">
                <form method="GET" action="{{ route('admin.couriers.index') }}" class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Tracking Number</label>
                        <input type="text" 
                               class="form-control" 
                               name="tracking_no" 
                               value="{{ request('tracking_no') }}"
                               placeholder="Search by tracking no">
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status">
                            <option value="">All Status</option>
                            <option value="booked" {{ request('status') == 'booked' ? 'selected' : '' }}>Booked</option>
                            <option value="in_transit" {{ request('status') == 'in_transit' ? 'selected' : '' }}>In Transit</option>
                            <option value="out_for_delivery" {{ request('status') == 'out_for_delivery' ? 'selected' : '' }}>Out for Delivery</option>
                            <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered</option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label">From Date</label>
                        <input type="date" 
                               class="form-control" 
                               name="from_date" 
                               value="{{ request('from_date') }}">
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label">To Date</label>
                        <input type="date" 
                               class="form-control" 
                               name="to_date" 
                               value="{{ request('to_date') }}">
                    </div>
                    <div class="col-md-3 mb-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-search me-2"></i> Search
                        </button>
                        <a href="{{ route('admin.couriers.index') }}" class="btn btn-secondary">
                            <i class="fas fa-redo me-2"></i> Reset
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-12">
            <div class="stat-card">
                <div class="table-responsive">
                    <table class="table table-hover data-table">
                        <thead>
                            <tr>
                                <th>Tracking No</th>
                                <th>Sender</th>
                                <th>Receiver</th>
                                <th>From/To</th>
                                <th>Agent</th>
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
                                <td>
                                    <div class="small">
                                        <strong>{{ $courier->sender->name }}</strong><br>
                                        {{ $courier->sender->phone }}
                                    </div>
                                </td>
                                <td>
                                    <div class="small">
                                        <strong>{{ $courier->receiver->name }}</strong><br>
                                        {{ $courier->receiver->phone }}
                                    </div>
                                </td>
                                <td>
                                    <div class="small">
                                        <span class="badge bg-info">{{ $courier->from_branch }}</span><br>
                                        <i class="fas fa-arrow-right text-muted"></i><br>
                                        <span class="badge bg-success">{{ $courier->to_branch }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="small">
                                        {{ $courier->agent->user->name }}<br>
                                        <span class="text-muted">{{ $courier->agent->branch->city }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="status-badge status-{{ $courier->status }}">
                                        {{ str_replace('_', ' ', $courier->status) }}
                                    </span><br>
                                    <small class="text-muted">{{ $courier->current_location ?? 'N/A' }}</small>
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
                                <td>
                                    <div class="small">
                                        {{ $courier->booking_date->format('d/m/Y') }}<br>
                                        <span class="text-muted">Exp: {{ $courier->expected_delivery_date->format('d/m') }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.couriers.show', $courier->id) }}" 
                                           class="btn btn-info" 
                                           title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.couriers.edit', $courier->id) }}" 
                                           class="btn btn-warning" 
                                           title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" 
                                                class="btn btn-danger" 
                                                title="Delete"
                                                onclick="confirmDelete({{ $courier->id }})">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        <form id="delete-form-{{ $courier->id }}" 
                                              action="{{ route('admin.couriers.destroy', $courier->id) }}" 
                                              method="POST" 
                                              class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>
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
            </div>
        </div>
    </div>
</div>

<script>
    function confirmDelete(id) {
        if (confirm('Are you sure you want to delete this courier?')) {
            document.getElementById(`delete-form-${id}`).submit();
        }
    }
</script>
@endsection