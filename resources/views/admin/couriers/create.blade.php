@extends('layouts.admin')

@section('title', 'Create New Courier')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-0">Create New Courier</h2>
                    <p class="text-muted mb-0">Book a new courier shipment</p>
                </div>
                <a href="{{ route('admin.couriers.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Back to Couriers
                </a>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-lg-12">
            <div class="stat-card">
                <form action="{{ route('admin.couriers.store') }}" method="POST">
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
                                <div class="mt-2">
                                    <a href="#" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addSenderModal">
                                        <i class="fas fa-plus me-1"></i> Add New Sender
                                    </a>
                                </div>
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
                                <div class="mt-2">
                                    <a href="#" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addReceiverModal">
                                        <i class="fas fa-plus me-1"></i> Add New Receiver
                                    </a>
                                </div>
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
                                    <label for="from_branch" class="form-label">From Branch *</label>
                                    <input type="text" 
                                           class="form-control @error('from_branch') is-invalid @enderror" 
                                           id="from_branch" 
                                           name="from_branch" 
                                           value="{{ old('from_branch') }}" 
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
                                           value="{{ old('to_branch') }}" 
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
                            <h5 class="mb-4">Payment & Delivery</h5>
                            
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
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="agent_id" class="form-label">Assigned Agent *</label>
                                    <select class="form-select @error('agent_id') is-invalid @enderror" 
                                            id="agent_id" 
                                            name="agent_id" 
                                            required>
                                        <option value="">Select Agent</option>
                                        @foreach($agents as $agent)
                                            <option value="{{ $agent->id }}" {{ old('agent_id') == $agent->id ? 'selected' : '' }}>
                                                {{ $agent->user->name }} ({{ $agent->branch->city }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('agent_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="booking_date" class="form-label">Booking Date *</label>
                                    <input type="date" 
                                           class="form-control @error('booking_date') is-invalid @enderror" 
                                           id="booking_date" 
                                           name="booking_date" 
                                           value="{{ old('booking_date', date('Y-m-d')) }}" 
                                           required>
                                    @error('booking_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="expected_delivery_date" class="form-label">Expected Delivery *</label>
                                    <input type="date" 
                                           class="form-control @error('expected_delivery_date') is-invalid @enderror" 
                                           id="expected_delivery_date" 
                                           name="expected_delivery_date" 
                                           value="{{ old('expected_delivery_date', date('Y-m-d', strtotime('+3 days'))) }}" 
                                           required>
                                    @error('expected_delivery_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-save me-2"></i> Create Courier
                        </button>
                        <button type="reset" class="btn btn-secondary">
                            Reset
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Add Sender Modal -->
<div class="modal fade" id="addSenderModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Sender</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addSenderForm">
                    <div class="mb-3">
                        <label class="form-label">Name *</label>
                        <input type="text" class="form-control" id="sender_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone *</label>
                        <input type="text" class="form-control" id="sender_phone" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">City *</label>
                        <input type="text" class="form-control" id="sender_city" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="addNewSender()">Add Sender</button>
            </div>
        </div>
    </div>
</div>

<!-- Add Receiver Modal -->
<div class="modal fade" id="addReceiverModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Receiver</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addReceiverForm">
                    <div class="mb-3">
                        <label class="form-label">Name *</label>
                        <input type="text" class="form-control" id="receiver_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone *</label>
                        <input type="text" class="form-control" id="receiver_phone" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">City *</label>
                        <input type="text" class="form-control" id="receiver_city" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="addNewReceiver()">Add Receiver</button>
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
        fetch(`/admin/customers/${customerId}/details`)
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
    
    function addNewSender() {
        const name = document.getElementById('sender_name').value;
        const phone = document.getElementById('sender_phone').value;
        const city = document.getElementById('sender_city').value;
        
        fetch('/admin/customers/quick-create', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ name, phone, city, type: 'sender' })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const select = document.getElementById('sender_id');
                const option = new Option(`${name} (${phone}) - ${city}`, data.id, true, true);
                select.append(option);
                select.dispatchEvent(new Event('change'));
                
                $('#addSenderModal').modal('hide');
                document.getElementById('addSenderForm').reset();
            }
        });
    }
    
    function addNewReceiver() {
        const name = document.getElementById('receiver_name').value;
        const phone = document.getElementById('receiver_phone').value;
        const city = document.getElementById('receiver_city').value;
        
        fetch('/admin/customers/quick-create', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ name, phone, city, type: 'receiver' })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const select = document.getElementById('receiver_id');
                const option = new Option(`${name} (${phone}) - ${city}`, data.id, true, true);
                select.append(option);
                select.dispatchEvent(new Event('change'));
                
                $('#addReceiverModal').modal('hide');
                document.getElementById('addReceiverForm').reset();
            }
        });
    }
</script>
@endsection