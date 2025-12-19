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
                            <h2 class="mb-1">₹{{ number_format($stats['total_revenue'] ?? 0) }}</h2>
                            <p class="text-muted mb-1">Total Revenue</p>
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
                            <h4 class="mb-1">₹{{ number_format($stats['pending_payments'] ?? 0) }}</h4>
                            <p class="text-muted mb-1">Pending Payments</p>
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
                            <h4 class="mb-1">₹{{ number_format($avgRevenue, 2) }}</h4>
                            <p class="text-muted mb-1">Avg. per Courier</p>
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
        
        <!-- Status Breakdown -->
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
                                <tr>
                                    <td>
                                        <strong>Week {{ $week->week }}</strong>
                                    </td>
                                    <td>{{ $week->total }}</td>
                                    <td>
                                        <span class="badge bg-success">{{ $week->delivered }}</span>
                                    </td>
                                    <td>
                                        @php
                                            $rate = $week->success_rate;
                                            $color = 'danger';
                                            if ($rate >= 90) $color = 'success';
                                            elseif ($rate >= 75) $color = 'info';
                                            elseif ($rate >= 60) $color = 'warning';
                                        @endphp
                                        <span class="badge bg-{{ $color }}">{{ number_format($rate, 1) }}%</span>
                                    </td>
                                    <td class="fw-semibold text-success">
                                        ₹{{ number_format($week->revenue ?? 0, 2) }}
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
                                        <span class="badge bg-{{ $courier->status == 'delivered' ? 'success' : ($courier->status == 'in_transit' ? 'info' : 'warning') }}">
                                            {{ str_replace('_', ' ', $courier->status) }}
                                        </span>
                                    </td>
                                    <td class="fw-semibold">
                                        ₹{{ number_format($courier->price, 2) }}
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
                                        ₹{{ number_format($delivery->price, 2) }}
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
                                <h2 class="text-primary">{{ $branchComparison->my_percentage ?? 0 }}%</h2>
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
                            {{ $branchComparison->my_percentage ?? 0 }}% (Your Share)
                        </div>
                        <div class="progress-bar bg-secondary" role="progressbar" 
                             style="width: {{ 100 - ($branchComparison->my_percentage ?? 0) }}%;" 
                             aria-valuenow="{{ 100 - ($branchComparison->my_percentage ?? 0) }}" 
                             aria-valuemin="0" 
                             aria-valuemax="100">
                            {{ 100 - ($branchComparison->my_percentage ?? 0) }}% (Others)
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
    }
</style>

@if(count($chartData) > 0 || count($statusBreakdown) > 0)
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        @if(count($chartData) > 0)
        // Monthly Performance Chart
        const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
        const monthlyChart = new Chart(monthlyCtx, {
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
                    @if(count($chartRevenue) > 0)
                    ,{
                        label: 'Revenue (₹)',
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
                    @if(count($chartRevenue) > 0)
                    ,y1: {
                        beginAtZero: true,
                        type: 'linear',
                        position: 'right',
                        title: {
                            display: true,
                            text: 'Revenue (₹)'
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
        const statusData = {
            @foreach($statusBreakdown as $status => $count)
                '{{ ucfirst(str_replace("_", " ", $status)) }}': {{ $count }},
            @endforeach
        };
        
        const statusLabels = Object.keys(statusData);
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
        
        const backgroundColors = statusLabels.map(label => statusColors[label] || 'rgba(201, 203, 207, 0.7)');
        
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
        csv.push(['Agent Performance Report', '', '', '']);
        csv.push(['Agent:', '{{ Auth::user()->name }}', 'Agent Code:', '{{ $agent->agent_code ?? "N/A" }}']);
        csv.push(['Branch:', '{{ $agent->branch->city ?? "N/A" }}', 'Period:', '{{ date("F Y") }}']);
        csv.push([]);
        
        // Add statistics
        csv.push(['Statistics', 'Value']);
        csv.push(['Total Couriers', '{{ $stats["total_couriers"] ?? 0 }}']);
        csv.push(['Today\'s Couriers', '{{ $stats["today_couriers"] ?? 0 }}']);
        csv.push(['Delivered Today', '{{ $stats["delivered_today"] ?? 0 }}']);
        csv.push(['Total Revenue', '₹{{ number_format($stats["total_revenue"] ?? 0) }}']);
        csv.push(['Pending Payments', '₹{{ number_format($stats["pending_payments"] ?? 0) }}']);
        csv.push([]);
        
        // Add weekly performance if available
        @if($weeklyPerformance && count($weeklyPerformance) > 0)
        csv.push(['Weekly Performance']);
        csv.push(['Week', 'Total', 'Delivered', 'Success Rate']);
        @foreach($weeklyPerformance as $week)
            csv.push(['Week {{ $week->week }}', '{{ $week->total }}', '{{ $week->delivered }}', '{{ $week->success_rate }}%']);
        @endforeach
        csv.push([]);
        @endif
        
        // Add status breakdown if available
        @if(count($statusBreakdown) > 0)
        csv.push(['Status Breakdown']);
        csv.push(['Status', 'Count']);
        @foreach($statusBreakdown as $status => $count)
            csv.push(['{{ ucfirst(str_replace("_", " ", $status)) }}', '{{ $count }}']);
        @endforeach
        @endif
        
        // Convert to CSV string
        let csvString = csv.map(row => row.map(cell => `"${cell}"`).join(',')).join('\n');
        let blob = new Blob([csvString], { type: 'text/csv' });
        let url = URL.createObjectURL(blob);
        
        // Create download link
        let a = document.createElement('a');
        a.href = url;
        a.download = 'Agent_Performance_{{ Auth::user()->name }}_{{ date("Y-m-d") }}.csv';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
    }
</script>
@endif
@endsection