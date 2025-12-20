<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Courier;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        
        // Get user's customer record
        $customer = Customer::where('email', $user->email)
            ->orWhere('phone', $user->phone)
            ->first();
        
        // Stats
        $stats = [
            'total_sent' => $customer ? $customer->sentCouriers()->count() : 0,
            'total_received' => $customer ? $customer->receivedCouriers()->count() : 0,
            'pending' => $customer ? $customer->sentCouriers()
                ->whereIn('status', ['booked', 'in_transit', 'out_for_delivery'])
                ->count() : 0,
            'delivered' => $customer ? $customer->sentCouriers()
                ->where('status', 'delivered')
                ->count() : 0,
            'total_spent' => $customer ? $customer->sentCouriers()->sum('price') : 0,
            'pending_payments' => $customer ? $customer->sentCouriers()
                ->whereIn('payment_status', ['unpaid', 'partial'])
                ->sum('price') : 0,
        ];

        // Recent sent couriers
        $sentCouriers = $customer 
            ? $customer->sentCouriers()
                ->with(['receiver', 'agent.user'])
                ->latest()
                ->take(5)
                ->get()
            : collect();
        
        // Recent received couriers
        $receivedCouriers = $customer 
            ? $customer->receivedCouriers()
                ->with(['sender', 'agent.user'])
                ->latest()
                ->take(5)
                ->get()
            : collect();
        
        return view('user.dashboard', compact('stats', 'sentCouriers', 'receivedCouriers', 'user'));
    }

    public function profile()
    {
        $user = Auth::user();
        
        // Get customer record if exists
        $customer = Customer::where('email', $user->email)
            ->orWhere('phone', $user->phone)
            ->first();
        
        return view('user.profile', compact('user', 'customer'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user->update($request->only(['name', 'email', 'phone', 'address', 'city']));

        // Also update customer record if exists
        $customer = Customer::where('email', $user->getOriginal('email'))
            ->orWhere('phone', $user->getOriginal('phone'))
            ->first();
        
        if ($customer) {
            $customer->update([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'city' => $request->city,
            ]);
        }

        return redirect()->route('user.profile')
            ->with('success', 'Profile updated successfully.');
    }

    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'password' => 'required|confirmed|min:8',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()
                ->with('error', 'Current password is incorrect.');
        }

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        return redirect()->route('user.profile')
            ->with('success', 'Password changed successfully.');
    }
    
public function courierDetails($id)
{
    $user = Auth::user();
    
    // Get customer record
    $customer = Customer::where('email', $user->email)
        ->orWhere('phone', $user->phone)
        ->first();

    if (!$customer) {
        return response()->json([
            'success' => false,
            'message' => 'Customer not found'
        ]);
    }

    $courier = Courier::with(['sender', 'receiver', 'statusLogs'])
        ->where(function($q) use ($customer) {
            $q->where('sender_id', $customer->id)
              ->orWhere('receiver_id', $customer->id);
        })
        ->findOrFail($id);

    $html = view('user.couriers.details-modal', compact('courier'))->render();

    return response()->json([
        'success' => true,
        'html' => $html
    ]);
}

public function printDetails($id)
{
    $user = Auth::user();
    
    $customer = Customer::where('email', $user->email)
        ->orWhere('phone', $user->phone)
        ->first();

    if (!$customer) {
        abort(404);
    }

    $courier = Courier::with(['sender', 'receiver', 'statusLogs'])
        ->where(function($q) use ($customer) {
            $q->where('sender_id', $customer->id)
              ->orWhere('receiver_id', $customer->id);
        })
        ->findOrFail($id);

    return view('user.couriers.print', compact('courier'));
}
    public function myCouriers(Request $request)
    {
        $user = Auth::user();
        $status = $request->get('status');
        $type = $request->get('type', 'sent'); // sent or received
        
        // Get customer record
        $customer = Customer::where('email', $user->email)
            ->orWhere('phone', $user->phone)
            ->first();
        
        if (!$customer) {
            $couriers = collect();
            return view('user.couriers.index', compact('couriers', 'type'));
        }
        
        if ($type === 'sent') {
            $query = $customer->sentCouriers()->with(['receiver', 'agent.user']);
        } else {
            $query = $customer->receivedCouriers()->with(['sender', 'agent.user']);
        }
        
        if ($status) {
            $query->where('status', $status);
        }
        
        $couriers = $query->latest()->paginate(10);
        
        return view('user.couriers.index', compact('couriers', 'type'));
    }
}