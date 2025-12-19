<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Courier;
use App\Models\Customer;
use App\Models\Agent;
use App\Models\Branch;
use App\Models\StatusLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CourierController extends Controller
{
    public function index(Request $request)
    {
        $query = Courier::with(['sender', 'receiver', 'agent']);
        
        // Apply filters
        if ($request->filled('tracking_no')) {
            $query->where('tracking_no', 'like', '%' . $request->tracking_no . '%');
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('from_date')) {
            $query->whereDate('booking_date', '>=', $request->from_date);
        }
        
        if ($request->filled('to_date')) {
            $query->whereDate('booking_date', '<=', $request->to_date);
        }
        
        $couriers = $query->latest()->paginate(20);
        
        return view('admin.couriers.index', compact('couriers'));
    }

    public function create()
    {
        $customers = Customer::all();
        $agents = Agent::with('user')->active()->get();
        $branches = Branch::where('status', 'active')->get();
        
        return view('admin.couriers.create', compact('customers', 'agents', 'branches'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'sender_id' => 'required|exists:customers,id',
            'receiver_id' => 'required|exists:customers,id|different:sender_id',
            'agent_id' => 'required|exists:agents,id',
            'from_branch' => 'required|string',
            'to_branch' => 'required|string',
            'weight' => 'required|numeric|min:0.1',
            'courier_type' => 'required|string',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'booking_date' => 'required|date',
            'expected_delivery_date' => 'required|date|after_or_equal:booking_date',
            'payment_status' => 'required|in:paid,unpaid,partial',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $courier = Courier::create([
            'tracking_no' => $this->generateTrackingNo(),
            'sender_id' => $request->sender_id,
            'receiver_id' => $request->receiver_id,
            'agent_id' => $request->agent_id,
            'from_branch' => $request->from_branch,
            'to_branch' => $request->to_branch,
            'weight' => $request->weight,
            'courier_type' => $request->courier_type,
            'description' => $request->description,
            'price' => $request->price,
            'booking_date' => $request->booking_date,
            'expected_delivery_date' => $request->expected_delivery_date,
            'payment_status' => $request->payment_status,
            'status' => 'booked',
        ]);

        // Create status log
        StatusLog::create([
            'courier_id' => $courier->id,
            'status' => 'booked',
            'description' => 'Courier booked successfully',
            'updated_by' => auth()->id(),
        ]);

        // Update customer shipment count
        $sender = Customer::find($request->sender_id);
        $sender->increment('total_shipments');

        // Send SMS notification
        $this->sendSmsNotification($courier, 'booking');

        return redirect()->route('admin.couriers.show', $courier->id)
            ->with('success', 'Courier created successfully. Tracking Number: ' . $courier->tracking_no);
    }

    public function show($id)
    {
        $courier = Courier::with(['sender', 'receiver', 'agent.user', 'statusLogs'])
            ->findOrFail($id);
        
        return view('admin.couriers.show', compact('courier'));
    }

    public function edit($id)
    {
        $courier = Courier::findOrFail($id);
        $customers = Customer::all();
        $agents = Agent::with('user')->active()->get();
        $branches = Branch::where('status', 'active')->get();
        
        return view('admin.couriers.edit', compact('courier', 'customers', 'agents', 'branches'));
    }

    public function update(Request $request, $id)
    {
        $courier = Courier::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'sender_id' => 'required|exists:customers,id',
            'receiver_id' => 'required|exists:customers,id|different:sender_id',
            'agent_id' => 'required|exists:agents,id',
            'from_branch' => 'required|string',
            'to_branch' => 'required|string',
            'weight' => 'required|numeric|min:0.1',
            'courier_type' => 'required|string',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'booking_date' => 'required|date',
            'expected_delivery_date' => 'required|date|after_or_equal:booking_date',
            'payment_status' => 'required|in:paid,unpaid,partial',
            'status' => 'required|in:booked,in_transit,out_for_delivery,delivered,cancelled',
            'current_location' => 'nullable|string',
            'actual_delivery_date' => 'nullable|date|after_or_equal:booking_date',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $oldStatus = $courier->status;
        
        $courier->update($request->all());

        // Create status log if status changed
        if ($oldStatus != $request->status) {
            StatusLog::create([
                'courier_id' => $courier->id,
                'status' => $request->status,
                'location' => $request->current_location,
                'description' => 'Status updated by admin',
                'updated_by' => auth()->id(),
            ]);

            // Send SMS notification for status update
            $this->sendSmsNotification($courier, 'status_update');
        }

        return redirect()->route('admin.couriers.show', $courier->id)
            ->with('success', 'Courier updated successfully.');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:booked,in_transit,out_for_delivery,delivered,cancelled',
            'location' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $courier = Courier::findOrFail($id);
        $oldStatus = $courier->status;
        
        $courier->update([
            'status' => $request->status,
            'current_location' => $request->location,
        ]);

        if ($request->status == 'delivered') {
            $courier->update([
                'actual_delivery_date' => now(),
            ]);
        }

        // Create status log
        StatusLog::create([
            'courier_id' => $courier->id,
            'status' => $request->status,
            'location' => $request->location,
            'description' => $request->description,
            'updated_by' => auth()->id(),
        ]);

        // Send SMS notification
        $this->sendSmsNotification($courier, 'status_update');

        return redirect()->back()
            ->with('success', 'Status updated successfully.');
    }

    public function destroy($id)
    {
        $courier = Courier::findOrFail($id);
        $courier->delete();
        
        return redirect()->route('admin.couriers.index')
            ->with('success', 'Courier deleted successfully.');
    }

    private function generateTrackingNo()
    {
        $date = now()->format('Ymd');
        $lastCourier = Courier::whereDate('created_at', today())->latest()->first();
        $number = $lastCourier ? intval(substr($lastCourier->tracking_no, -4)) + 1 : 1;
        return 'TRK' . $date . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    private function sendSmsNotification($courier, $type)
    {
        // This is a dummy SMS function
        // In real implementation, you would integrate with SMS gateway API
        
        $message = '';
        switch ($type) {
            case 'booking':
                $message = "Your courier has been booked. Tracking No: {$courier->tracking_no}. From: {$courier->from_branch} To: {$courier->to_branch}";
                break;
            case 'status_update':
                $message = "Your courier {$courier->tracking_no} status updated to: " . str_replace('_', ' ', $courier->status);
                break;
            case 'delivery':
                $message = "Your courier {$courier->tracking_no} has been delivered successfully.";
                break;
        }

        // Log SMS
        \App\Models\SmsLog::create([
            'courier_id' => $courier->id,
            'phone_number' => $courier->sender->phone,
            'message' => $message,
            'type' => $type,
            'status' => 'sent',
            'response' => json_encode(['success' => true]),
        ]);

        return true;
    }
}