<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Welcome to Courier Management System</title>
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
            padding: 40px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: #f8f9fa;
            padding: 40px;
            border-radius: 0 0 10px 10px;
        }
        .welcome-icon {
            font-size: 60px;
            color: #3498db;
            margin: 20px 0;
        }
        .feature-list {
            list-style: none;
            padding: 0;
        }
        .feature-list li {
            padding: 10px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        .feature-list li:before {
            content: "✓";
            color: #27ae60;
            font-weight: bold;
            margin-right: 10px;
        }
        .btn {
            display: inline-block;
            padding: 15px 30px;
            background: #27ae60;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
            font-weight: bold;
        }
        .credentials {
            background: white;
            border: 2px solid #e0e0e0;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
            text-align: center;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Welcome Aboard!</h1>
        <p>Your account has been successfully created</p>
    </div>
    
    <div class="content">
        <div style="text-align: center;">
            <div class="welcome-icon">🚚</div>
            <h2>Welcome to Courier Management System</h2>
            <p>Dear {{ $user->name }},</p>
            <p>Thank you for joining our courier management platform. We're excited to have you on board!</p>
        </div>
        
        @if(isset($password))
        <div class="credentials">
            <h3>Your Account Credentials:</h3>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Password:</strong> {{ $password }}</p>
            <p><small>Please change your password after first login.</small></p>
        </div>
        @endif
        
        <h3>What You Can Do:</h3>
        <ul class="feature-list">
            <li>Track your couriers in real-time</li>
            <li>View shipment history and status</li>
            <li>Receive SMS and email notifications</li>
            <li>Print courier receipts</li>
            <li>Manage your profile information</li>
        </ul>
        
        @if($user->role == 'agent')
        <div class="credentials">
            <h3>Agent Information:</h3>
            <p><strong>Agent Code:</strong> {{ $user->agent->agent_code }}</p>
            <p><strong>Branch:</strong> {{ $user->agent->branch->name }}, {{ $user->agent->branch->city }}</p>
            <p><strong>Designation:</strong> {{ $user->agent->designation }}</p>
            <p><small>Note: As an agent, you can only access couriers from your assigned branch.</small></p>
        </div>
        @endif
        
        <div style="text-align: center;">
            <a href="{{ $loginUrl }}" class="btn">Login to Your Account</a>
        </div>
        
        <h3>Getting Started:</h3>
        <ol>
            <li>Login to your account using the button above</li>
            <li>Complete your profile information</li>
            <li>Start tracking your couriers</li>
            <li>Contact support if you need any help</li>
        </ol>
        
        <div class="footer">
            <p>This is an automated welcome email from Courier Management System.</p>
            <p>
                Need assistance? Our support team is here to help!<br>
                📞 021-1234567 | 📧 support@courier.com<br>
                Working Hours: 9:00 AM - 6:00 PM (Monday to Saturday)
            </p>
            <p>© {{ date('Y') }} Courier Management System. All rights reserved.</p>
        </div>
    </div>
</body>
</html>