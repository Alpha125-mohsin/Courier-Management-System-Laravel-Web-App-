@extends('layouts.user')

@section('title', 'My Couriers')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h1 class="h3 mb-0">My Couriers</h1>
                    <p class="text-muted mb-0">View all your sent and received shipments</p>
                </div>
                
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Filter by Type</label>
                          
                        </div>
                        
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Status</label>
                            <select class="form-select" id="statusFilter">
                                <option value="">All Status</option>
                                <option value="booked">Booked</option>
                                <option value="in_transit">In Transit</option>
                                <option value="out_for_delivery">Out for Delivery</option>
                                <option value="delivered">Delivered</option>
                                <option value="failed">Failed</option>
                                <option value="returned">Returned</option>
                            </select>
                        </div>
                        
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">From Date</label>
                            <input type="date" class="form-control" id="fromDate">
                        </div>
                        
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">To Date</label>
                            <input type="date" class="form-control" id="toDate">
                        </div>
                    </div>
                    
                    <!-- Active Filters -->
                    <div class="mt-3" id="activeFilters" style="display: none;">
                        <small class="text-muted me-2">Active filters:</small>
                        <div class="d-inline-flex gap-2" id="filterTags"></div>
                        <button class="btn btn-sm btn-outline-danger ms-2" onclick="clearFilters()">
                            <i class="fas fa-times me-1"></i> Clear All
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card border h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h2 class="mb-1">{{ $sentCount ?? 0 }}</h2>
                            <p class="text-muted mb-1">Sent Couriers</p>
                        </div>
                        <div class="bg-primary-subtle p-3 rounded">
                            <i class="fas fa-paper-plane text-primary fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card border h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h2 class="mb-1">{{ $receivedCount ?? 0 }}</h2>
                            <p class="text-muted mb-1">Received Couriers</p>
                        </div>
                        <div class="bg-success-subtle p-3 rounded">
                            <i class="fas fa-inbox text-success fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card border h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h2 class="mb-1">{{ $deliveredCount ?? 0 }}</h2>
                            <p class="text-muted mb-1">Delivered</p>
                        </div>
                        <div class="bg-info-subtle p-3 rounded">
                            <i class="fas fa-check-circle text-info fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card border h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h2 class="mb-1">{{ $inTransitCount ?? 0 }}</h2>
                            <p class="text-muted mb-1">In Transit</p>
                        </div>
                        <div class="bg-warning-subtle p-3 rounded">
                            <i class="fas fa-truck text-warning fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Couriers List -->
    <div class="row">
        <div class="col-12">
            <div class="card border">
                <div class="card-header bg-light">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-list me-2"></i>
                            {{ $type == 'sent' ? 'Sent' : 'Received' }} Couriers
                            <span class="badge bg-primary">{{ $couriers->count() }}</span>
                        </h5>
                        <div>
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="printList()">
                                <i class="fas fa-print me-1"></i> Print
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if($couriers && $couriers->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0" id="couriersTable">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tracking #</th>
                                        @if($type == 'sent')
                                        <th>Receiver</th>
                                        <th>To</th>
                                        @else
                                        <th>Sender</th>
                                        <th>From</th>
                                        @endif
                                        <th>Booking Date</th>
                                        <th>Status</th>
                                        <th>Expected Delivery</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($couriers as $courier)
                                    <tr data-status="{{ $courier->status }}" 
                                        data-date="{{ $courier->booking_date->format('Y-m-d') }}">
                                        <td>
                                            <strong>{{ $courier->tracking_no }}</strong>
                                        </td>
                                        @if($type == 'sent')
                                        <td>
                                            <div class="small">
                                                <strong>{{ $courier->receiver->name ?? 'N/A' }}</strong>
                                                <div class="text-muted">{{ $courier->receiver->phone ?? '' }}</div>
                                            </div>
                                        </td>
                                        <td>{{ $courier->to_branch }}</td>
                                        @else
                                        <td>
                                            <div class="small">
                                                <strong>{{ $courier->sender->name ?? 'N/A' }}</strong>
                                                <div class="text-muted">{{ $courier->sender->phone ?? '' }}</div>
                                            </div>
                                        </td>
                                        <td>{{ $courier->from_branch }}</td>
                                        @endif
                                        <td>
                                            <small>{{ $courier->booking_date->format('d M, Y') }}</small>
                                            <div class="text-muted">{{ $courier->booking_date->format('h:i A') }}</div>
                                        </td>
                                        <td>
                                            @php
                                                $statusColors = [
                                                    'booked' => 'primary',
                                                    'in_transit' => 'info',
                                                    'out_for_delivery' => 'warning',
                                                    'delivered' => 'success',
                                                    'failed' => 'danger',
                                                    'returned' => 'secondary'
                                                ];
                                                $color = $statusColors[$courier->status] ?? 'secondary';
                                            @endphp
                                            <span class="badge bg-{{ $color }}">
                                                {{ str_replace('_', ' ', $courier->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($courier->expected_delivery_date)
                                                <small>{{ $courier->expected_delivery_date->format('d M, Y') }}</small>
                                                <div class="text-muted">
                                                    @if($courier->status == 'delivered')
                                                        <span class="text-success">Delivered</span>
                                                    @elseif($courier->expected_delivery_date->isPast())
                                                        <span class="text-warning">Overdue</span>
                                                    @else
                                                        <span class="text-info">Pending</span>
                                                    @endif
                                                </div>
                                            @else
                                                <span class="text-muted">Not set</span>
                                            @endif
                                        </td>
                                        <td>
                                            
                                           
                                            <a href="{{ route('user.print-details', $courier->id) }}" 
                                               class="btn btn-sm btn-outline-info" 
                                               title="Print"
                                               target="_blank">
                                                <i class="fas fa-print"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                        @if($couriers->hasPages())
                        <div class="card-footer">
                            <div class="d-flex justify-content-center">
                                {{ $couriers->links() }}
                            </div>
                        </div>
                        @endif
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
                            <h4 class="text-muted">No couriers found</h4>
                            <p class="text-muted">
                                @if($type == 'sent')
                                You haven't sent any couriers yet.
                                @else
                                You haven't received any couriers yet.
                                @endif
                            </p>
                            @if($type == 'sent')
                           
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Details Modal -->
<div class="modal fade" id="detailsModal" tabindex="-1" aria-labelledby="detailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailsModalLabel">
                    <i class="fas fa-info-circle me-2"></i>
                    Courier Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="detailsContent">
                <!-- Content will be loaded here via AJAX -->
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Loading details...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <a href="#" id="printDetailsBtn" class="btn btn-primary" target="_blank">
                    <i class="fas fa-print me-2"></i> Print
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    
    .card-header {
        border-bottom: 1px solid rgba(0,0,0,0.1);
    }
    
    .table th {
        font-weight: 600;
        color: #495057;
        background-color: #f8f9fa;
    }
    
    .btn-outline-primary.active {
        background-color: var(--bs-primary);
        color: white;
        border-color: var(--bs-primary);
    }
    
    .badge {
        padding: 5px 12px;
        font-weight: 500;
    }
    
    /* Print styles */
    @media print {
        .no-print {
            display: none !important;
        }
        
        .card {
            border: 1px solid #000 !important;
            box-shadow: none !important;
        }
        
        h1, h2, h3, h4, h5, h6 {
            color: #000 !important;
        }
        
        .table {
            border: 1px solid #000 !important;
        }
        
        .table th {
            background-color: #f0f0f0 !important;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize date inputs
        const today = new Date().toISOString().split('T')[0];
        const fromDateInput = document.getElementById('fromDate');
        const toDateInput = document.getElementById('toDate');
        
        if (fromDateInput) fromDateInput.max = today;
        if (toDateInput) toDateInput.max = today;
        
        // Apply filters when inputs change
        const statusFilter = document.getElementById('statusFilter');
        const fromDate = document.getElementById('fromDate');
        const toDate = document.getElementById('toDate');
        
        if (statusFilter) {
            statusFilter.addEventListener('change', applyFilters);
        }
        if (fromDate) {
            fromDate.addEventListener('change', applyFilters);
        }
        if (toDate) {
            toDate.addEventListener('change', applyFilters);
        }
        
        // Check if there are any filters in URL
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('status')) {
            document.getElementById('statusFilter').value = urlParams.get('status');
        }
        if (urlParams.has('from_date')) {
            document.getElementById('fromDate').value = urlParams.get('from_date');
        }
        if (urlParams.has('to_date')) {
            document.getElementById('toDate').value = urlParams.get('to_date');
        }
        
        // Update active filters display
        updateActiveFilters();
    });
    
    function applyFilters() {
        const status = document.getElementById('statusFilter').value;
        const fromDate = document.getElementById('fromDate').value;
        const toDate = document.getElementById('toDate').value;
        
        let url = window.location.pathname + '?type={{ $type }}';
        
        if (status) {
            url += '&status=' + status;
        }
        if (fromDate) {
            url += '&from_date=' + fromDate;
        }
        if (toDate) {
            url += '&to_date=' + toDate;
        }
        
        window.location.href = url;
    }
    
    function updateActiveFilters() {
        const status = document.getElementById('statusFilter').value;
        const fromDate = document.getElementById('fromDate').value;
        const toDate = document.getElementById('toDate').value;
        
        const activeFiltersDiv = document.getElementById('activeFilters');
        const filterTagsDiv = document.getElementById('filterTags');
        
        let hasFilters = false;
        let filterTags = [];
        
        if (status) {
            hasFilters = true;
            filterTags.push(`
                <span class="badge bg-primary">
                    Status: ${status.replace('_', ' ')}
                    <button type="button" class="btn-close btn-close-white btn-sm ms-1" 
                            onclick="removeFilter('status')"></button>
                </span>
            `);
        }
        
        if (fromDate) {
            hasFilters = true;
            filterTags.push(`
                <span class="badge bg-info">
                    From: ${fromDate}
                    <button type="button" class="btn-close btn-close-white btn-sm ms-1" 
                            onclick="removeFilter('from_date')"></button>
                </span>
            `);
        }
        
        if (toDate) {
            hasFilters = true;
            filterTags.push(`
                <span class="badge bg-info">
                    To: ${toDate}
                    <button type="button" class="btn-close btn-close-white btn-sm ms-1" 
                            onclick="removeFilter('to_date')"></button>
                </span>
            `);
        }
        
        if (hasFilters) {
            activeFiltersDiv.style.display = 'block';
            filterTagsDiv.innerHTML = filterTags.join('');
        } else {
            activeFiltersDiv.style.display = 'none';
            filterTagsDiv.innerHTML = '';
        }
    }
    
    function removeFilter(filterType) {
        switch(filterType) {
            case 'status':
                document.getElementById('statusFilter').value = '';
                break;
            case 'from_date':
                document.getElementById('fromDate').value = '';
                break;
            case 'to_date':
                document.getElementById('toDate').value = '';
                break;
        }
        applyFilters();
    }
    
    function clearFilters() {
        document.getElementById('statusFilter').value = '';
        document.getElementById('fromDate').value = '';
        document.getElementById('toDate').value = '';
        applyFilters();
    }
    
    function printList() {
        window.print();
    }
    
    function showDetails(courierId) {
        const modal = new bootstrap.Modal(document.getElementById('detailsModal'));
        
        // Show loading state
        document.getElementById('detailsContent').innerHTML = `
            <div class="text-center py-4">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2">Loading details...</p>
            </div>
        `;
        
        // Load details via AJAX
        fetch(`/user/courier/${courierId}/details`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('detailsContent').innerHTML = data.html;
                    document.getElementById('printDetailsBtn').href = `/user/courier/${courierId}/print`;
                } else {
                    document.getElementById('detailsContent').innerHTML = `
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            ${data.message || 'Failed to load details'}
                        </div>
                    `;
                }
            })
            .catch(error => {
                document.getElementById('detailsContent').innerHTML = `
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        Failed to load details. Please try again.
                    </div>
                `;
            });
        
        modal.show();
    }
    
    // Auto-refresh page every 60 seconds if there are in-transit couriers
  
</script>
@endsection