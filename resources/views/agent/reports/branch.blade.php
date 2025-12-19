@extends('layouts.agent')

@section('title', 'Agent Performance Report')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h1 class="h3 mb-0">Agent Performance Report</h1>
                    <p class="text-muted mb-0">Your performance statistics and analytics</p>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-light border" onclick="printReport()">
                        <i class="fas fa-print me-1"></i> Print Report
                    </button>
                    <button type="button" class="btn btn-light border" onclick="exportToExcel()">
                        <i class="fas fa-file-excel me-1"></i> Export Excel
                    </button>
                    <a href="{{ route('agent.dashboard') }}" class="btn btn-light border">
                        <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
                    </a>
                </div>
            </div>
            
            <!-- Agent Info -->
            <div class="card border mb-3">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary-subtle p-3 rounded me-3">
                                    <i class="fas fa-user-tie fa-2x text-primary"></i>
                                </div>
                                <div>
                                    <h5 class="mb-1">{{ Auth::user()->name }}</h5>
                                    <p class="text-muted mb-1">
                                        Agent Code: <strong>{{ $agent->agent_code ?? 'N/A' }}</strong>
                                    </p>
                                    <p class="text-muted mb-0">
                                        Branch: <strong>{{ $agent->branch->city ?? 'N/A' }}</strong>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-4 text-center">
                                    <small class="text-muted d-block">Report Period</small>
                                    <strong>{{ date('F Y') }}</strong>
                                </div>
                                <div class="col-md-4 text-center">
                                    <small class="text-muted d-block">Generated On</small>
                                    <strong>{{ now()->format('d M, Y h:i A') }}</strong>
                                </div>
                                <div class="col-md-4 text-center">
                                    <small class="text-muted d-block">Agent Since</small>
                                    <strong>{{ optional($agent->created_at)->format('d M, Y') ?? 'N/A' }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Key Statistics -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card border h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h2 class="mb-1">{{ $stats['total_couriers'] ?? 0 }}</h2>
                            <p class="text-muted mb-1">Total Couriers</p>
                            <small class="text-muted">All time couriers handled</small>
                        </div>
                        <div class="bg-primary-subtle p-3 rounded">
                            <i class="fas fa-box text-primary fa-lg"></i>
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
                            <h2 class="mb-1">{{ $stats['today_couriers'] ?? 0 }}</h2>
                            <p class="text-muted mb-1">Today's Couriers</p>
                            <small class="text-muted">Couriers booked today</small>
                        </div>
                        <div class="bg-info-subtle p-3 rounded">
                            <i class="fas fa-calendar-day text-info fa-lg"></i>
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
                            <h2 class="mb-1">{{ $stats['delivered_today'] ?? 0 }}</h2>
                            <p class="text-muted mb-1">Delivered Today</p>
                            <small class="text-muted">Successfully delivered</small>
                        </div>
                        <div class="bg-success-subtle p-3 rounded">
                            <i class="fas fa-check-circle text-success fa-lg"></i>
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
                            <h2 class="mb-1">pkr {{ number_format($stats['total_revenue'] ?? 0) }}</h2>
                            <p class="text-muted mb-1">Total Revenue</p>
                            <small class="text-muted">Amount collected</small>
                        </div>
                        <div class="bg-warning-subtle p-3 rounded">
                            <i class="fas fa-rupee-sign text-warning fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Stats -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card border h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h4 class="mb-1">pkr {{ number_format($stats['pending_payments'] ?? 0) }}</h4>
                            <p class="text-muted mb-1">Pending Payments</p>
                            <small class="text-muted">Unpaid/Partial payments</small>
                        </div>
                        <div class="bg-danger-subtle p-2 rounded">
                            <i class="fas fa-clock text-danger"></i>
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
                            @php
                                $successRate = $stats['total_couriers'] > 0 ? 
                                    ($stats['delivered_today'] / $stats['total_couriers']) * 100 : 0;
                            @endphp
                            <h4 class="mb-1">{{ number_format($successRate, 1) }}%</h4>
                            <p class="text-muted mb-1">Success Rate</p>
                            <small class="text-muted">Delivery success percentage</small>
                        </div>
                        <div class="bg-success-subtle p-2 rounded">
                            <i class="fas fa-percentage text-success"></i>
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
                            <h4 class="mb-1">{{ $todayCouriers->count() }}</h4>
                            <p class="text-muted mb-1">Active Today</p>
                            <small class="text-muted">Currently active couriers</small>
                        </div>
                        <div class="bg-info-subtle p-2 rounded">
                            <i class="fas fa-truck text-info"></i>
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
                            @php
                                $avgRevenue = $stats['total_couriers'] > 0 ? 
                                    $stats['total_revenue'] / $stats['total_couriers'] : 0;
                            @endphp
                            <h4 class="mb-1">pkr {{ number_format($avgRevenue, 2) }}</h4>
                            <p class="text-muted mb-1">Average per Courier</p>
                            <small class="text-muted">Average revenue per shipment</small>
                        </div>
                        <div class="bg-primary-subtle p-2 rounded">
                            <i class="fas fa-calculator text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mb-4">
        <!-- Monthly Performance Chart -->
        @if(count($chartData) > 0)
        <div class="col-lg-8 mb-4">
            <div class="card border h-100">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-line me-2"></i>
                        Monthly Performance ({{ date('Y') }})
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="monthlyChart" height="250"></canvas>
                </div>
            </div>
        </div>
        @endif
        
        <!-- Status Breakdown Chart -->
        @if(count($statusBreakdown) > 0)
        <div class="col-lg-4 mb-4">
            <div class="card border h-100">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-pie me-2"></i>
                        Status Breakdown
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="statusChart" height="250"></canvas>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Weekly Performance -->
    @if($weeklyPerformance && count($weeklyPerformance) > 0)
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border h-100">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-bar me-2"></i>
                        Weekly Performance (Last 8 Weeks)
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Week</th>
                                    <th>Total Couriers</th>
                                    <th>Delivered</th>
                                    <th>Success Rate</th>
                                    <th>Revenue</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($weeklyPerformance as $week)
                                @php
                                    $revenue = $week->revenue ?? 0;
                                    $rate = $week->success_rate;
                                    $color = 'danger';
                                    if ($rate >= 90) $color = 'success';
                                    elseif ($rate >= 75) $color = 'info';
                                    elseif ($rate >= 60) $color = 'warning';
                                @endphp
                                <tr>
                                    <td>
                                        <strong>Week {{ $week->week }}</strong>
                                    </td>
                                    <td>{{ $week->total }}</td>
                                    <td>
                                        <span class="badge bg-success">{{ $week->delivered }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $color }}">{{ number_format($rate, 1) }}%</span>
                                    </td>
                                    <td class="fw-semibold text-success">
                                        pkr {{ number_format($revenue, 2) }}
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
    @endif

    <!-- Today's Couriers & Recent Deliveries -->
    <div class="row">
        <!-- Today's Couriers -->
        <div class="col-lg-6 mb-4">
            <div class="card border h-100">
                <div class="card-header bg-light">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-list me-2"></i>
                            Today's Couriers
                            @if($todayCouriers->count() > 0)
                            <span class="badge bg-primary">{{ $todayCouriers->count() }}</span>
                            @endif
                        </h5>
                        <a href="{{ route('agent.couriers.index') }}" class="btn btn-sm btn-outline-primary">
                            View All
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if($todayCouriers->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Tracking #</th>
                                    <th>Sender</th>
                                    <th>Status</th>
                                    <th>Amount</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($todayCouriers as $courier)
                                <tr>
                                    <td>
                                        <a href="{{ route('agent.couriers.show', $courier->id) }}" class="text-decoration-none">
                                            {{ $courier->tracking_no }}
                                        </a>
                                    </td>
                                    <td>
                                        <small>{{ $courier->sender->name ?? 'N/A' }}</small>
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
                                    <td class="fw-semibold">
                                        pkr {{ number_format($courier->price, 2) }}
                                    </td>
                                    <td>
                                        <a href="{{ route('agent.couriers.show', $courier->id) }}" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-4">
                        <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No couriers booked today</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Recent Deliveries -->
        <div class="col-lg-6 mb-4">
            <div class="card border h-100">
                <div class="card-header bg-light">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-truck me-2"></i>
                            Recent Deliveries
                            @if($recentDeliveries->count() > 0)
                            <span class="badge bg-success">{{ $recentDeliveries->count() }}</span>
                            @endif
                        </h5>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if($recentDeliveries->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Tracking #</th>
                                    <th>Receiver</th>
                                    <th>Delivered On</th>
                                    <th>Amount</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentDeliveries as $delivery)
                                <tr>
                                    <td>
                                        <strong>{{ $delivery->tracking_no }}</strong>
                                    </td>
                                    <td>
                                        <small>{{ $delivery->receiver->name ?? 'N/A' }}</small>
                                        <div class="text-muted">{{ $delivery->receiver->phone ?? '' }}</div>
                                    </td>
                                    <td>
                                        <small>{{ optional($delivery->actual_delivery_date)->format('d M, Y') ?? 'N/A' }}</small>
                                        <div class="text-muted">{{ optional($delivery->actual_delivery_date)->format('h:i A') ?? '' }}</div>
                                    </td>
                                    <td class="fw-semibold text-success">
                                        pkr {{ number_format($delivery->price, 2) }}
                                    </td>
                                    <td>
                                        <a href="{{ route('agent.couriers.show', $delivery->id) }}" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-4">
                        <i class="fas fa-truck fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No recent deliveries</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Branch Comparison -->
    @if($branchComparison)
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-building me-2"></i>
                        Branch Performance Comparison
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center">
                            <div class="p-4">
                                <h2 class="text-primary">{{ number_format($branchComparison->my_percentage ?? 0, 1) }}%</h2>
                                <p class="text-muted">Your Market Share</p>
                            </div>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="p-4">
                                <h2 class="text-success">{{ $branchComparison->my_couriers ?? 0 }}</h2>
                                <p class="text-muted">Your Couriers in Branch</p>
                            </div>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="p-4">
                                <h2 class="text-info">{{ $branchComparison->total ?? 0 }}</h2>
                                <p class="text-muted">Total Branch Couriers</p>
                            </div>
                        </div>
                    </div>
                    <div class="progress" style="height: 30px;">
                        <div class="progress-bar bg-success" role="progressbar" 
                             style="width: {{ $branchComparison->my_percentage ?? 0 }}%;" 
                             aria-valuenow="{{ $branchComparison->my_percentage ?? 0 }}" 
                             aria-valuemin="0" 
                             aria-valuemax="100">
                            {{ number_format($branchComparison->my_percentage ?? 0, 1) }}% (Your Share)
                        </div>
                        <div class="progress-bar bg-secondary" role="progressbar" 
                             style="width: {{ 100 - ($branchComparison->my_percentage ?? 0) }}%;" 
                             aria-valuenow="{{ 100 - ($branchComparison->my_percentage ?? 0) }}" 
                             aria-valuemin="0" 
                             aria-valuemax="100">
                            {{ number_format(100 - ($branchComparison->my_percentage ?? 0), 1) }}% (Others)
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
    
    <!-- Footer -->
    <div class="text-center mt-4 mb-4 text-muted">
        <p>Report generated on {{ now()->format('d F Y h:i A') }}</p>
        <p class="small">© {{ date('Y') }} Courier Management System - Agent Performance Report</p>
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
    
    .progress {
        border-radius: 10px;
        overflow: hidden;
    }
    
    /* Print styles */
    @media print {
        .btn, .card-header, .card-footer {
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
        
        .text-center.mt-4.mb-4.text-muted {
            display: none !important;
        }
    }
</style>

@if(count($chartData) > 0 || count($statusBreakdown) > 0)
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        @if(count($chartData) > 0)
        // Monthly Performance Chart
        const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
        new Chart(monthlyCtx, {
            type: 'bar',
            data: {
                labels: @json($chartLabels),
                datasets: [
                    {
                        label: 'Couriers',
                        data: @json($chartData),
                        backgroundColor: 'rgba(54, 162, 235, 0.7)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1,
                        yAxisID: 'y'
                    }
                    @php
                        $hasRevenueData = false;
                        if (count($chartRevenue) > 0) {
                            // Check if any revenue data is greater than 0
                            foreach ($chartRevenue as $revenue) {
                                if ($revenue > 0) {
                                    $hasRevenueData = true;
                                    break;
                                }
                            }
                        }
                    @endphp
                    @if($hasRevenueData)
                    ,{
                        label: 'Revenue (pkr)',
                        data: @json($chartRevenue),
                        backgroundColor: 'rgba(75, 192, 192, 0.5)',
                        borderColor: 'rgba(75, 192, 192, 1)',
                        borderWidth: 1,
                        type: 'line',
                        yAxisID: 'y1'
                    }
                    @endif
                ]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        type: 'linear',
                        position: 'left',
                        title: {
                            display: true,
                            text: 'Number of Couriers'
                        }
                    }
                    @if($hasRevenueData)
                    ,y1: {
                        beginAtZero: true,
                        type: 'linear',
                        position: 'right',
                        title: {
                            display: true,
                            text: 'Revenue (pkr)'
                        },
                        grid: {
                            drawOnChartArea: false
                        }
                    }
                    @endif
                },
                plugins: {
                    legend: {
                        position: 'top',
                    }
                }
            }
        });
        @endif

        @if(count($statusBreakdown) > 0)
        // Status Breakdown Chart
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        
        // Prepare status data
        const statusData = @json($statusBreakdown);
        const statusLabels = Object.keys(statusData).map(key => 
            key.replace('_', ' ').charAt(0).toUpperCase() + key.replace('_', ' ').slice(1)
        );
        const statusValues = Object.values(statusData);
        
        const statusColors = {
            'Booked': 'rgba(54, 162, 235, 0.7)',
            'In transit': 'rgba(255, 206, 86, 0.7)',
            'Out for delivery': 'rgba(255, 159, 64, 0.7)',
            'Delivered': 'rgba(75, 192, 192, 0.7)',
            'Failed': 'rgba(255, 99, 132, 0.7)',
            'Returned': 'rgba(153, 102, 255, 0.7)',
            'Cancelled': 'rgba(201, 203, 207, 0.7)'
        };
        
        const backgroundColors = statusLabels.map(label => 
            statusColors[label] || 'rgba(201, 203, 207, 0.7)'
        );
        
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: statusLabels,
                datasets: [{
                    data: statusValues,
                    backgroundColor: backgroundColors,
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'right',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.raw || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = Math.round((value / total) * 100);
                                return `${label}: ${value} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
        @endif
    });

    function printReport() {
        window.print();
    }

    function exportToExcel() {
        // Create CSV data
        let csv = [];
        
        // Add header
        csv.push(['AGENT PERFORMANCE REPORT']);
        csv.push(['Agent:', '{{ Auth::user()->name }}']);
        csv.push(['Agent Code:', '{{ $agent->agent_code ?? "N/A" }}']);
        csv.push(['Branch:', '{{ $agent->branch->city ?? "N/A" }}']);
        csv.push(['Report Period:', '{{ date("F Y") }}']);
        csv.push(['Generated On:', '{{ now()->format("d/m/Y h:i A") }}']);
        csv.push([]);
        
        // Statistics
        csv.push(['STATISTICS']);
        csv.push(['Total Couriers', '{{ $stats["total_couriers"] ?? 0 }}']);
        csv.push(["Today's Couriers", '{{ $stats["today_couriers"] ?? 0 }}']);
        csv.push(['Delivered Today', '{{ $stats["delivered_today"] ?? 0 }}']);
        csv.push(['Total Revenue', 'pkr {{ number_format($stats["total_revenue"] ?? 0) }}']);
        csv.push(['Pending Payments', 'pkr {{ number_format($stats["pending_payments"] ?? 0) }}']);
        csv.push([]);
        
        // Today's Couriers
        csv.push(["TODAY'S COURIERS"]);
        csv.push(['Tracking No', 'Sender', 'Receiver', 'Status', 'Amount']);
        @foreach($todayCouriers as $courier)
        csv.push([
            '{{ $courier->tracking_no }}',
            '{{ $courier->sender->name ?? "N/A" }}',
            '{{ $courier->receiver->name ?? "N/A" }}',
            '{{ $courier->status ?? "N/A" }}',
            'pkr {{ number_format($courier->price ?? 0, 2) }}'
        ]);
        @endforeach
        csv.push([]);
        
        // Recent Deliveries
        csv.push(['RECENT DELIVERIES']);
        csv.push(['Tracking No', 'Receiver', 'Phone', 'Delivered On', 'Amount']);
        @foreach($recentDeliveries as $delivery)
        csv.push([
            '{{ $delivery->tracking_no }}',
            '{{ $delivery->receiver->name ?? "N/A" }}',
            '{{ $delivery->receiver->phone ?? "N/A" }}',
            '{{ optional($delivery->actual_delivery_date)->format("d/m/Y h:i A") ?? "N/A" }}',
            'pkr {{ number_format($delivery->price ?? 0, 2) }}'
        ]);
        @endforeach
        
        @if($weeklyPerformance && count($weeklyPerformance) > 0)
        csv.push([]);
        csv.push(['WEEKLY PERFORMANCE']);
        csv.push(['Week', 'Total Couriers', 'Delivered', 'Success Rate', 'Revenue']);
        @foreach($weeklyPerformance as $week)
        csv.push([
            'Week {{ $week->week }}',
            '{{ $week->total }}',
            '{{ $week->delivered }}',
            '{{ number_format($week->success_rate, 1) }}%',
            'pkr {{ number_format($week->revenue ?? 0, 2) }}'
        ]);
        @endforeach
        @endif
        
        // Convert to CSV string
        const csvContent = csv.map(row => 
            row.map(cell => {
                if (cell === null || cell === undefined) return '""';
                const stringCell = String(cell).replace(/"/g, '""');
                return `"${stringCell}"`;
            }).join(',')
        ).join('\n');
        
        // Create blob and download
        const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        const url = URL.createObjectURL(blob);
        
        link.setAttribute('href', url);
        link.setAttribute('download', `agent_performance_{{ Auth::user()->name }}_{{ date('Y-m-d') }}.csv`);
        link.style.visibility = 'hidden';
        
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
</script>
@endif
@endsection