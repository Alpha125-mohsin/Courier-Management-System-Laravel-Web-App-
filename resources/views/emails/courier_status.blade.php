<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Courier Status Update - {{ $courier->tracking_no }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 0 0 10px 10px;
        }
        .tracking-box {
            background: white;
            border: 2px dashed #3498db;
            padding: 20px;
            text-align: center;
            margin: 20px 0;
            border-radius: 10px;
        }
        .tracking-number {
            font-size: 24px;
            font-weight: bold;
            color: #2c3e50;
            letter-spacing: 2px;
        }
        .status-badge {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 20px;
            font-weight: bold;
            margin: 10px 0;
        }
        .status-booked { background: #e3f2fd; color: #1976d2; }
        .status-in_transit { background: #fff3e0; color: #f57c00; }
        .status-out_for_delivery { background: #fff8e1; color: #ff8f00; }
        .status-delivered { background: #e8f5e9; color: #388e3c; }
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .details-table th {
            background: #f8f9fa;
            text-align: left;
            padding: 10px;
            border-bottom: 1px solid #dee2e6;
            width: 30%;
        }
        .details-table td {
            padding: 10px;
            border-bottom: 1px solid #dee2e6;
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
            text-align: center;
            font-size: 12px;
            color: #666;
        }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Courier Status Update</h1>
        <p>Your courier status has been updated</p>
    </div>
    
    <div class="content">
        <div class="tracking-box">
            <div class="tracking-number">{{ $courier->tracking_no }}</div>
            <div class="status-badge status-{{ $courier->status }}">
                {{ str_replace('_', ' ', strtoupper($courier->status)) }}
            </div>
            <p>Current Location: {{ $courier->current_location ?? 'In Transit' }}</p>
        </div>
        
        <h3>Shipment Details</h3>
        <table class="details-table">
            <tr>
                <th>Sender:</th>
                <td>{{ $courier->sender->name }}</td>
            </tr>
            <tr>
                <th>Receiver:</th>
                <td>{{ $courier->receiver->name }}</td>
            </tr>
            <tr>
                <th>From:</th>
                <td>{{ $courier->from_branch }}</td>
            </tr>
            <tr>
                <th>To:</th>
                <td>{{ $courier->to_branch }}</td>
            </tr>
            <tr>
                <th>Booking Date:</th>
                <td>{{ $courier->booking_date->format('d M Y') }}</td>
            </tr>
            <tr>
                <th>Expected Delivery:</th>
                <td>{{ $courier->expected_delivery_date->format('d M Y') }}</td>
            </tr>
            @if($courier->actual_delivery_date)
            <tr>
                <th>Actual Delivery:</th>
                <td>{{ $courier->actual_delivery_date->format('d M Y') }}</td>
            </tr>
            @endif
        </table>
        
        <h3>Latest Update</h3>
        <p>{{ $statusLog->description ?? 'Status has been updated.' }}</p>
        <p><strong>Updated at:</strong> {{ ($statusLog->created_at ?? now())->format('d M Y h:i A') }}</p>
        
        <div style="text-align: center;">
            <a href="{{ $trackingUrl }}" class="btn">Track Your Courier</a>
        </div>
        
        <div class="footer">
            <p>This is an automated email from Courier Management System.</p>
            <p>
                Need help? Contact us at support@courier.com or call 021-1234567<br>
                © {{ date('Y') }} Courier Management System. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>