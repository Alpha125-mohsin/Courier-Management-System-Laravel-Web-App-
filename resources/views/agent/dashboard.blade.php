@extends('layouts.agent')

@section('title', 'Agent Dashboard')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="mb-0">Welcome, {{ Auth::user()->name }}</h2>
            <p class="text-muted">
                <i class="fas fa-map-marker-alt me-1"></i>
                {{ $agent->branch->name }}, {{ $agent->branch->city }}
            </p>
        </div>
    </div>
    
    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Total Couriers</h6>
                        <h3 class="mb-0">{{ $stats['total_couriers'] }}</h3>
                    </div>
                    <div class="stat-icon" style="background: #9b59b6;">
                        <i class="fas fa-box"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="small text-muted">All time couriers handled</span>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Today's Couriers</h6>
                        <h3 class="mb-0">{{ $stats['today_couriers'] }}</h3>
                    </div>
                    <div class="stat-icon" style="background: #3498db;">
                        <i class="fas fa-calendar-day"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="small text-muted">Booked today</span>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Pending</h6>
                        <h3 class="mb-0">{{ $stats['pending_couriers'] }}</h3>
                    </div>
                    <div class="stat-icon" style="background: #f39c12;">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="small text-muted">Awaiting delivery</span>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Delivered</h6>
                        <h3 class="mb-0">{{ $stats['delivered_couriers'] }}</h3>
                    </div>
                    <div class="stat-icon" style="background: #27ae60;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="small text-muted">Successfully delivered</span>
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
                        <a href="{{ route('agent.couriers.create') }}" class="btn btn-primary w-100">
                            <i class="fas fa-plus-circle me-2"></i> New Courier
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="{{ route('agent.couriers.index') }}" class="btn btn-success w-100">
                            <i class="fas fa-list me-2"></i> View All
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="{{ route('agent.branch.couriers') }}" class="btn btn-info w-100">
                            <i class="fas fa-building me-2"></i> Branch Couriers
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="{{ route('agent.branch.report') }}" class="btn btn-warning w-100">
                            <i class="fas fa-chart-bar me-2"></i> Branch Report
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- Recent Couriers -->
        <div class="col-lg-8">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Recent Couriers</h5>
                    <a href="{{ route('agent.couriers.index') }}" class="btn btn-sm btn-primary">View All</a>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Tracking No</th>
                                <th>Sender</th>
                                <th>Receiver</th>
                                <th>Status</th>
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
                                <td>{{ $courier->booking_date->format('d/m/Y') }}</td>
                                <td>
                                    <a href="{{ route('agent.couriers.show', $courier->id) }}" 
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
        
        <!-- Branch Info -->
        <div class="col-lg-4">
            <div class="stat-card">
                <h5 class="mb-3">Branch Information</h5>
                
                <div class="mb-3">
                    <h6>{{ $agent->branch->name }}</h6>
                    <p class="mb-1">
                        <i class="fas fa-map-marker-alt me-2 text-muted"></i>
                        {{ $agent->branch->address }}
                    </p>
                    <p class="mb-1">
                        <i class="fas fa-phone me-2 text-muted"></i>
                        {{ $agent->branch->phone }}
                    </p>
                    <p class="mb-1">
                        <i class="fas fa-clock me-2 text-muted"></i>
                        {{ $agent->branch->opening_time }} - {{ $agent->branch->closing_time }}
                    </p>
                </div>
                
                <div class="alert alert-info">
                    <h6><i class="fas fa-info-circle me-2"></i> Agent Restrictions:</h6>
                    <ul class="mb-0 small">
                        <li>Can only view couriers from/to {{ $agent->branch->city }}</li>
                        <li>Cannot access other branch data</li>
                        <li>Can update status of assigned couriers</li>
                    </ul>
                </div>
                
                <div class="text-center mt-3">
                    <div class="display-6 text-primary">{{ $agent->branch->city }}</div>
                    <small class="text-muted">Your Assigned City</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection