<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Agent Panel - Courier Management System</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }

        .sidebar {
            background: linear-gradient(180deg, #27ae60 0%, #219653 100%);
            color: white;
            min-height: 100vh;
            position: fixed;
            width: 250px;
            z-index: 100;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 12px 20px;
            margin: 2px 0;
            border-radius: 5px;
            transition: all 0.3s;
        }

        .sidebar .nav-link:hover {
            color: white;
            background: rgba(255, 255, 255, 0.1);
        }

        .sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }

        .sidebar .logo {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .main-content {
            margin-left: 250px;
            padding: 20px;
            min-height: 100vh;
        }

        .navbar-custom {
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 15px 20px;
        }

        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
        }

        .btn-primary {
            background-color: #27ae60;
            border-color: #27ae60;
        }

        .btn-primary:hover {
            background-color: #219653;
            border-color: #219653;
        }

        .table-custom {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .status-badge {
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-booked {
            background: #e3f2fd;
            color: #1976d2;
        }

        .status-in_transit {
            background: #fff3e0;
            color: #f57c00;
        }

        .status-out_for_delivery {
            background: #fff8e1;
            color: #ff8f00;
        }

        .status-delivered {
            background: #e8f5e9;
            color: #388e3c;
        }

        .status-cancelled {
            background: #ffebee;
            color: #d32f2f;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                position: relative;
                min-height: auto;
            }

            .main-content {
                margin-left: 0;
            }
        }
    </style>

    @stack('styles')
</head>

<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="logo">
                <h4><i class="fas fa-user-tie me-2"></i> Agent Panel</h4>
                <small class="text-muted">
                    {{ Auth::user()?->agent?->branch?->city ?? 'No Branch Assigned' }} Branch
                </small>

            </div>

            <nav class="nav flex-column p-3">
                <a href="{{ route('agent.dashboard') }}" class="nav-link {{ request()->routeIs('agent.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                </a>

                <div class="mt-3 text-uppercase small text-muted">Courier Management</div>

                <a href="{{ route('agent.couriers.index') }}" class="nav-link {{ request()->routeIs('agent.couriers.index') ? 'active' : '' }}">
                    <i class="fas fa-box me-2"></i> All Couriers
                </a>

                <a href="{{ route('agent.couriers.create') }}" class="nav-link {{ request()->routeIs('agent.couriers.create') ? 'active' : '' }}">
                    <i class="fas fa-plus-circle me-2"></i> New Courier
                </a>

                <a href="{{ route('agent.branch.couriers') }}" class="nav-link {{ request()->routeIs('agent.branch.couriers') ? 'active' : '' }}">
                    <i class="fas fa-building me-2"></i> Branch Couriers
                </a>

                <div class="mt-3 text-uppercase small text-muted">Reports</div>

                <a href="{{ route('agent.branch.report') }}" class="nav-link {{ request()->routeIs('agent.branch.report') ? 'active' : '' }}">
                    <i class="fas fa-chart-bar me-2"></i> Branch Report
                </a>

                <div class="mt-3 text-uppercase small text-muted">Settings</div>

                <a href="{{ route('agent.profile') }}" class="nav-link {{ request()->routeIs('agent.profile') ? 'active' : '' }}">
                    <i class="fas fa-cog me-2"></i> Profile
                </a>

                <hr class="text-muted">

                <a href="{{ route('track') }}" class="nav-link">
                    <i class="fas fa-search me-2"></i> Track Courier
                </a>

                <a href="{{ route('logout') }}" class="nav-link"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content w-100">
            <!-- Navbar -->
            <nav class="navbar navbar-expand-lg navbar-custom">
                <div class="container-fluid">
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav ms-auto">
                            <li class="nav-item">
                                <span class="nav-link">
                                    <i class="fas fa-map-marker-alt me-1"></i>
                                    {{ Auth::user()?->agent?->branch?->city ?? 'No Branch Assigned' }} Branch
                                </span>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-user-circle me-2"></i>
                                    {{ Auth::user()->name }}
                                </a>
                                <ul class="dropdown-menu">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('agent.profile') }}">
                                            <i class="fas fa-user me-2"></i> Profile
                                        </a>
                                    </li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('logout') }}"
                                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>

            <!-- Main Content Area -->
            <main class="py-4">
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- DataTables -->
    <script type="text/javascript" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <!-- Select2 -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {
            $('.data-table').DataTable({
                "pageLength": 25,
                "responsive": true
            });

            $('.select2').select2();

            setTimeout(function() {
                $('.alert').alert('close');
            }, 5000);
        });

        function quickTrack() {
            const trackingNo = $('#quick-track-input').val();
            if (!trackingNo) {
                alert('Please enter tracking number');
                return;
            }

            $.ajax({
                url: '{{ route("quick.track") }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    tracking_no: trackingNo
                },
                success: function(response) {
                    if (response.success) {
                        const data = response.data;
                        $('#tracking-result').html(`
                            <div class="alert alert-info">
                                <h5>Tracking Result</h5>
                                <p><strong>Tracking No:</strong> ${data.tracking_no}</p>
                                <p><strong>Status:</strong> <span class="status-badge status-${data.status}">${data.status.replace('_', ' ').toUpperCase()}</span></p>
                                <p><strong>Current Location:</strong> ${data.current_location || 'Not available'}</p>
                                <p><strong>Expected Delivery:</strong> ${data.expected_delivery_date}</p>
                                <a href="/track?tracking_no=${data.tracking_no}" class="btn btn-sm btn-primary">View Details</a>
                            </div>
                        `);
                    } else {
                        $('#tracking-result').html(`
                            <div class="alert alert-danger">
                                ${response.message}
                            </div>
                        `);
                    }
                }
            });
        }
    </script>


    </script>

    @stack('scripts')
</body>

</html>