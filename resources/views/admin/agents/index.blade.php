@extends('layouts.admin')

@section('title', 'Manage Agents')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mt-4">
            <i class="fas fa-users me-2"></i>Manage Agents
        </h1>
        <a href="{{ route('admin.agents.create') }}" class="btn btn-primary">
            <i class="fas fa-plus-circle me-2"></i> Add New Agent
        </a>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Agents List
            <span class="badge bg-primary ms-2">{{ $agents->total() }} Agents</span>
        </div>
        <div class="card-body">
            <!-- Filters -->
            <div class="row mb-3">
                <div class="col-md-3">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control" placeholder="Search by name or email..." id="searchInput">
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select" id="statusFilter">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select" id="branchFilter">
                        <option value="">All Branches</option>
                        @foreach($branches as $branch)
                        <option value="{{ $branch->id }}">{{ $branch->city }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-outline-secondary w-100" onclick="resetFilters()">
                        <i class="fas fa-redo me-1"></i> Reset Filters
                    </button>
                </div>
            </div>

            <!-- Agents Table -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="agentsTable" width="100%" cellspacing="0">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Agent Code</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Branch</th>
                            <th>Designation</th>
                            <th>Salary</th>
                            <th>Joining Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($agents as $agent)
                        <tr>
                            <td>{{ $agent->id }}</td>
                            <td>
                                <span class="badge bg-primary">
                                    <i class="fas fa-id-badge me-1"></i> {{ $agent->agent_code }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div class="avatar avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 36px; height: 36px;">
                                            {{ strtoupper(substr($agent->user->name, 0, 1)) }}
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-2">
                                        <strong>{{ $agent->user->name }}</strong>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <a href="mailto:{{ $agent->user->email }}" class="text-decoration-none">
                                    <i class="fas fa-envelope me-1"></i> {{ $agent->user->email }}
                                </a>
                            </td>
                            <td>
                                @if($agent->user->phone)
                                <a href="tel:{{ $agent->user->phone }}" class="text-decoration-none">
                                    <i class="fas fa-phone me-1"></i> {{ $agent->user->phone }}
                                </a>
                                @else
                                <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td>
                                @if($agent->branch)
                                <span class="badge bg-info">
                                    <i class="fas fa-building me-1"></i> {{ $agent->branch->city }}
                                </span>
                                @else
                                <span class="badge bg-secondary">No Branch</span>
                                @endif
                            </td>
                            <td>{{ $agent->designation }}</td>
                            <td>
                                @if($agent->salary)
                                <span class="badge bg-success">
                                    <i class="fas fa-rupee-sign me-1"></i> {{ number_format($agent->salary) }}
                                </span>
                                @else
                                <span class="text-muted">Not Set</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-light text-dark">
                                    <i class="fas fa-calendar-alt me-1"></i>
                                    {{ \Carbon\Carbon::parse($agent->joining_date)->format('d M, Y') }}
                                </span>
                            </td>
                            <td>
                                @if($agent->status == 'active')
                                <span class="badge bg-success">
                                    <i class="fas fa-check-circle me-1"></i> Active
                                </span>
                                @else
                                <span class="badge bg-danger">
                                    <i class="fas fa-times-circle me-1"></i> Inactive
                                </span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('admin.agents.edit', $agent->id) }}"
                                        class="btn btn-outline-primary btn-sm"
                                        title="Edit Agent"
                                        data-bs-toggle="tooltip">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                  

                                    <form action="{{ route('admin.agents.destroy', $agent->id) }}"
                                        method="POST"
                                        style="display:inline-block;"
                                        onsubmit="return confirm('Are you sure you want to delete this agent?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="11" class="text-center py-4">
                                <div class="text-muted">
                                    <i class="fas fa-users fa-3x mb-3"></i>
                                    <h4>No Agents Found</h4>
                                    <p class="mb-0">Click "Add New Agent" to create your first agent</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($agents->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Showing {{ $agents->firstItem() }} to {{ $agents->lastItem() }} of {{ $agents->total() }} entries
                </div>
                <nav aria-label="Page navigation">
                    {{ $agents->links('pagination::bootstrap-5') }}
                </nav>
            </div>
            @endif
        </div>
        <div class="card-footer small text-muted">
            Last updated {{ now()->format('F d, Y \a\t h:i A') }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Initialize tooltips
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });

    // Search functionality
    document.getElementById('searchInput').addEventListener('keyup', function() {
        var filter = this.value.toLowerCase();
        var rows = document.querySelectorAll('#agentsTable tbody tr');

        rows.forEach(function(row) {
            var name = row.cells[2].textContent.toLowerCase();
            var email = row.cells[3].textContent.toLowerCase();
            if (name.includes(filter) || email.includes(filter)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });

    // Status filter
    document.getElementById('statusFilter').addEventListener('change', function() {
        var filterValue = this.value;
        var rows = document.querySelectorAll('#agentsTable tbody tr');

        rows.forEach(function(row) {
            if (!filterValue) {
                row.style.display = '';
                return;
            }

            var statusBadge = row.cells[9].querySelector('.badge');
            if (statusBadge) {
                var statusText = statusBadge.textContent.toLowerCase().trim();
                if (statusText.includes(filterValue)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        });
    });

    // Branch filter
    document.getElementById('branchFilter').addEventListener('change', function() {
        var filterValue = this.value;
        var rows = document.querySelectorAll('#agentsTable tbody tr');

        rows.forEach(function(row) {
            if (!filterValue) {
                row.style.display = '';
                return;
            }

            var branchBadge = row.cells[5].querySelector('.badge');
            if (branchBadge) {
                var branchText = branchBadge.textContent.toLowerCase().trim();
                if (branchText.includes(filterValue)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        });
    });

    // Reset filters
    function resetFilters() {
        document.getElementById('searchInput').value = '';
        document.getElementById('statusFilter').value = '';
        document.getElementById('branchFilter').value = '';

        var rows = document.querySelectorAll('#agentsTable tbody tr');
        rows.forEach(function(row) {
            row.style.display = '';
        });
    }

    // Delete confirmation
    function confirmDelete(id, name) {
        Swal.fire({
            title: 'Are you sure?',
            html: `You are about to delete agent: <strong>${name}</strong><br><br>
                   <span class="text-danger"><i class="fas fa-exclamation-triangle"></i> This action cannot be undone!</span>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: 'Deleting...',
                    text: 'Please wait while we delete the agent',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Submit the form
                document.getElementById(`delete-form-${id}`).submit();
            }
        });
    }

    // Export functionality (optional)
    function exportToExcel() {
        Swal.fire({
            title: 'Export Agents',
            text: 'Do you want to export the agent list to Excel?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#198754',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Export',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "{{ route('admin.agents.index') }}?export=excel";
            }
        });
    }

    // Print functionality
    function printAgents() {
        window.print();
    }
</script>

<style>
    .avatar {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        font-weight: bold;
    }

    .card-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-bottom: none;
    }

    .table-hover tbody tr:hover {
        background-color: rgba(0, 123, 255, 0.05);
    }

    .badge {
        font-size: 0.85em;
        padding: 0.35em 0.65em;
    }

    @media print {

        .btn,
        .card-header,
        .card-footer,
        .alert {
            display: none !important;
        }

        .card {
            border: none !important;
        }

        .card-body {
            padding: 0 !important;
        }

        table {
            font-size: 12px !important;
        }
    }
</style>
@endpush