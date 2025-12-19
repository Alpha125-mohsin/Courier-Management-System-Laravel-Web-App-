@extends('layouts.admin')

@section('title', 'Edit Customer')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="mb-0">Edit Customer</h2>
                <div class="btn-group">
                    <a href="{{ route('admin.customers.show', $customer->id) }}" class="btn btn-info">
                        <i class="fas fa-eye me-2"></i> View Details
                    </a>
                    <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i> Back to Customers
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-12">
            <div class="stat-card">
                <form action="{{ route('admin.customers.update', $customer->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <!-- Customer Code Section -->
                        <div class="col-md-12 mb-4">
                            <div class="alert alert-info">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="fas fa-id-badge me-2"></i>
                                        <strong>Customer Code:</strong> {{ $customer->customer_code }}
                                    </div>
                                    <div>
                                        <strong>Total Shipments:</strong> {{ $customer->total_shipments }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Basic Information -->
                        <div class="col-md-6">
                            <h5 class="mb-4 border-bottom pb-2">
                                <i class="fas fa-user-circle me-2"></i>Basic Information
                            </h5>
                            
                            <div class="mb-3">
                                <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       id="name" 
                                       name="name" 
                                       value="{{ old('name', $customer->name) }}" 
                                       required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-3">
                                <label for="type" class="form-label">Customer Type <span class="text-danger">*</span></label>
                                <select class="form-select @error('type') is-invalid @enderror" 
                                        id="type" 
                                        name="type" 
                                        required>
                                    <option value="">Select Type</option>
                                    <option value="sender" {{ old('type', $customer->type) == 'sender' ? 'selected' : '' }}>Sender</option>
                                    <option value="receiver" {{ old('type', $customer->type) == 'receiver' ? 'selected' : '' }}>Receiver</option>
                                    <option value="both" {{ old('type', $customer->type) == 'both' ? 'selected' : '' }}>Both (Sender & Receiver)</option>
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="phone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('phone') is-invalid @enderror" 
                                           id="phone" 
                                           name="phone" 
                                           value="{{ old('phone', $customer->phone) }}" 
                                           required
                                           pattern="[0-9+\-\s()]{10,15}"
                                           title="Enter a valid phone number">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="alternate_phone" class="form-label">Alternate Phone</label>
                                    <input type="text" 
                                           class="form-control @error('alternate_phone') is-invalid @enderror" 
                                           id="alternate_phone" 
                                           name="alternate_phone" 
                                           value="{{ old('alternate_phone', $customer->alternate_phone) }}"
                                           pattern="[0-9+\-\s()]{10,15}">
                                    @error('alternate_phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       id="email" 
                                       name="email" 
                                       value="{{ old('email', $customer->email) }}">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- Address Information -->
                        <div class="col-md-6">
                            <h5 class="mb-4 border-bottom pb-2">
                                <i class="fas fa-map-marker-alt me-2"></i>Address Information
                            </h5>
                            
                            <div class="mb-3">
                                <label for="address" class="form-label">Full Address <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('address') is-invalid @enderror" 
                                          id="address" 
                                          name="address" 
                                          rows="3" 
                                          required>{{ old('address', $customer->address) }}</textarea>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="city" class="form-label">City <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('city') is-invalid @enderror" 
                                           id="city" 
                                           name="city" 
                                           value="{{ old('city', $customer->city) }}" 
                                           required>
                                    @error('city')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="state" class="form-label">State</label>
                                    <input type="text" 
                                           class="form-control @error('state') is-invalid @enderror" 
                                           id="state" 
                                           name="state" 
                                           value="{{ old('state', $customer->state) }}">
                                    @error('state')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="country" class="form-label">Country</label>
                                    <input type="text" 
                                           class="form-control @error('country') is-invalid @enderror" 
                                           id="country" 
                                           name="country" 
                                           value="{{ old('country', $customer->country ?: 'India') }}">
                                    @error('country')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="postal_code" class="form-label">Postal Code</label>
                                    <input type="text" 
                                           class="form-control @error('postal_code') is-invalid @enderror" 
                                           id="postal_code" 
                                           name="postal_code" 
                                           value="{{ old('postal_code', $customer->postal_code) }}"
                                           pattern="[0-9]{6}"
                                           title="Enter 6-digit postal code">
                                    @error('postal_code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Additional Notes -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <h5 class="mb-3 border-bottom pb-2">
                                <i class="fas fa-sticky-note me-2"></i>Additional Information
                            </h5>
                            
                            <div class="mb-3">
                                <label for="notes" class="form-label">Notes (Optional)</label>
                                <textarea class="form-control @error('notes') is-invalid @enderror" 
                                          id="notes" 
                                          name="notes" 
                                          rows="3">{{ old('notes', $customer->notes) }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <!-- Form Actions -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-between">
                                <button type="reset" class="btn btn-secondary">
                                    <i class="fas fa-redo me-2"></i> Reset Changes
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i> Update Customer
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- Danger Zone -->
            <div class="stat-card mt-4 border-danger">
                <h5 class="mb-3 text-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>Danger Zone
                </h5>
                <div class="alert alert-danger">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1">Delete Customer</h6>
                            <p class="mb-0">Once you delete a customer, there is no going back. Please be certain.</p>
                        </div>
                        <button type="button" 
                                class="btn btn-danger" 
                                onclick="confirmDelete()">
                            <i class="fas fa-trash me-2"></i> Delete Customer
                        </button>
                    </div>
                </div>
                <form id="delete-form" 
                      action="{{ route('admin.customers.destroy', $customer->id) }}" 
                      method="POST" 
                      class="d-none">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Phone number formatting
    document.getElementById('phone').addEventListener('input', function(e) {
        this.value = this.value.replace(/[^0-9+\-\s()]/g, '');
    });
    
    document.getElementById('alternate_phone').addEventListener('input', function(e) {
        this.value = this.value.replace(/[^0-9+\-\s()]/g, '');
    });
    
    // Postal code validation
    document.getElementById('postal_code').addEventListener('input', function(e) {
        this.value = this.value.replace(/\D/g, '');
        if (this.value.length > 6) {
            this.value = this.value.slice(0, 6);
        }
    });
    
    // Form validation
    document.querySelector('form').addEventListener('submit', function(e) {
        const phone = document.getElementById('phone').value.trim();
        const email = document.getElementById('email').value.trim();
        const postalCode = document.getElementById('postal_code').value.trim();
        
        // Phone validation
        if (phone.length < 10) {
            e.preventDefault();
            alert('Please enter a valid phone number (minimum 10 digits)');
            document.getElementById('phone').focus();
            return false;
        }
        
        // Email validation if provided
        if (email && !isValidEmail(email)) {
            e.preventDefault();
            alert('Please enter a valid email address');
            document.getElementById('email').focus();
            return false;
        }
        
        // Postal code validation if provided
        if (postalCode && postalCode.length !== 6) {
            e.preventDefault();
            alert('Postal code must be 6 digits');
            document.getElementById('postal_code').focus();
            return false;
        }
        
        return true;
    });
    
    function isValidEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }
    
    // Delete confirmation
    function confirmDelete() {
        if (confirm('Are you sure you want to delete this customer? This action cannot be undone!')) {
            document.getElementById('delete-form').submit();
        }
    }
    
    // Form reset confirmation
    document.querySelector('button[type="reset"]').addEventListener('click', function(e) {
        if (!confirm('Are you sure you want to reset the form? All changes will be lost.')) {
            e.preventDefault();
        }
    });
</script>
@endsection