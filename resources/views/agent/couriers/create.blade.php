@extends('layouts.agent')

@section('title', 'Create New Courier')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-0">Create New Courier</h2>
                    <p class="text-muted mb-0">Book a new courier from {{ Auth::user()->agent->branch->city }} branch</p>
                </div>
                <a href="{{ route('agent.couriers.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Back to Couriers
                </a>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-lg-12">
            <div class="stat-card">
                <form action="{{ route('agent.couriers.store') }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <div class="col-lg-6">
                            <h5 class="mb-4">Sender Information</h5>
                            
                            <div class="mb-3">
                                <label for="sender_id" class="form-label">Select Sender *</label>
                                <select class="form-select select2 @error('sender_id') is-invalid @enderror" 
                                        id="sender_id" 
                                        name="sender_id" 
                                        required>
                                    <option value="">Select Sender</option>
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}" {{ old('sender_id') == $customer->id ? 'selected' : '' }}>
                                            {{ $customer->name }} ({{ $customer->phone }}) - {{ $customer->city }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('sender_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div id="senderDetails" class="card mb-3" style="display: none;">
                                <div class="card-body">
                                    <h6>Sender Details</h6>
                                    <div id="senderInfo"></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-6">
                            <h5 class="mb-4">Receiver Information</h5>
                            
                            <div class="mb-3">
                                <label for="receiver_id" class="form-label">Select Receiver *</label>
                                <select class="form-select select2 @error('receiver_id') is-invalid @enderror" 
                                        id="receiver_id" 
                                        name="receiver_id" 
                                        required>
                                    <option value="">Select Receiver</option>
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}" {{ old('receiver_id') == $customer->id ? 'selected' : '' }}>
                                            {{ $customer->name }} ({{ $customer->phone }}) - {{ $customer->city }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('receiver_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div id="receiverDetails" class="card mb-3" style="display: none;">
                                <div class="card-body">
                                    <h6>Receiver Details</h6>
                                    <div id="receiverInfo"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    
                    <div class="row">
                        <div class="col-lg-6">
                            <h5 class="mb-4">Shipment Details</h5>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="weight" class="form-label">Weight (kg) *</label>
                                    <input type="number" 
                                           class="form-control @error('weight') is-invalid @enderror" 
                                           id="weight" 
                                           name="weight" 
                                           value="{{ old('weight') }}" 
                                           step="0.01" 
                                           min="0.1" 
                                           required>
                                    @error('weight')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="courier_type" class="form-label">Courier Type *</label>
                                    <select class="form-select @error('courier_type') is-invalid @enderror" 
                                            id="courier_type" 
                                            name="courier_type" 
                                            required>
                                        <option value="">Select Type</option>
                                        <option value="Document" {{ old('courier_type') == 'Document' ? 'selected' : '' }}>Document</option>
                                        <option value="Parcel" {{ old('courier_type') == 'Parcel' ? 'selected' : '' }}>Parcel</option>
                                        <option value="Heavy Cargo" {{ old('courier_type') == 'Heavy Cargo' ? 'selected' : '' }}>Heavy Cargo</option>
                                        <option value="Fragile" {{ old('courier_type') == 'Fragile' ? 'selected' : '' }}>Fragile</option>
                                        <option value="Express" {{ old('courier_type') == 'Express' ? 'selected' : '' }}>Express</option>
                                    </select>
                                    @error('courier_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          id="description" 
                                          name="description" 
                                          rows="3">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-lg-6">
                            <h5 class="mb-4">Payment Details</h5>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="price" class="form-label">Price (PKR) *</label>
                                    <input type="number" 
                                           class="form-control @error('price') is-invalid @enderror" 
                                           id="price" 
                                           name="price" 
                                           value="{{ old('price') }}" 
                                           step="0.01" 
                                           min="0" 
                                           required>
                                    @error('price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="payment_status" class="form-label">Payment Status *</label>
                                    <select class="form-select @error('payment_status') is-invalid @enderror" 
                                            id="payment_status" 
                                            name="payment_status" 
                                            required>
                                        <option value="unpaid" {{ old('payment_status') == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                                        <option value="paid" {{ old('payment_status') == 'paid' ? 'selected' : '' }}>Paid</option>
                                        <option value="partial" {{ old('payment_status') == 'partial' ? 'selected' : '' }}>Partial</option>
                                    </select>
                                    @error('payment_status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="alert alert-info">
                                <h6><i class="fas fa-info-circle me-2"></i> Automatic Fields:</h6>
                                <ul class="mb-0 small">
                                    <li><strong>From Branch:</strong> Sender's city</li>
                                    <li><strong>To Branch:</strong> Receiver's city</li>
                                    <li><strong>Agent:</strong> You ({{ Auth::user()->name }})</li>
                                    <li><strong>Booking Date:</strong> Today's date</li>
                                    <li><strong>Expected Delivery:</strong> 3 days from now</li>
                                </ul>
                            </div>
                            
                            <div class="alert alert-warning">
                                <h6><i class="fas fa-exclamation-triangle me-2"></i> Agent Restrictions:</h6>
                                <p class="mb-0 small">
                                    You can only create couriers where sender or receiver is from {{ Auth::user()->agent->branch->city }} branch.
                                    The system will automatically set the branches based on customer cities.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-save me-2"></i> Create Courier
                        </button>
                        <button type="reset" class="btn btn-secondary">
                            Reset Form
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('.select2').select2();
        
        $('#sender_id').change(function() {
            if (this.value) {
                loadCustomerDetails(this.value, 'sender');
            }
        });
        
        $('#receiver_id').change(function() {
            if (this.value) {
                loadCustomerDetails(this.value, 'receiver');
            }
        });
    });
    
    function loadCustomerDetails(customerId, type) {
        fetch(`/agent/customers/${customerId}/details`)
            .then(response => response.json())
            .then(data => {
                const detailsDiv = document.getElementById(`${type}Info`);
                const container = document.getElementById(`${type}Details`);
                
                detailsDiv.innerHTML = `
                    <p><strong>Name:</strong> ${data.name}</p>
                    <p><strong>Phone:</strong> ${data.phone}</p>
                    <p><strong>City:</strong> ${data.city}</p>
                    <p><strong>Address:</strong> ${data.address}</p>
                `;
                container.style.display = 'block';
            });
    }
</script>
@endsection