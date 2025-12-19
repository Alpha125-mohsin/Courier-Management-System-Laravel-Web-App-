@extends('layouts.agent')

@section('title', 'My Profile - Agent')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h1 class="h3 mb-0">My Profile</h1>
                    <p class="text-muted mb-0">Manage your personal information and account settings</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('agent.dashboard') }}" class="btn btn-light border">
                        <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Left Column: Profile Info -->
        <div class="col-lg-4 mb-4">
            <!-- Profile Card -->
            <div class="card border">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-user-circle me-2"></i>
                        Profile Information
                    </h5>
                </div>
                <div class="card-body text-center">
                    <div class="mb-4">
                        <div class="position-relative d-inline-block">
                            <div class="avatar-lg bg-primary-subtle rounded-circle d-flex align-items-center justify-content-center"
                                 style="width: 120px; height: 120px;">
                                <i class="fas fa-user-tie fa-4x text-primary"></i>
                            </div>
                            @if(Auth::user()->photo)
                            <div class="avatar-lg rounded-circle overflow-hidden"
                                 style="width: 120px; height: 120px;">
                                <img src="{{ asset('storage/' . Auth::user()->photo) }}" 
                                     alt="{{ Auth::user()->name }}" 
                                     class="img-fluid w-100 h-100">
                            </div>
                            @endif
                        </div>
                        <h4 class="mt-3 mb-1">{{ Auth::user()->name }}</h4>
                        <p class="text-muted mb-2">{{ Auth::user()->email }}</p>
                        <span class="badge bg-primary">{{ $agent->agent_code ?? 'N/A' }}</span>
                    </div>
                    
                    <div class="list-group list-group-flush text-start">
                        <div class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Agent Code</span>
                            <strong>{{ $agent->agent_code ?? 'N/A' }}</strong>
                        </div>
                        <div class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Branch</span>
                            <strong>{{ $agent->branch->city ?? 'N/A' }}</strong>
                        </div>
                        <div class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Phone</span>
                            <strong>{{ Auth::user()->phone ?? 'Not set' }}</strong>
                        </div>
                        <div class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Member Since</span>
                            <strong>{{ optional($agent->created_at)->format('d M, Y') ?? 'N/A' }}</strong>
                        </div>
                        <div class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Status</span>
                            <span class="badge bg-success">Active</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="card border mt-3">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-bar me-2"></i>
                        Quick Stats
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6 mb-3">
                            <div class="bg-primary-subtle p-3 rounded">
                                <i class="fas fa-box text-primary fa-lg mb-2"></i>
                                <h5 class="mb-1">{{ $stats['total_couriers'] ?? 0 }}</h5>
                                <small class="text-muted">Total Couriers</small>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="bg-success-subtle p-3 rounded">
                                <i class="fas fa-check-circle text-success fa-lg mb-2"></i>
                                <h5 class="mb-1">{{ $stats['delivered_couriers'] ?? 0 }}</h5>
                                <small class="text-muted">Delivered</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-info-subtle p-3 rounded">
                                <i class="fas fa-clock text-info fa-lg mb-2"></i>
                                <h5 class="mb-1">{{ $stats['pending_couriers'] ?? 0 }}</h5>
                                <small class="text-muted">Pending</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-warning-subtle p-3 rounded">
                                <i class="fas fa-rupee-sign text-warning fa-lg mb-2"></i>
                                <h5 class="mb-1">pkr{{ number_format($stats['total_revenue'] ?? 0) }}</h5>
                                <small class="text-muted">Revenue</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Edit Profile -->
        <div class="col-lg-8 mb-4">
            <!-- Edit Profile Form -->
            <div class="card border">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-edit me-2"></i>
                        Edit Profile Information
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('agent.profile.update') }}" method="POST" id="profileForm">
                        @csrf
                        @method('PUT')
                        
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i>
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                Please fix the following errors:
                                <ul class="mb-0 mt-2">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Full Name *</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-user"></i>
                                    </span>
                                    <input type="text" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           name="name" 
                                           value="{{ old('name', Auth::user()->name) }}"
                                           required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Email Address *</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-envelope"></i>
                                    </span>
                                    <input type="email" 
                                           class="form-control @error('email') is-invalid @enderror" 
                                           name="email" 
                                           value="{{ old('email', Auth::user()->email) }}"
                                           required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Phone Number *</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-phone"></i>
                                    </span>
                                    <input type="text" 
                                           class="form-control @error('phone') is-invalid @enderror" 
                                           name="phone" 
                                           value="{{ old('phone', Auth::user()->phone) }}"
                                           required>
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Agent Code</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-id-card"></i>
                                    </span>
                                    <input type="text" 
                                           class="form-control" 
                                           value="{{ $agent->agent_code ?? 'N/A' }}"
                                           disabled>
                                </div>
                                <small class="text-muted">Agent code cannot be changed</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Branch</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-building"></i>
                                    </span>
                                    <input type="text" 
                                           class="form-control" 
                                           value="{{ $agent->branch->city ?? 'N/A' }}"
                                           disabled>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Account Status</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-check-circle"></i>
                                    </span>
                                    <input type="text" 
                                           class="form-control" 
                                           value="Active"
                                           disabled>
                                </div>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-semibold">Address</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-map-marker-alt"></i>
                                    </span>
                                    <textarea class="form-control @error('address') is-invalid @enderror" 
                                              name="address" 
                                              rows="3">{{ old('address', Auth::user()->address) }}</textarea>
                                    @error('address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Additional Information -->
                            <div class="col-md-12 mb-3">
                                <div class="card border-0 bg-light">
                                    <div class="card-body">
                                        <h6 class="card-title">
                                            <i class="fas fa-info-circle me-2"></i>
                                            Additional Information
                                        </h6>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <small class="text-muted d-block">Last Login</small>
                                                <strong>{{ Auth::user()->last_login_at ? Auth::user()->last_login_at->format('d M, Y h:i A') : 'Never' }}</strong>
                                            </div>
                                            <div class="col-md-6">
                                                <small class="text-muted d-block">IP Address</small>
                                                <strong>{{ request()->ip() }}</strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="d-flex justify-content-between">
                                    <button type="button" class="btn btn-light" onclick="resetForm()">
                                        <i class="fas fa-redo me-2"></i> Reset
                                    </button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i> Update Profile
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Change Password Section -->
            <div class="card border mt-3">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-key me-2"></i>
                        Change Password
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('agent.password.update') }}" method="POST" id="passwordForm">
                        @csrf
                        @method('PUT')
                        
                        @if(session('password_success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i>
                                {{ session('password_success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Current Password</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-lock"></i>
                                    </span>
                                    <input type="password" 
                                           class="form-control @error('current_password') is-invalid @enderror" 
                                           name="current_password"
                                           id="current_password">
                                    <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('current_password')">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    @error('current_password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">New Password</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-lock"></i>
                                    </span>
                                    <input type="password" 
                                           class="form-control @error('new_password') is-invalid @enderror" 
                                           name="new_password"
                                           id="new_password">
                                    <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('new_password')">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    @error('new_password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Confirm Password</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-lock"></i>
                                    </span>
                                    <input type="password" 
                                           class="form-control @error('new_password_confirmation') is-invalid @enderror" 
                                           name="new_password_confirmation"
                                           id="confirm_password">
                                    <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('confirm_password')">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn btn-warning">
                                        <i class="fas fa-key me-2"></i> Change Password
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Account Information -->
            <div class="card border mt-3">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-cog me-2"></i>
                        Account Settings
                    </h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <div>
                                <h6 class="mb-1">Two-Factor Authentication</h6>
                                <p class="text-muted small mb-0">Add an extra layer of security to your account</p>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="twoFactorSwitch">
                                <label class="form-check-label" for="twoFactorSwitch"></label>
                            </div>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <div>
                                <h6 class="mb-1">Email Notifications</h6>
                                <p class="text-muted small mb-0">Receive email updates about your couriers</p>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="emailNotifications" checked>
                                <label class="form-check-label" for="emailNotifications"></label>
                            </div>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <div>
                                <h6 class="mb-1">SMS Notifications</h6>
                                <p class="text-muted small mb-0">Receive SMS updates about delivery status</p>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="smsNotifications" checked>
                                <label class="form-check-label" for="smsNotifications"></label>
                            </div>
                        </div>
                        <div class="list-group-item px-0">
                            <button type="button" class="btn btn-outline-danger w-100" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
                                <i class="fas fa-trash-alt me-2"></i> Delete Account
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Account Modal -->
<div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-labelledby="deleteAccountModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteAccountModalLabel">
                    <i class="fas fa-exclamation-triangle text-danger me-2"></i>
                    Delete Account
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <strong>Warning:</strong> This action cannot be undone. All your data will be permanently deleted.
                </div>
                <p>Are you sure you want to delete your account? This will:</p>
                <ul>
                    <li>Permanently delete your profile</li>
                    <li>Remove all your courier records</li>
                    <li>Cancel any pending deliveries</li>
                    <li>Delete all your personal information</li>
                </ul>
                <div class="mb-3">
                    <label class="form-label">Please type <strong>DELETE</strong> to confirm:</label>
                    <input type="text" class="form-control" id="deleteConfirmation" placeholder="Type DELETE">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn" disabled>
                    <i class="fas fa-trash-alt me-2"></i> Delete Account
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    
    .card-header {
        border-bottom: 1px solid rgba(0,0,0,0.1);
    }
    
    .list-group-item {
        border: none;
        padding: 1rem 0;
    }
    
    .avatar-lg {
        width: 120px;
        height: 120px;
    }
    
    .form-switch .form-check-input {
        width: 3em;
        height: 1.5em;
    }
    
    .input-group-text {
        background-color: #f8f9fa;
        border: 1px solid #ced4da;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle password visibility
        window.togglePassword = function(inputId) {
            const input = document.getElementById(inputId);
            const button = input.parentNode.querySelector('button');
            const icon = button.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        };
        
        // Reset form
        window.resetForm = function() {
            if (confirm('Are you sure you want to reset the form? All changes will be lost.')) {
                document.getElementById('profileForm').reset();
                
                // Restore original values
                const originalValues = {
                    name: '{{ Auth::user()->name }}',
                    email: '{{ Auth::user()->email }}',
                    phone: '{{ Auth::user()->phone }}',
                    address: '{{ Auth::user()->address }}'
                };
                
                for (const [name, value] of Object.entries(originalValues)) {
                    const input = document.querySelector(`[name="${name}"]`);
                    if (input) {
                        if (input.tagName === 'TEXTAREA') {
                            input.value = value;
                        } else {
                            input.value = value;
                        }
                    }
                }
            }
        };
        
        // Delete account confirmation
        const deleteConfirmation = document.getElementById('deleteConfirmation');
        const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
        
        if (deleteConfirmation && confirmDeleteBtn) {
            deleteConfirmation.addEventListener('input', function() {
                confirmDeleteBtn.disabled = this.value.toUpperCase() !== 'DELETE';
            });
            
            confirmDeleteBtn.addEventListener('click', function() {
                if (!this.disabled) {
                    if (confirm('Are you absolutely sure you want to delete your account? This cannot be undone!')) {
                        // In a real application, you would submit a delete request here
                        // For now, we'll just show an alert
                        alert('Account deletion request submitted. This would normally delete your account.');
                        const modal = bootstrap.Modal.getInstance(document.getElementById('deleteAccountModal'));
                        modal.hide();
                    }
                }
            });
        }
        
        // Form validation
        const profileForm = document.getElementById('profileForm');
        if (profileForm) {
            profileForm.addEventListener('submit', function(e) {
                const email = this.querySelector('[name="email"]').value;
                const phone = this.querySelector('[name="phone"]').value;
                
                // Basic email validation
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(email)) {
                    e.preventDefault();
                    alert('Please enter a valid email address.');
                    return false;
                }
                
                // Basic phone validation (10-15 digits)
                const phoneRegex = /^[0-9]{10,15}$/;
                if (phone && !phoneRegex.test(phone.replace(/\D/g, ''))) {
                    e.preventDefault();
                    alert('Please enter a valid phone number (10-15 digits).');
                    return false;
                }
                
                return true;
            });
        }
        
        // Password form validation
        const passwordForm = document.getElementById('passwordForm');
        if (passwordForm) {
            passwordForm.addEventListener('submit', function(e) {
                const newPassword = this.querySelector('[name="new_password"]').value;
                const confirmPassword = this.querySelector('[name="new_password_confirmation"]').value;
                
                if (newPassword !== confirmPassword) {
                    e.preventDefault();
                    alert('New password and confirmation password do not match.');
                    return false;
                }
                
                if (newPassword.length < 8) {
                    e.preventDefault();
                    alert('Password must be at least 8 characters long.');
                    return false;
                }
                
                return true;
            });
        }
        
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
            alerts.forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    });
</script>
@endsection