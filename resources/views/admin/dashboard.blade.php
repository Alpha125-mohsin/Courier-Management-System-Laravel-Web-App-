@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="mb-0">Dashboard</h2>
            <p class="text-muted">Welcome back, {{ Auth::user()->name }}!</p>
        </div>
    </div>
    
    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Total Shipments</h6>
                        <h3 class="mb-0">{{ $stats['total_couriers'] }}</h3>
                    </div>
                    <div class="stat-icon" style="background: var(--primary-color);">
                        <i class="fas fa-box"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">In Progress</h6>
                        <h3 class="mb-0">{{ $stats['in_transit'] }}</h3>
                    </div>
                    <div class="stat-icon" style="background: var(--warning-color);">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Delivered</h6>
                        <h3 class="mb-0">{{ $stats['delivered'] }}</h3>
                    </div>
                    <div class="stat-icon" style="background: var(--success-color);">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Total Revenue</h6>
                        <h3 class="mb-0">Rs. {{ number_format($stats['revenue']) }}</h3>
                    </div>
                    <div class="stat-icon" style="background: var(--secondary-color);">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="stat-card">
                <h5 class="mb-3">Quick Actions</h5>
                <div class="row">
                    <div class="col-md-3 mb-2">
                        <a href="{{ route('admin.couriers.create') }}" class="btn btn-primary w-100">
                            <i class="fas fa-plus me-2"></i> New Courier
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="{{ route('admin.agents.create') }}" class="btn btn-success w-100">
                            <i class="fas fa-user-plus me-2"></i> Add Agent
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="{{ route('admin.reports.index') }}" class="btn btn-info w-100">
                            <i class="fas fa-chart-bar me-2"></i> Generate Report
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="{{ route('admin.customers.create') }}" class="btn btn-warning w-100">
                            <i class="fas fa-user-tie me-2"></i> Add Customer
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Couriers -->
    <div class="row">
        <div class="col-12">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Recent Couriers</h5>
                    <a href="{{ route('admin.couriers.index') }}" class="btn btn-sm btn-primary">View All</a>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Tracking No</th>
                                <th>Sender</th>
                                <th>Receiver</th>
                                <th>Status</th>
                                <th>Agent</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentCouriers as $courier)
                            <tr>
                                <td>
                                    <strong>{{ $courier->tracking_no }}</strong>
                                </td>
                                <td>{{ $courier->sender->name }}</td>
                                <td>{{ $courier->receiver->name }}</td>
                                <td>
                                    <span class="status-badge status-{{ $courier->status }}">
                                        {{ str_replace('_', ' ', $courier->status) }}
                                    </span>
                                </td>
                                <td>{{ $courier->agent->user->name }}</td>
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
            </div>
        </div>
    </div>
</div>
@endsection