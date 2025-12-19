@extends('layouts.admin')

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
                <a href="{{ route('admin.couriers.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Back to Couriers
                </a>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-lg-8">
            <div class="stat-card">
                <form action="{{ route('admin.couriers.update', $courier->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-lg-6">
                            <h5 class="mb-4">Sender Information</h5>
                            
                            <div class="mb-3">
                                <label for="sender_id" class="form-label">Sender *</label>
                                <select class="form-select select2 @error('sender_id') is-invalid @enderror" 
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
                                        <p><strong>Address:</strong> {{ $courier->sender->address }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-6">
                            <h5 class="mb-4">Receiver Information</h5>
                            
                            <div class="mb-3">
                                <label for="receiver_id" class="form-label">Receiver *</label>
                                <select class="form-select select2 @error('receiver_id') is-invalid @enderror" 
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
                                        <p><strong>Address:</strong> {{ $courier->receiver->address }}</p>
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
                                    <label for="from_branch" class="form-label">From Branch *</label>
                                    <input type="text" 
                                           class="form-control @error('from_branch') is-invalid @enderror" 
                                           id="from_branch" 
                                           name="from_branch" 
                                           value="{{ old('from_branch', $courier->from_branch) }}" 
                                           required>
                                    @error('from_branch')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="to_branch" class="form-label">To Branch *</label>
                                    <input type="text" 
                                           class="form-control @error('to_branch') is-invalid @enderror" 
                                           id="to_branch" 
                                           name="to_branch" 
                                           value="{{ old('to_branch', $courier->to_branch) }}" 
                                           required>
                                    @error('to_branch')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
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
                            <h5 class="mb-4">Payment & Status</h5>
                            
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
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="agent_id" class="form-label">Assigned Agent *</label>
                                    <select class="form-select @error('agent_id') is-invalid @enderror" 
                                            id="agent_id" 
                                            name="agent_id" 
                                            required>
                                        <option value="">Select Agent</option>
                                        @foreach($agents as $agent)
                                            <option value="{{ $agent->id }}" {{ old('agent_id', $courier->agent_id) == $agent->id ? 'selected' : '' }}>
                                                {{ $agent->user->name }} ({{ $agent->branch->city }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('agent_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="status" class="form-label">Status *</label>
                                    <select class="form-select @error('status') is-invalid @enderror" 
                                            id="status" 
                                            name="status" 
                                            required>
                                        <option value="booked" {{ old('status', $courier->status) == 'booked' ? 'selected' : '' }}>Booked</option>
                                        <option value="in_transit" {{ old('status', $courier->status) == 'in_transit' ? 'selected' : '' }}>In Transit</option>
                                        <option value="out_for_delivery" {{ old('status', $courier->status) == 'out_for_delivery' ? 'selected' : '' }}>Out for Delivery</option>
                                        <option value="delivered" {{ old('status', $courier->status) == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                        <option value="cancelled" {{ old('status', $courier->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="booking_date" class="form-label">Booking Date *</label>
                                    <input type="date" 
                                           class="form-control @error('booking_date') is-invalid @enderror" 
                                           id="booking_date" 
                                           name="booking_date" 
                                           value="{{ old('booking_date', $courier->booking_date->format('Y-m-d')) }}" 
                                           required>
                                    @error('booking_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="expected_delivery_date" class="form-label">Expected Delivery *</label>
                                    <input type="date" 
                                           class="form-control @error('expected_delivery_date') is-invalid @enderror" 
                                           id="expected_delivery_date" 
                                           name="expected_delivery_date" 
                                           value="{{ old('expected_delivery_date', $courier->expected_delivery_date->format('Y-m-d')) }}" 
                                           required>
                                    @error('expected_delivery_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="current_location" class="form-label">Current Location</label>
                                    <input type="text" 
                                           class="form-control @error('current_location') is-invalid @enderror" 
                                           id="current_location" 
                                           name="current_location" 
                                           value="{{ old('current_location', $courier->current_location) }}">
                                    @error('current_location')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="actual_delivery_date" class="form-label">Actual Delivery Date</label>
                                    <input type="date" 
                                           class="form-control @error('actual_delivery_date') is-invalid @enderror" 
                                           id="actual_delivery_date" 
                                           name="actual_delivery_date" 
                                           value="{{ old('actual_delivery_date', $courier->actual_delivery_date ? $courier->actual_delivery_date->format('Y-m-d') : '') }}">
                                    @error('actual_delivery_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i> Update Courier
                        </button>
                        <a href="{{ route('admin.couriers.index') }}" class="btn btn-secondary">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="stat-card">
                <h5 class="mb-3">Quick Status Update</h5>
                <form action="{{ route('admin.couriers.status.update', $courier->id) }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="quick_status" class="form-label">Update Status</label>
                        <select class="form-select" id="quick_status" name="status" required>
                            <option value="">Select Status</option>
                            <option value="booked">Booked</option>
                            <option value="in_transit">In Transit</option>
                            <option value="out_for_delivery">Out for Delivery</option>
                            <option value="delivered">Delivered</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="location" class="form-label">Location</label>
                        <input type="text" class="form-control" id="location" name="location">
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-warning w-100">
                        <i class="fas fa-sync me-2"></i> Update Status
                    </button>
                </form>
                
                <hr class="my-4">
                
                <h5 class="mb-3">Courier Information</h5>
                <div class="small">
                    <p><strong>Tracking No:</strong> {{ $courier->tracking_no }}</p>
                    <p><strong>Created:</strong> {{ $courier->created_at->format('d M Y, h:i A') }}</p>
                    <p><strong>Last Updated:</strong> {{ $courier->updated_at->format('d M Y, h:i A') }}</p>
                    <p><strong>Weight:</strong> {{ $courier->weight }} kg</p>
                    <p><strong>Type:</strong> {{ $courier->courier_type }}</p>
                    <p><strong>Payment:</strong> 
                        <span class="badge bg-{{ $courier->payment_status == 'paid' ? 'success' : ($courier->payment_status == 'partial' ? 'warning' : 'danger') }}">
                            {{ ucfirst($courier->payment_status) }}
                        </span>
                    </p>
                </div>
                
                <div class="alert alert-info mt-3">
                    <h6><i class="fas fa-info-circle me-2"></i> Notes:</h6>
                    <p class="mb-0 small">Status updates will trigger SMS notifications to sender and receiver.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('.select2').select2();
    });
</script>
@endsection