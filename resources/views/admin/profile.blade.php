@extends('layouts.admin')

@section('title', 'Admin Profile')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="mb-0">Admin Profile</h2>
            <p class="text-muted">Manage your account settings and preferences</p>
        </div>
    </div>
    
    <div class="row">
        <div class="col-lg-4">
            <div class="stat-card">
                <div class="text-center mb-4">
                    <div class="avatar-placeholder mb-3" style="width: 120px; height: 120px; margin: 0 auto;">
                        <i class="fas fa-user-circle fa-6x text-primary"></i>
                    </div>
                    <h4>{{ Auth::user()->name }}</h4>
                    <p class="text-muted">
                        <span class="badge bg-danger">Administrator</span>
                    </p>
                    <p class="mb-0">
                        <i class="fas fa-envelope me-1"></i> {{ Auth::user()->email }}
                    </p>
                </div>
                
                <div class="mb-3">
                    <h6>Account Information</h6>
                    <div class="list-group list-group-flush">
                        <div class="list-group-item px-0 d-flex justify-content-between">
                            <span>Member Since</span>
                            <span>{{ Auth::user()->created_at->format('d M Y') }}</span>
                        </div>
                        <div class="list-group-item px-0 d-flex justify-content-between">
                            <span>Last Login</span>
                            <span>{{ Auth::user()->updated_at->format('d M Y, h:i A') }}</span>
                        </div>
                        <div class="list-group-item px-0 d-flex justify-content-between">
                            <span>Account Status</span>
                            <span class="badge bg-success">Active</span>
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-info">
                    <h6><i class="fas fa-info-circle me-2"></i> Administrator Privileges:</h6>
                    <ul class="mb-0 small">
                        <li>Full system access</li>
                        <li>Manage all users and agents</li>
                        <li>View all couriers and reports</li>
                        <li>System configuration</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="col-lg-8">
            <div class="stat-card">
                <ul class="nav nav-tabs" id="profileTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="personal-tab" data-bs-toggle="tab" data-bs-target="#personal" type="button">
                            Personal Information
                        </button>
                    </li>
                   
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="security-tab" data-bs-toggle="tab" data-bs-target="#security" type="button">
                            Security Settings
                        </button>
                    </li>
                </ul>
                
                <div class="tab-content mt-4" id="profileTabContent">
                    <!-- Personal Information Tab -->
                    <div class="tab-pane fade show active" id="personal" role="tabpanel">
                        <form action="{{ route('admin.profile.update') }}" method="POST">
                            @csrf
                               @method('PUT')
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Full Name *</label>
                                    <input type="text" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           id="name" 
                                           name="name" 
                                           value="{{ old('name', Auth::user()->name) }}" 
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
                                           value="{{ old('email', Auth::user()->email) }}" 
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
                                           value="{{ old('phone', Auth::user()->phone) }}" 
                                           required>
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="city" class="form-label">City</label>
                                    <input type="text" 
                                           class="form-control @error('city') is-invalid @enderror" 
                                           id="city" 
                                           name="city" 
                                           value="{{ old('city', Auth::user()->city) }}">
                                    @error('city')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="address" class="form-label">Address</label>
                                <textarea class="form-control @error('address') is-invalid @enderror" 
                                          id="address" 
                                          name="address" 
                                          rows="3">{{ old('address', Auth::user()->address) }}</textarea>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i> Update Profile
                                </button>
                            </div>
                        </form>
                    </div>
                    
               
                    
                    <!-- Security Settings Tab -->
                    <div class="tab-pane fade" id="security" role="tabpanel">
                        <div class="mb-4">
                            <h6>Login Activity</h6>
                            <div class="list-group">
                                <div class="list-group-item">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">Current Session</h6>
                                        <small>Active Now</small>
                                    </div>
                                    <p class="mb-1">
                                        IP Address: {{ request()->ip() }}<br>
                                        Browser: {{ request()->header('User-Agent') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <h6>Two-Factor Authentication</h6>
                            <div class="alert alert-warning">
                                <h6><i class="fas fa-shield-alt me-2"></i> Enhance Your Security</h6>
                                <p class="mb-2">Two-factor authentication adds an extra layer of security to your account.</p>
                                <button class="btn btn-sm btn-outline-primary" disabled>
                                    <i class="fas fa-mobile-alt me-1"></i> Enable 2FA
                                </button>
                                <small class="d-block mt-2 text-muted">(Coming Soon)</small>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <h6>Session Management</h6>
                            <div class="alert alert-danger">
                                <h6><i class="fas fa-exclamation-triangle me-2"></i> Danger Zone</h6>
                                <p class="mb-2">Log out from all other sessions except this one.</p>
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-sign-out-alt me-1"></i> Logout Other Sessions
                                </button>
                            </div>
                        </div>
                        
                        <div class="alert alert-info">
                            <h6><i class="fas fa-lightbulb me-2"></i> Security Tips:</h6>
                            <ul class="mb-0 small">
                                <li>Use a strong, unique password</li>
                                <li>Never share your login credentials</li>
                                <li>Log out when using public computers</li>
                                <li>Regularly update your password</li>
                                <li>Enable two-factor authentication when available</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection