@extends('layouts.admin')

@section('title', 'Manage Customers')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="mb-0">Manage Customers</h2>
                <a href="{{ route('admin.customers.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus-circle me-2"></i> Add New Customer
                </a>
            </div>
        </div>
    </div>
    
    <!-- Filters -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="stat-card">
                <form method="GET" action="{{ route('admin.customers.index') }}" class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Search</label>
                        <input type="text" 
                               class="form-control" 
                               name="search" 
                               value="{{ request('search') }}"
                               placeholder="Name, Phone, Email...">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Customer Type</label>
                        <select class="form-select" name="type">
                            <option value="">All Types</option>
                            <option value="sender" {{ request('type') == 'sender' ? 'selected' : '' }}>Sender</option>
                            <option value="receiver" {{ request('type') == 'receiver' ? 'selected' : '' }}>Receiver</option>
                            <option value="both" {{ request('type') == 'both' ? 'selected' : '' }}>Both</option>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">City</label>
                        <input type="text" 
                               class="form-control" 
                               name="city" 
                               value="{{ request('city') }}"
                               placeholder="Filter by city">
                    </div>
                    <div class="col-md-3 mb-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search me-2"></i> Filter
                        </button>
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
                                <th>Customer Code</th>
                                <th>Name</th>
                                <th>Contact Info</th>
                                <th>Address</th>
                                <th>Type</th>
                                <th>Shipments</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($customers as $customer)
                            <tr>
                                <td>
                                    <strong>{{ $customer->customer_code }}</strong>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-placeholder me-2">
                                            <i class="fas fa-user-circle text-primary"></i>
                                        </div>
                                        <div>
                                            <strong>{{ $customer->name }}</strong>
                                            <div class="small text-muted">
                                                Created: {{ $customer->created_at->format('d/m/Y') }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="small">
                                        <div><i class="fas fa-phone me-1"></i> {{ $customer->phone }}</div>
                                        @if($customer->email)
                                            <div><i class="fas fa-envelope me-1"></i> {{ $customer->email }}</div>
                                        @endif
                                        @if($customer->alternate_phone)
                                            <div><i class="fas fa-phone-alt me-1"></i> {{ $customer->alternate_phone }}</div>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="small">
                                        <div>{{ $customer->address }}</div>
                                        <div class="text-muted">{{ $customer->city }}, {{ $customer->state }}</div>
                                    </div>
                                </td>
                                <td>
                                    @if($customer->type == 'sender')
                                        <span class="badge bg-info">Sender</span>
                                    @elseif($customer->type == 'receiver')
                                        <span class="badge bg-success">Receiver</span>
                                    @else
                                        <span class="badge bg-primary">Both</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="text-center">
                                        <div class="display-6">{{ $customer->total_shipments }}</div>
                                        <small class="text-muted">Total</small>
                                    </div>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.customers.show', $customer->id) }}" 
                                           class="btn btn-info" 
                                           title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.customers.edit', $customer->id) }}" 
                                           class="btn btn-warning" 
                                           title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" 
                                                class="btn btn-danger" 
                                                title="Delete"
                                                onclick="confirmDelete({{ $customer->id }})">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        <form id="delete-form-{{ $customer->id }}" 
                                              action="{{ route('admin.customers.destroy', $customer->id) }}" 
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
                    {{ $customers->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function confirmDelete(id) {
        if (confirm('Are you sure you want to delete this customer?')) {
            document.getElementById(`delete-form-${id}`).submit();
        }
    }
</script>
@endsection