@extends('layouts.user')

@section('title', 'My Profile - User')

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
                    <a href="{{ route('user.dashboard') }}" class="btn btn-light border">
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
                        <div class="avatar-lg bg-primary-subtle rounded-circle d-flex align-items-center justify-content-center mx-auto"
                             style="width: 120px; height: 120px;">
                            <i class="fas fa-user fa-4x text-primary"></i>
                        </div>
                        <h4 class="mt-3 mb-1">{{ $user->name }}</h4>
                        <p class="text-muted mb-2">{{ $user->email }}</p>
                        <span class="badge bg-primary">Customer</span>
                    </div>
                    
                    <div class="list-group list-group-flush text-start">
                        <div class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Phone</span>
                            <strong>{{ $user->phone ?? 'Not set' }}</strong>
                        </div>
                        @if($customer && $customer->customer_id)
                        <div class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Customer ID</span>
                            <strong>#{{ $customer->customer_id ?? 'N/A' }}</strong>
                        </div>
                        @endif
                        <div class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">City</span>
                            <strong>{{ $user->city ?? 'Not set' }}</strong>
                        </div>
                        <div class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Member Since</span>
                            <strong>{{ $user->created_at->format('d M, Y') }}</strong>
                        </div>
                        <div class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Status</span>
                            <span class="badge bg-success">Active</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Shipping Stats -->
            @php
                // Compute stats similar to dashboard but for display here
                $stats = [
                    'total_sent' => $customer ? $customer->sentCouriers()->count() : 0,
                    'total_received' => $customer ? $customer->receivedCouriers()->count() : 0,
                    'pending' => $customer ? $customer->sentCouriers()
                        ->whereIn('status', ['booked', 'in_transit', 'out_for_delivery'])
                        ->count() : 0,
                    'delivered' => $customer ? $customer->sentCouriers()
                        ->where('status', 'delivered')
                        ->count() : 0,
                ];
            @endphp
            
            <div class="card border mt-3">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-bar me-2"></i>
                        Shipping Overview
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6 mb-3">
                            <div class="bg-primary-subtle p-3 rounded">
                                <i class="fas fa-paper-plane text-primary fa-lg mb-2"></i>
                                <h5 class="mb-1">{{ $stats['total_sent'] }}</h5>
                                <small class="text-muted">Sent</small>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="bg-success-subtle p-3 rounded">
                                <i class="fas fa-box-open text-success fa-lg mb-2"></i>
                                <h5 class="mb-1">{{ $stats['total_received'] }}</h5>
                                <small class="text-muted">Received</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-warning-subtle p-3 rounded">
                                <i class="fas fa-clock text-warning fa-lg mb-2"></i>
                                <h5 class="mb-1">{{ $stats['pending'] }}</h5>
                                <small class="text-muted">Pending</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-info-subtle p-3 rounded">
                                <i class="fas fa-check-circle text-info fa-lg mb-2"></i>
                                <h5 class="mb-1">{{ $stats['delivered'] }}</h5>
                                <small class="text-muted">Delivered</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Customer Info -->
            @if($customer)
            <div class="card border mt-3">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        Customer Details
                    </h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-muted">Full Name</span>
                            <span class="fw-semibold">{{ $customer->name ?? $user->name }}</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-muted">Email</span>
                            <span class="fw-semibold">{{ $customer->email ?? $user->email }}</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-muted">Phone</span>
                            <span class="fw-semibold">{{ $customer->phone ?? $user->phone }}</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-muted">Address</span>
                            <span class="fw-semibold text-end">{{ $customer->address ?? $user->address ?? 'Not set' }}</span>
                        </div>
                    </div>
                </div>
            </div>
            @endif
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
                    <form action="{{ route('user.profile.update') }}" method="POST" id="profileForm">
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
                                           value="{{ old('name', $user->name) }}"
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
                                           value="{{ old('email', $user->email) }}"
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
                                           value="{{ old('phone', $user->phone) }}"
                                           required>
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">City</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-city"></i>
                                    </span>
                                    <input type="text" 
                                           class="form-control @error('city') is-invalid @enderror" 
                                           name="city" 
                                           value="{{ old('city', $user->city) }}">
                                    @error('city')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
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
                                              rows="3">{{ old('address', $user->address) }}</textarea>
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
                                                <small class="text-muted d-block">Account Created</small>
                                                <strong>{{ $user->created_at->format('d M, Y h:i A') }}</strong>
                                            </div>
                                            <div class="col-md-6">
                                                <small class="text-muted d-block">Last Updated</small>
                                                <strong>{{ $user->updated_at->format('d M, Y h:i A') }}</strong>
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
                    <form action="{{ route('user.password.change') }}" method="POST" id="passwordForm">
                        @csrf
                        
                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                {{ session('error') }}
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
                                           class="form-control @error('password') is-invalid @enderror" 
                                           name="password"
                                           id="new_password">
                                    <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('new_password')">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    @error('password')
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
                                           class="form-control @error('password_confirmation') is-invalid @enderror" 
                                           name="password_confirmation"
                                           id="confirm_password">
                                    <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('confirm_password')">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    @error('password_confirmation')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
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
                                <h6 class="mb-1">Email Notifications</h6>
                                <p class="text-muted small mb-0">Receive email updates about your shipments</p>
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
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <div>
                                <h6 class="mb-1">Auto-track Couriers</h6>
                                <p class="text-muted small mb-0">Automatically track all your shipments</p>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="autoTrack" checked>
                                <label class="form-check-label" for="autoTrack"></label>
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
                    <li>Remove all your shipping history</li>
                    <li>Delete all your personal information</li>
                    <li>Cancel any pending shipments</li>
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
                    name: '{{ $user->name }}',
                    email: '{{ $user->email }}',
                    phone: '{{ $user->phone }}',
                    city: '{{ $user->city }}',
                    address: '{{ $user->address }}'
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
                const newPassword = this.querySelector('[name="password"]').value;
                const confirmPassword = this.querySelector('[name="password_confirmation"]').value;
                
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