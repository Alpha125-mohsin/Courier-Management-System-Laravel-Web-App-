@extends('layouts.admin')

@section('title', 'Edit Agent')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-0">Edit Agent: {{ $agent->user->name }}</h2>
                    <p class="text-muted mb-0">Agent Code: {{ $agent->agent_code }}</p>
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
                <form action="{{ route('admin.agents.update', $agent->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <h5 class="mb-4">Personal Information</h5>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Full Name *</label>
                            <input type="text" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name', $agent->user->name) }}" 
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
                                   value="{{ old('email', $agent->user->email) }}" 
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
                                   value="{{ old('phone', $agent->user->phone) }}" 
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
                                    <option value="{{ $branch->id }}" {{ old('branch_id', $agent->branch_id) == $branch->id ? 'selected' : '' }}>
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
                            <input type="text" 
                                   class="form-control @error('designation') is-invalid @enderror" 
                                   id="designation" 
                                   name="designation" 
                                   value="{{ old('designation', $agent->designation) }}" 
                                   required>
                            @error('designation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="salary" class="form-label">Salary</label>
                            <input type="number" 
                                   class="form-control @error('salary') is-invalid @enderror" 
                                   id="salary" 
                                   name="salary" 
                                   value="{{ old('salary', $agent->salary) }}"
                                   step="0.01">
                            @error('salary')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="joining_date" class="form-label">Joining Date *</label>
                            <input type="date" 
                                   class="form-control @error('joining_date') is-invalid @enderror" 
                                   id="joining_date" 
                                   name="joining_date" 
                                   value="{{ old('joining_date', $agent->joining_date->format('Y-m-d')) }}" 
                                   required>
                            @error('joining_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="status" class="form-label">Status *</label>
                            <select class="form-select @error('status') is-invalid @enderror" 
                                    id="status" 
                                    name="status" 
                                    required>
                                <option value="active" {{ old('status', $agent->status) == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $agent->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i> Update Agent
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
                <h5 class="mb-3">Agent Statistics</h5>
                
                <div class="mb-3">
                    <h6>Total Couriers Handled</h6>
                    <div class="display-6 text-primary">
                        {{ $agent->couriers->count() }}
                    </div>
                </div>
                
                <div class="mb-3">
                    <h6>Current Month</h6>
                    <div class="row">
                        <div class="col-6">
                            <div class="small text-muted">Booked</div>
                            <div class="fw-bold">{{ $agent->couriers()->whereMonth('created_at', now()->month)->count() }}</div>
                        </div>
                        <div class="col-6">
                            <div class="small text-muted">Delivered</div>
                            <div class="fw-bold">{{ $agent->couriers()->where('status', 'delivered')->whereMonth('created_at', now()->month)->count() }}</div>
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-info">
                    <h6><i class="fas fa-history me-2"></i> Account Information:</h6>
                    <ul class="mb-0">
                        <li>Created: {{ $agent->created_at->format('d M Y') }}</li>
                        <li>Last Updated: {{ $agent->updated_at->format('d M Y') }}</li>
                        <li>Agent Code: {{ $agent->agent_code }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection