@extends('layouts.admin')

@section('title', 'Create New Customer')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="mb-0">Create New Customer</h2>
                <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Back to Customers
                </a>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-12">
            <div class="stat-card">
                <form action="{{ route('admin.customers.store') }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <!-- Customer Code Section -->
                        <div class="col-md-12 mb-4">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                Customer code will be auto-generated upon saving.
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
                                       value="{{ old('name') }}" 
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
                                    <option value="sender" {{ old('type') == 'sender' ? 'selected' : '' }}>Sender</option>
                                    <option value="receiver" {{ old('type') == 'receiver' ? 'selected' : '' }}>Receiver</option>
                                    <option value="both" {{ old('type') == 'both' ? 'selected' : '' }}>Both (Sender & Receiver)</option>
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
                                           value="{{ old('phone') }}" 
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
                                           value="{{ old('alternate_phone') }}"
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
                                       value="{{ old('email') }}">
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
                                          required>{{ old('address') }}</textarea>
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
                                           value="{{ old('city') }}" 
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
                                           value="{{ old('state') }}">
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
                                           value="{{ old('country', 'India') }}">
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
                                           value="{{ old('postal_code') }}"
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
                                          rows="3">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    Add any additional information or special instructions about this customer.
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Form Actions -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-between">
                                <button type="reset" class="btn btn-secondary">
                                    <i class="fas fa-redo me-2"></i> Reset Form
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i> Create Customer
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- Help Information -->
            <div class="stat-card mt-4">
                <h5 class="mb-3">
                    <i class="fas fa-info-circle me-2 text-primary"></i>Information
                </h5>
                <div class="row">
                    <div class="col-md-6">
                        <h6>Customer Type Guide:</h6>
                        <ul class="list-unstyled">
                            <li><span class="badge bg-info me-2">Sender</span> Only sends couriers</li>
                            <li><span class="badge bg-success me-2">Receiver</span> Only receives couriers</li>
                            <li><span class="badge bg-primary me-2">Both</span> Both sends and receives couriers</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6>Important Notes:</h6>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i>Customer code is auto-generated</li>
                            <li><i class="fas fa-check text-success me-2"></i>Phone number must be unique</li>
                            <li><i class="fas fa-check text-success me-2"></i>Email is optional but must be unique</li>
                            <li><i class="fas fa-check text-success me-2"></i>All fields marked with * are required</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .stat-card {
        background: white;
        border-radius: 10px;
        padding: 25px;
        box-shadow: 0 0 20px rgba(0,0,0,0.08);
        margin-bottom: 20px;
    }
    
    .form-label {
        font-weight: 500;
        color: #495057;
        margin-bottom: 8px;
    }
    
    .form-control, .form-select {
        border-radius: 8px;
        padding: 10px 15px;
        border: 1px solid #dee2e6;
        transition: all 0.3s;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #86b7fe;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }
    
    .border-bottom {
        border-color: #dee2e6 !important;
    }
    
    .alert-info {
        background-color: #e7f1ff;
        border-color: #86b7fe;
        color: #055160;
        border-radius: 8px;
    }
    
    .btn {
        padding: 10px 25px;
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.3s;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .btn-secondary {
        background: #6c757d;
        border: none;
    }
    
    .btn-secondary:hover {
        background: #5c636a;
        transform: translateY(-2px);
    }
</style>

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
    
    // Auto-fill state based on city (optional feature)
    const cityStateMap = {
        'Mumbai': 'Maharashtra',
        'Delhi': 'Delhi',
        'Bangalore': 'Karnataka',
        'Chennai': 'Tamil Nadu',
        'Kolkata': 'West Bengal',
        'Hyderabad': 'Telangana',
        'Pune': 'Maharashtra',
        'Ahmedabad': 'Gujarat',
        'Jaipur': 'Rajasthan',
        'Lucknow': 'Uttar Pradesh'
    };
    
    document.getElementById('city').addEventListener('change', function(e) {
        const city = this.value.trim();
        if (cityStateMap[city]) {
            document.getElementById('state').value = cityStateMap[city];
        }
    });
    
    // Form reset confirmation
    document.querySelector('button[type="reset"]').addEventListener('click', function(e) {
        if (!confirm('Are you sure you want to reset the form? All entered data will be lost.')) {
            e.preventDefault();
        }
    });
</script>
@endsection