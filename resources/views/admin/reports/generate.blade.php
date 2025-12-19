@extends('layouts.admin')

@section('title', 'Report Generated')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="mb-0">Report: {{ $title }}</h2>
                <div class="btn-group">
                    <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i> Back to Reports
                    </a>
                    <button onclick="printReport()" class="btn btn-primary">
                        <i class="fas fa-print me-2"></i> Print Report
                    </button>
                    <button onclick="exportToExcel()" class="btn btn-success">
                        <i class="fas fa-file-excel me-2"></i> Export Excel
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Report Summary -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="stat-card">
                <h5 class="mb-3">Report Summary</h5>
                <div class="row text-center">
                    <div class="col-md-3 mb-3">
                        <div class="display-6 text-primary">{{ $summary['total_shipments'] }}</div>
                        <small class="text-muted">Total Shipments</small>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="display-6 text-success">{{ $summary['delivered'] }}</div>
                        <small class="text-muted">Delivered</small>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="display-6 text-warning">{{ $summary['in_transit'] }}</div>
                        <small class="text-muted">In Transit</small>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="display-6 text-info">Rs. {{ number_format($summary['total_revenue']) }}</div>
                        <small class="text-muted">Total Revenue</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Report Details -->
    <div class="row">
        <div class="col-12">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Report Details</h5>
                    <div class="small text-muted">
                        Generated on: {{ now()->format('d M Y, h:i A') }}
                    </div>
                </div>
                
                @if($couriers->count() > 0)
                    <div class="table-responsive" id="reportTable">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Tracking No</th>
                                    <th>Sender</th>
                                    <th>Receiver</th>
                                    <th>From/To</th>
                                    <th>Agent</th>
                                    <th>Status</th>
                                    <th>Price</th>
                                    <th>Payment</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($couriers as $courier)
                                <tr>
                                    <td>{{ $courier->tracking_no }}</td>
                                    <td>{{ $courier->sender->name }}</td>
                                    <td>{{ $courier->receiver->name }}</td>
                                    <td>
                                        <small>
                                            {{ $courier->from_branch }} → {{ $courier->to_branch }}
                                        </small>
                                    </td>
                                    <td>{{ $courier->agent->user->name }}</td>
                                    <td>
                                        <span class="status-badge status-{{ $courier->status }}">
                                            {{ str_replace('_', ' ', $courier->status) }}
                                        </span>
                                    </td>
                                    <td>Rs. {{ number_format($courier->price, 2) }}</td>
                                    <td>
                                        <span class="badge bg-{{ $courier->payment_status == 'paid' ? 'success' : ($courier->payment_status == 'partial' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($courier->payment_status) }}
                                        </span>
                                    </td>
                                    <td>{{ $courier->booking_date->format('d/m/Y') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="table-dark">
                                    <td colspan="6" class="text-end"><strong>Total Revenue:</strong></td>
                                    <td colspan="3">
                                        <strong>Rs. {{ number_format($couriers->sum('price'), 2) }}</strong>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-file-alt fa-4x text-muted mb-3"></i>
                        <h5 class="text-muted">No data found for this report</h5>
                        <p class="text-muted">Try different filters or date range</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Charts -->
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="stat-card">
                <h5 class="mb-3">Status Distribution</h5>
                <canvas id="statusChart" height="250"></canvas>
            </div>
        </div>
        <div class="col-md-6">
            <div class="stat-card">
                <h5 class="mb-3">Payment Status</h5>
                <canvas id="paymentChart" height="250"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Include Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    function printReport() {
        var printContent = document.getElementById('reportTable').innerHTML;
        var originalContent = document.body.innerHTML;
        
        document.body.innerHTML = `
            <html>
                <head>
                    <title>{{ $title }}</title>
                    <style>
                        body { font-family: Arial, sans-serif; }
                        table { width: 100%; border-collapse: collapse; }
                        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                        th { background-color: #f2f2f2; }
                        .status-badge { padding: 3px 8px; border-radius: 10px; font-size: 11px; }
                        .status-booked { background: #e3f2fd; color: #1976d2; }
                        .status-in_transit { background: #fff3e0; color: #f57c00; }
                        .status-out_for_delivery { background: #fff8e1; color: #ff8f00; }
                        .status-delivered { background: #e8f5e9; color: #388e3c; }
                        .status-cancelled { background: #ffebee; color: #d32f2f; }
                    </style>
                </head>
                <body>
                    <h2>{{ $title }}</h2>
                    <p>Generated on: {{ now()->format('d M Y, h:i A') }}</p>
                    <div class="summary">
                        <p><strong>Total Shipments:</strong> {{ $summary['total_shipments'] }}</p>
                        <p><strong>Total Revenue:</strong> Rs. {{ number_format($summary['total_revenue']) }}</p>
                    </div>
                    ${printContent}
                </body>
            </html>
        `;
        
        window.print();
        document.body.innerHTML = originalContent;
        window.location.reload();
    }
    
    function exportToExcel() {
        // Create CSV content
        let csv = 'Tracking No,Sender,Receiver,From,To,Agent,Status,Price,Payment Status,Booking Date\n';
        
        @foreach($couriers as $courier)
        csv += `"{{ $courier->tracking_no }}","{{ $courier->sender->name }}","{{ $courier->receiver->name }}","{{ $courier->from_branch }}","{{ $courier->to_branch }}","{{ $courier->agent->user->name }}","{{ $courier->status }}","{{ $courier->price }}","{{ $courier->payment_status }}","{{ $courier->booking_date->format('d/m/Y') }}"\n`;
        @endforeach
        
        // Create blob and download
        const blob = new Blob([csv], { type: 'text/csv' });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'courier_report_{{ date("Y_m_d") }}.csv';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        window.URL.revokeObjectURL(url);
    }
    
    // Initialize Charts
    document.addEventListener('DOMContentLoaded', function() {
        // Status Distribution Chart
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        const statusChart = new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Booked', 'In Transit', 'Out for Delivery', 'Delivered', 'Cancelled'],
                datasets: [{
                    data: [
                        {{ $couriers->where('status', 'booked')->count() }},
                        {{ $couriers->where('status', 'in_transit')->count() }},
                        {{ $couriers->where('status', 'out_for_delivery')->count() }},
                        {{ $couriers->where('status', 'delivered')->count() }},
                        {{ $couriers->where('status', 'cancelled')->count() }}
                    ],
                    backgroundColor: [
                        '#e3f2fd',
                        '#fff3e0',
                        '#fff8e1',
                        '#e8f5e9',
                        '#ffebee'
                    ],
                    borderColor: [
                        '#1976d2',
                        '#f57c00',
                        '#ff8f00',
                        '#388e3c',
                        '#d32f2f'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    }
                }
            }
        });
        
        // Payment Status Chart
        const paymentCtx = document.getElementById('paymentChart').getContext('2d');
        const paymentChart = new Chart(paymentCtx, {
            type: 'bar',
            data: {
                labels: ['Paid', 'Unpaid', 'Partial'],
                datasets: [{
                    label: 'Number of Couriers',
                    data: [
                        {{ $couriers->where('payment_status', 'paid')->count() }},
                        {{ $couriers->where('payment_status', 'unpaid')->count() }},
                        {{ $couriers->where('payment_status', 'partial')->count() }}
                    ],
                    backgroundColor: [
                        '#27ae60',
                        '#e74c3c',
                        '#f39c12'
                    ],
                    borderColor: [
                        '#219653',
                        '#c0392b',
                        '#d68910'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    });
</script>
@endsection