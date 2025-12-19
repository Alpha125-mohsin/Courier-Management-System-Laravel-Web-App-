@extends('layouts.admin')

@section('title', 'Generate Reports')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="mb-0">Generate Reports</h2>
            <p class="text-muted">Generate various types of reports for analysis</p>
        </div>
    </div>
    
    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="stat-card h-100">
                <div class="text-center mb-4">
                    <div class="display-1 text-primary">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <h4>Date Wise Report</h4>
                    <p class="text-muted">Generate report for specific date range</p>
                </div>
                
                <form action="{{ route('admin.reports.generate') }}" method="POST" target="_blank">
                    @csrf
                    <input type="hidden" name="report_type" value="date_wise">
                    
                    <div class="mb-3">
                        <label class="form-label">Start Date *</label>
                        <input type="date" 
                               class="form-control" 
                               name="start_date" 
                               value="{{ date('Y-m-d', strtotime('-30 days')) }}"
                               required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">End Date *</label>
                        <input type="date" 
                               class="form-control" 
                               name="end_date" 
                               value="{{ date('Y-m-d') }}"
                               required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Output Format *</label>
                        <select class="form-select" name="format" required>
                            
                            <option value="pdf">PDF Document</option>
                            <option value="view">View in Browser</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-download me-2"></i> Generate Report
                    </button>
                </form>
            </div>
        </div>
        
        <div class="col-lg-4 mb-4">
            <div class="stat-card h-100">
                <div class="text-center mb-4">
                    <div class="display-1 text-success">
                        <i class="fas fa-city"></i>
                    </div>
                    <h4>City Wise Report</h4>
                    <p class="text-muted">Generate report for specific city</p>
                </div>
                
                <form action="{{ route('admin.reports.generate') }}" method="POST" target="_blank">
                    @csrf
                    <input type="hidden" name="report_type" value="city_wise">
                    
                    <div class="mb-3">
                        <label class="form-label">Select City *</label>
                        <select class="form-select" name="city" required>
                            <option value="">Select City</option>
                            @foreach($cities as $city)
                                <option value="{{ $city }}">{{ $city }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Output Format *</label>
                        <select class="form-select" name="format" required>
                            
                            <option value="pdf">PDF Document</option>
                            <option value="view">View in Browser</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-success w-100">
                        <i class="fas fa-download me-2"></i> Generate Report
                    </button>
                </form>
            </div>
        </div>
        
        <div class="col-lg-4 mb-4">
            <div class="stat-card h-100">
                <div class="text-center mb-4">
                    <div class="display-1 text-warning">
                        <i class="fas fa-building"></i>
                    </div>
                    <h4>Branch Wise Report</h4>
                    <p class="text-muted">Generate report for specific branch</p>
                </div>
                
                <form action="{{ route('admin.reports.generate') }}" method="POST" target="_blank">
                    @csrf
                    <input type="hidden" name="report_type" value="branch_wise">
                    
                    <div class="mb-3">
                        <label class="form-label">Select Branch *</label>
                        <select class="form-select" name="branch_id" required>
                            <option value="">Select Branch</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}">{{ $branch->name }} ({{ $branch->city }})</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Output Format *</label>
                        <select class="form-select" name="format" required>
                         
                            <option value="pdf">PDF Document</option>
                            <option value="view">View in Browser</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-warning w-100">
                        <i class="fas fa-download me-2"></i> Generate Report
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Quick Reports -->
    <div class="row">
        <div class="col-12">
            <div class="stat-card">
                <h5 class="mb-3">Quick Reports</h5>
                <div class="row">
                    <div class="col-md-3 mb-2">
                        <a href="{{ route('admin.reports.daily') }}" class="btn btn-info w-100">
                            <i class="fas fa-calendar-day me-2"></i> Daily Summary
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="{{ route('admin.reports.branch.performance') }}" class="btn btn-primary w-100">
                            <i class="fas fa-chart-line me-2"></i> Branch Performance
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="{{ route('admin.reports.generate') }}?type=agent_wise" class="btn btn-success w-100">
                            <i class="fas fa-users me-2"></i> Agent Performance
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="{{ route('admin.reports.generate') }}?type=revenue" class="btn btn-warning w-100">
                            <i class="fas fa-money-bill-wave me-2"></i> Revenue Report
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Generated Reports -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="stat-card">
                <h5 class="mb-3">Recently Generated Reports</h5>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Report Type</th>
                                <th>Parameters</th>
                                <th>Generated On</th>
                                <th>Generated By</th>
                                <th>Format</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Date Wise Report</td>
                                <td>01 Jan 2024 - 31 Jan 2024</td>
                                <td>01 Feb 2024 14:30</td>
                                <td>Admin User</td>
            
                                <td>
                                    <button class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-download"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>City Wise Report</td>
                                <td>Karachi</td>
                                <td>25 Jan 2024 11:15</td>
                                <td>Admin User</td>
                                <td><span class="badge bg-danger">PDF</span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-download"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection