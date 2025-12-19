@extends('layouts.agent')

@section('title', 'Edit Courier')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-0">Edit Courier</h2>
                    <p class="text-muted mb-0">Tracking No: {{ $courier->tracking_no }}</p>
                </div>
                <a href="{{ route('agent.couriers.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Back to Couriers
                </a>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-lg-8">
            <div class="stat-card">
                <form action="{{ route('agent.couriers.update', $courier->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-lg-6">
                            <h5 class="mb-4">Sender Information</h5>
                            
                            <div class="mb-3">
                                <label for="sender_id" class="form-label">Sender *</label>
                                <select class="form-select @error('sender_id') is-invalid @enderror" 
                                        id="sender_id" 
                                        name="sender_id" 
                                        required>
                                    <option value="">Select Sender</option>
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}" {{ old('sender_id', $courier->sender_id) == $customer->id ? 'selected' : '' }}>
                                            {{ $customer->name }} ({{ $customer->phone }}) - {{ $customer->city }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('sender_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="card mb-3">
                                <div class="card-body">
                                    <h6>Sender Details</h6>
                                    <div>
                                        <p><strong>Name:</strong> {{ $courier->sender->name }}</p>
                                        <p><strong>Phone:</strong> {{ $courier->sender->phone }}</p>
                                        <p><strong>City:</strong> {{ $courier->sender->city }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-6">
                            <h5 class="mb-4">Receiver Information</h5>
                            
                            <div class="mb-3">
                                <label for="receiver_id" class="form-label">Receiver *</label>
                                <select class="form-select @error('receiver_id') is-invalid @enderror" 
                                        id="receiver_id" 
                                        name="receiver_id" 
                                        required>
                                    <option value="">Select Receiver</option>
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}" {{ old('receiver_id', $courier->receiver_id) == $customer->id ? 'selected' : '' }}>
                                            {{ $customer->name }} ({{ $customer->phone }}) - {{ $customer->city }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('receiver_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="card mb-3">
                                <div class="card-body">
                                    <h6>Receiver Details</h6>
                                    <div>
                                        <p><strong>Name:</strong> {{ $courier->receiver->name }}</p>
                                        <p><strong>Phone:</strong> {{ $courier->receiver->phone }}</p>
                                        <p><strong>City:</strong> {{ $courier->receiver->city }}</p>
                                    </div>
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
                                           value="{{ old('weight', $courier->weight) }}" 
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
                                        <option value="Document" {{ old('courier_type', $courier->courier_type) == 'Document' ? 'selected' : '' }}>Document</option>
                                        <option value="Parcel" {{ old('courier_type', $courier->courier_type) == 'Parcel' ? 'selected' : '' }}>Parcel</option>
                                        <option value="Heavy Cargo" {{ old('courier_type', $courier->courier_type) == 'Heavy Cargo' ? 'selected' : '' }}>Heavy Cargo</option>
                                        <option value="Fragile" {{ old('courier_type', $courier->courier_type) == 'Fragile' ? 'selected' : '' }}>Fragile</option>
                                        <option value="Express" {{ old('courier_type', $courier->courier_type) == 'Express' ? 'selected' : '' }}>Express</option>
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
                                          rows="3">{{ old('description', $courier->description) }}</textarea>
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
                                           value="{{ old('price', $courier->price) }}" 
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
                                        <option value="unpaid" {{ old('payment_status', $courier->payment_status) == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                                        <option value="paid" {{ old('payment_status', $courier->payment_status) == 'paid' ? 'selected' : '' }}>Paid</option>
                                        <option value="partial" {{ old('payment_status', $courier->payment_status) == 'partial' ? 'selected' : '' }}>Partial</option>
                                    </select>
                                    @error('payment_status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="alert alert-info">
                                <h6><i class="fas fa-info-circle me-2"></i> Note:</h6>
                                <p class="mb-0 small">
                                    As an agent, you can only update couriers from your assigned branch ({{ Auth::user()->agent->branch->city }}).
                                    From/To branches and agent assignment cannot be changed.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i> Update Courier
                        </button>
                        <a href="{{ route('agent.couriers.index') }}" class="btn btn-secondary">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="stat-card">
                <h5 class="mb-3">Courier Information</h5>
                
                <div class="mb-3">
                    <label class="form-label">Tracking Number</label>
                    <div class="form-control bg-light">{{ $courier->tracking_no }}</div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">From Branch</label>
                    <div class="form-control bg-light">{{ $courier->from_branch }}</div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">To Branch</label>
                    <div class="form-control bg-light">{{ $courier->to_branch }}</div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Current Status</label>
                    <div class="form-control bg-light">
                        <span class="status-badge status-{{ $courier->status }}">
                            {{ str_replace('_', ' ', $courier->status) }}
                        </span>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Booking Date</label>
                    <div class="form-control bg-light">{{ $courier->booking_date->format('d M Y') }}</div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Expected Delivery</label>
                    <div class="form-control bg-light">{{ $courier->expected_delivery_date->format('d M Y') }}</div>
                </div>
                
                @if($courier->current_location)
                <div class="mb-3">
                    <label class="form-label">Current Location</label>
                    <div class="form-control bg-light">{{ $courier->current_location }}</div>
                </div>
                @endif
                
                <hr class="my-4">
                
                <h6>Agent Restrictions:</h6>
                <ul class="small text-muted">
                    <li>Cannot change from/to branches</li>
                    <li>Cannot change assigned agent</li>
                    <li>Cannot change shipment status from this form</li>
                    <li>Use "Update Status" button for status changes</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection