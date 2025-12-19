<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courier Management System</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }
        
        .hero-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, #1a2530 100%);
            color: white;
            padding: 100px 0;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section:before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 50%;
            height: 100%;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0,0 L100,0 L100,100 Z" fill="rgba(255,255,255,0.1)"/></svg>');
            background-size: cover;
        }
        
        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 20px;
        }
        
        .hero-subtitle {
            font-size: 1.2rem;
            opacity: 0.9;
            margin-bottom: 30px;
        }
        
        .feature-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            height: 100%;
            transition: transform 0.3s, box-shadow 0.3s;
            border: 1px solid #e0e0e0;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        
        .feature-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: var(--secondary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 30px;
        }
        
        .tracking-form {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        
        .btn-primary {
            background: var(--secondary-color);
            border: none;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-primary:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }
        
        .stat-counter {
            text-align: center;
            padding: 30px;
            border-radius: 10px;
            background: white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .counter-number {
            font-size: 3rem;
            font-weight: 800;
            color: var(--secondary-color);
        }
        
        .footer {
            background: var(--primary-color);
            color: white;
            padding: 60px 0 30px;
        }
        
        .login-options {
            background: rgba(255,255,255,0.1);
            padding: 30px;
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3" href="#">
                <i class="fas fa-shipping-fast text-primary me-2"></i> CourierSystem
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#track">Track</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary ms-3" href="{{ route('login') }}">
                            <i class="fas fa-sign-in-alt me-2"></i> Login
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Hero Section -->
    <section class="hero-section" id="home">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="hero-title">Smart Courier Management Made Simple</h1>
                    <p class="hero-subtitle">
                        Track, manage, and optimize your courier operations with our powerful 
                        web-based management system. Real-time tracking, automated reports, 
                        and seamless communication.
                    </p>
                    <div class="d-flex gap-3">
                        <a href="#track" class="btn btn-primary btn-lg">
                            <i class="fas fa-search me-2"></i> Track Now
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-user-plus me-2"></i> Register Free
                        </a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="text-center">
                        <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='400' height='300' viewBox='0 0 400 300'%3E%3Crect width='400' height='300' fill='%23219653'/%3E%3Cpath d='M100,100 L300,100 L250,200 L150,200 Z' fill='%233498db'/%3E%3Ccircle cx='200' cy='150' r='50' fill='%23e74c3c'/%3E%3Cpath d='M50,250 L350,250 L350,280 L50,280 Z' fill='%232c3e50'/%3E%3C/svg%3E" 
                             alt="Courier Illustration" 
                             class="img-fluid rounded-3">
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Statistics -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="stat-counter">
                        <div class="counter-number" data-count="10000">10,000+</div>
                        <p class="mb-0">Couriers Delivered</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-counter">
                        <div class="counter-number" data-count="50">50+</div>
                        <p class="mb-0">Cities Covered</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-counter">
                        <div class="counter-number" data-count="5000">5,000+</div>
                        <p class="mb-0">Happy Customers</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-counter">
                        <div class="counter-number" data-count="24">24/7</div>
                        <p class="mb-0">Customer Support</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Tracking Section -->
    <section class="py-5" id="track">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="tracking-form">
                        <h2 class="text-center mb-4">Track Your Courier</h2>
                        <form action="{{ route('track.courier') }}" method="POST">
                            @csrf
                            <div class="mb-4">
                                <label for="tracking_no" class="form-label">Enter Tracking Number</label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text"><i class="fas fa-barcode"></i></span>
                                    <input type="text" 
                                           class="form-control" 
                                           id="tracking_no" 
                                           name="tracking_no" 
                                           placeholder="TRK202401010001"
                                           required>
                                    <button class="btn btn-primary" type="submit">
                                        <i class="fas fa-search me-2"></i> Track
                                    </button>
                                </div>
                            </div>
                            <div class="text-center">
                                <p class="text-muted mb-0">
                                    Don't have tracking number? 
                                    <a href="{{ route('login') }}" class="text-decoration-none">Login to view your shipments</a>
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Features Section -->
    <section class="py-5 bg-light" id="features">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold">Powerful Features</h2>
                <p class="text-muted">Everything you need for efficient courier management</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <h4>Real-time Tracking</h4>
                        <p>Track your courier in real-time with live location updates and status notifications.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-file-excel"></i>
                        </div>
                        <h4>Excel Reports</h4>
                        <p>Generate detailed reports in Excel format for better analysis and record keeping.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-sms"></i>
                        </div>
                        <h4>SMS Notifications</h4>
                        <p>Automatic SMS updates for booking confirmation and delivery status.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <h4>Role-based Access</h4>
                        <p>Different access levels for Admin, Agents, and Customers with appropriate permissions.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h4>Analytics Dashboard</h4>
                        <p>Comprehensive dashboard with analytics and insights for better decision making.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-print"></i>
                        </div>
                        <h4>Print Receipts</h4>
                        <p>Print professional receipts and shipping labels directly from the system.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Login Options -->
    <section class="py-5" id="about">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="login-options">
                        <h2 class="text-center mb-4 text-white">Login Options</h2>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="card text-center h-100">
                                    <div class="card-body">
                                        <div class="display-1 text-primary mb-3">
                                            <i class="fas fa-crown"></i>
                                        </div>
                                        <h4>Admin Login</h4>
                                        <p>Full system access for administrators</p>
                                        <a href="{{ route('login') }}" class="btn btn-outline-primary">Login as Admin</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="card text-center h-100">
                                    <div class="card-body">
                                        <div class="display-1 text-success mb-3">
                                            <i class="fas fa-user-tie"></i>
                                        </div>
                                        <h4>Agent Login</h4>
                                        <p>Branch-specific access for agents</p>
                                        <a href="{{ route('login') }}" class="btn btn-outline-success">Login as Agent</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="card text-center h-100">
                                    <div class="card-body">
                                        <div class="display-1 text-info mb-3">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <h4>User Login</h4>
                                        <p>Track and manage your couriers</p>
                                        <a href="{{ route('login') }}" class="btn btn-outline-info">Login as User</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h4><i class="fas fa-shipping-fast me-2"></i> CourierSystem</h4>
                    <p class="mt-3">
                        A complete courier management solution for businesses and individuals.
                        Track, manage, and optimize your courier operations efficiently.
                    </p>
                </div>
                <div class="col-md-4 mb-4">
                    <h4>Quick Links</h4>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#home" class="text-white text-decoration-none">Home</a></li>
                        <li class="mb-2"><a href="#track" class="text-white text-decoration-none">Track Courier</a></li>
                        <li class="mb-2"><a href="#features" class="text-white text-decoration-none">Features</a></li>
                        <li class="mb-2"><a href="{{ route('login') }}" class="text-white text-decoration-none">Login</a></li>
                        <li class="mb-2"><a href="{{ route('register') }}" class="text-white text-decoration-none">Register</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h4>Contact Us</h4>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            Main Office, Karachi, Pakistan
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-phone me-2"></i>
                            +92 21 1234567
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-envelope me-2"></i>
                            support@courier.com
                        </li>
                    </ul>
                </div>
            </div>
            <hr class="bg-white">
            <div class="text-center pt-3">
                <p class="mb-0">&copy; {{ date('Y') }} Courier Management System. All rights reserved.</p>
            </div>
        </div>
    </footer>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Simple counter animation
        document.addEventListener('DOMContentLoaded', function() {
            const counters = document.querySelectorAll('.counter-number');
            counters.forEach(counter => {
                const target = parseInt(counter.getAttribute('data-count'));
                const increment = target / 100;
                let current = 0;
                
                const updateCounter = () => {
                    if (current < target) {
                        current += increment;
                        counter.innerText = Math.ceil(current).toLocaleString();
                        setTimeout(updateCounter, 20);
                    } else {
                        counter.innerText = target.toLocaleString();
                    }
                };
                
                updateCounter();
            });
        });
    </script>
</body>
</html>