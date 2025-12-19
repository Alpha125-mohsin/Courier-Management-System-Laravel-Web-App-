<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Courier Details - {{ $courier->tracking_no }}</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                font-size: 12pt;
            }
            .container {
                max-width: 100% !important;
                padding: 0 !important;
            }
        }
        
        body {
            font-family: Arial, sans-serif;
        }
        
        .print-header {
            border-bottom: 3px solid #333;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        
        .company-logo {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .tracking-number {
            font-size: 24px;
            font-weight: bold;
            color: #2c3e50;
            text-align: center;
            margin: 20px 0;
        }
        
        .section-title {
            background: #f8f9fa;
            padding: 10px;
            border-left: 4px solid #3498db;
            margin: 20px 0;
            font-weight: bold;
        }
        
        .details-table th {
            background: #f8f9fa;
            width: 30%;
        }
        
        .status-timeline {
            position: relative;
            padding-left: 20px;
        }
        
        .status-timeline:before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #e0e0e0;
        }
        
        .status-point {
            position: relative;
            margin-bottom: 20px;
        }
        
        .status-point:before {
            content: '';
            position: absolute;
            left: -26px;
            top: 5px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #3498db;
            border: 2px solid white;
            box-shadow: 0 0 0 2px #3498db;
        }
        
        .status-point.active:before {
            background: #27ae60;
            box-shadow: 0 0 0 2px #27ae60;
        }
        
        .status-badge {
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
            margin: 5px 0;
        }
        
        .status-booked { background: #e3f2fd; color: #1976d2; }
        .status-in_transit { background: #fff3e0; color: #f57c00; }
        .status-out_for_delivery { background: #fff8e1; color: #ff8f00; }
        .status-delivered { background: #e8f5e9; color: #388e3c; }
        
        .barcode {
            text-align: center;
            margin: 30px 0;
            padding: 20px;
            border: 1px dashed #ddd;
        }
        
        .footer-note {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            font-size: 11px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <div class="no-print mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <a href="javascript:history.back()" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Back
                </a>
                <button onclick="window.print()" class="btn btn-primary">
                    <i class="fas fa-print me-2"></i> Print
                </button>
            </div>
        </div>
        
        <div class="print-header">
            <div class="company-logo">
                <h2 class="mb-1">COURIER MANAGEMENT SYSTEM</h2>
                <p class="text-muted mb-0">Official Courier Receipt</p>
            </div>
            
            <div class="tracking-number">
                TRACKING NUMBER: {{ $courier->tracking_no }}
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <p class="mb-1"><strong>Booking Date:</strong> {{ $courier->booking_date->format('d M Y') }}</p>
                    <p class="mb-0"><strong>Print Date:</strong> {{ now()->format('d M Y h:i A') }}</p>
                </div>
                <div class="col-md-6 text-end">
                    <p class="mb-1"><strong>Status:</strong></p>
                    <span class="status-badge status-{{ $courier->status }}">
                        {{ str_replace('_', ' ', strtoupper($courier->status)) }}
                    </span>
                </div>
            </div>
        </div>
        
        <div class="row mb-4">
            <!-- Sender Information -->
            <div class="col-md-6">
                <h5 class="section-title">SENDER INFORMATION</h5>
                <table class="table details-table">
                    <tr>
                        <th>Name:</th>
                        <td>{{ $courier->sender->name }}</td>
                    </tr>
                    <tr>
                        <th>Phone:</th>
                        <td>{{ $courier->sender->phone }}</td>
                    </tr>
                    <tr>
                        <th>Address:</th>
                        <td>{{ $courier->sender->address }}</td>
                    </tr>
                    <tr>
                        <th>City:</th>
                        <td>{{ $courier->sender->city }}</td>
                    </tr>
                </table>
            </div>
            
            <!-- Receiver Information -->
            <div class="col-md-6">
                <h5 class="section-title">RECEIVER INFORMATION</h5>
                <table class="table details-table">
                    <tr>
                        <th>Name:</th>
                        <td>{{ $courier->receiver->name }}</td>
                    </tr>
                    <tr>
                        <th>Phone:</th>
                        <td>{{ $courier->receiver->phone }}</td>
                    </tr>
                    <tr>
                        <th>Address:</th>
                        <td>{{ $courier->receiver->address }}</td>
                    </tr>
                    <tr>
                        <th>City:</th>
                        <td>{{ $courier->receiver->city }}</td>
                    </tr>
                </table>
            </div>
        </div>
        
        <!-- Shipment Details -->
        <h5 class="section-title">SHIPMENT DETAILS</h5>
        <table class="table details-table mb-4">
            <tr>
                <th>From Branch:</th>
                <td>{{ $courier->from_branch }}</td>
                <th>To Branch:</th>
                <td>{{ $courier->to_branch }}</td>
            </tr>
            <tr>
                <th>Weight:</th>
                <td>{{ $courier->weight }} kg</td>
                <th>Courier Type:</th>
                <td>{{ $courier->courier_type }}</td>
            </tr>
            <tr>
                <th>Price:</th>
                <td>Rs. {{ number_format($courier->price, 2) }}</td>
                <th>Payment Status:</th>
                <td>
                    <span class="badge bg-{{ $courier->payment_status == 'paid' ? 'success' : ($courier->payment_status == 'partial' ? 'warning' : 'danger') }}">
                        {{ strtoupper($courier->payment_status) }}
                    </span>
                </td>
            </tr>
            <tr>
                <th>Booking Date:</th>
                <td>{{ $courier->booking_date->format('d M Y') }}</td>
                <th>Expected Delivery:</th>
                <td>{{ $courier->expected_delivery_date->format('d M Y') }}</td>
            </tr>
            @if($courier->actual_delivery_date)
            <tr>
                <th>Actual Delivery:</th>
                <td colspan="3">{{ $courier->actual_delivery_date->format('d M Y') }}</td>
            </tr>
            @endif
        </table>
        
        <!-- Status Timeline -->
        <h5 class="section-title">SHIPMENT STATUS TIMELINE</h5>
        <div class="status-timeline mb-4">
            @php
                $statuses = ['booked', 'in_transit', 'out_for_delivery', 'delivered'];
                $currentStatus = array_search($courier->status, $statuses);
            @endphp
            
            @foreach($courier->statusLogs as $log)
            <div class="status-point {{ $loop->first ? 'active' : '' }}">
                <div class="d-flex justify-content-between">
                    <strong>{{ str_replace('_', ' ', strtoupper($log->status)) }}</strong>
                    <span class="text-muted">{{ $log->created_at->format('d M Y h:i A') }}</span>
                </div>
                @if($log->location)
                    <p class="mb-1"><small>Location: {{ $log->location }}</small></p>
                @endif
                @if($log->description)
                    <p class="mb-0"><small>{{ $log->description }}</small></p>
                @endif
            </div>
            @endforeach
        </div>
        
        <!-- Barcode -->
        <div class="barcode">
            <div>*{{ $courier->tracking_no }}*</div>
            <small>Scan this barcode for tracking</small>
        </div>
        
        <!-- Terms and Conditions -->
        <div class="footer-note">
            <h6>Terms and Conditions:</h6>
            <ol class="small">
                <li>This is an official document from Courier Management System.</li>
                <li>Keep this receipt for future reference and tracking.</li>
                <li>For any queries, contact our customer service.</li>
                <li>Delivery dates are estimates and may vary based on conditions.</li>
                <li>Receiver must provide valid ID proof at the time of delivery.</li>
            </ol>
            
            <div class="row mt-3">
                <div class="col-md-4 text-center">
                    <p class="mb-1">___________________</p>
                    <small>Sender Signature</small>
                </div>
                <div class="col-md-4 text-center">
                    <p class="mb-1">___________________</p>
                    <small>Agent Signature</small>
                </div>
                <div class="col-md-4 text-center">
                    <p class="mb-1">___________________</p>
                    <small>Receiver Signature</small>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <p class="mb-0 small">
                    <strong>Courier Management System</strong><br>
                    Email: support@courier.com | Phone: 021-1234567<br>
                    This is a computer generated receipt, no signature required.
                </p>
            </div>
        </div>
    </div>
    
    <script>
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 1000);
        }
        
        window.onafterprint = function() {
            setTimeout(function() {
                window.close();
            }, 1000);
        }
    </script>
</body>
</html>