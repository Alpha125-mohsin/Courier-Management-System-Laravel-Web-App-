@extends('layouts.admin')

@section('title', 'Create New Agent')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-0">Create New Agent</h2>
                    <p class="text-muted mb-0">Add a new agent to the system</p>
                </div>
                <a href="{{ route('admin.agents.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Back to Agents
                </a>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-lg-8">
            <div class="stat-card">
                <form action="{{ route('admin.agents.store') }}" method="POST">
                    @csrf
                    
                    <h5 class="mb-4">Personal Information</h5>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Full Name *</label>
                            <input type="text" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name') }}" 
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email Address *</label>
                            <input type="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email') }}" 
                                   required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="phone" class="form-label">Phone Number *</label>
                            <input type="text" 
                                   class="form-control @error('phone') is-invalid @enderror" 
                                   id="phone" 
                                   name="phone" 
                                   value="{{ old('phone') }}" 
                                   required>
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="branch_id" class="form-label">Branch *</label>
                            <select class="form-select @error('branch_id') is-invalid @enderror" 
                                    id="branch_id" 
                                    name="branch_id" 
                                    required>
                                <option value="">Select Branch</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}" {{ old('branch_id') == $branch->id ? 'selected' : '' }}>
                                        {{ $branch->name }} ({{ $branch->city }})
                                    </option>
                                @endforeach
                            </select>
                            @error('branch_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="designation" class="form-label">Designation *</label>
                            <select class="form-select @error('designation') is-invalid @enderror" 
                                    id="designation" 
                                    name="designation" 
                                    required>
                                <option value="">Select Designation</option>
                                <option value="Courier Agent" {{ old('designation') == 'Courier Agent' ? 'selected' : '' }}>Courier Agent</option>
                                <option value="Branch Manager" {{ old('designation') == 'Branch Manager' ? 'selected' : '' }}>Branch Manager</option>
                                <option value="Delivery Executive" {{ old('designation') == 'Delivery Executive' ? 'selected' : '' }}>Delivery Executive</option>
                                <option value="Customer Service" {{ old('designation') == 'Customer Service' ? 'selected' : '' }}>Customer Service</option>
                            </select>
                            @error('designation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="joining_date" class="form-label">Joining Date *</label>
                            <input type="date" 
                                   class="form-control @error('joining_date') is-invalid @enderror" 
                                   id="joining_date" 
                                   name="joining_date" 
                                   value="{{ old('joining_date', date('Y-m-d')) }}" 
                                   required>
                            @error('joining_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="salary" class="form-label">Salary (Optional)</label>
                            <input type="number" 
                                   class="form-control @error('salary') is-invalid @enderror" 
                                   id="salary" 
                                   name="salary" 
                                   value="{{ old('salary') }}"
                                   step="0.01">
                            @error('salary')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <h5 class="mb-4 mt-5">Account Credentials</h5>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="password" class="form-label">Password *</label>
                            <input type="password" 
                                   class="form-control @error('password') is-invalid @enderror" 
                                   id="password" 
                                   name="password" 
                                   required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label">Confirm Password *</label>
                            <input type="password" 
                                   class="form-control" 
                                   id="password_confirmation" 
                                   name="password_confirmation" 
                                   required>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i> Create Agent
                        </button>
                        <a href="{{ route('admin.agents.index') }}" class="btn btn-secondary">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="stat-card">
                <h5 class="mb-3">Agent Guidelines</h5>
                <div class="alert alert-info">
                    <h6><i class="fas fa-info-circle me-2"></i> Important Notes:</h6>
                    <ul class="mb-0">
                        <li>Agent will receive email with credentials</li>
                        <li>Agent will have access only to assigned branch</li>
                        <li>Agent can create and update couriers</li>
                        <li>Agent cannot delete any records</li>
                        <li>Agent can view branch-specific reports</li>
                    </ul>
                </div>
                
                <div class="alert alert-warning">
                    <h6><i class="fas fa-exclamation-triangle me-2"></i> Branch Restrictions:</h6>
                    <p class="mb-0">
                        Agent will only see couriers from/to their assigned branch.
                        They cannot view couriers from other branches.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection