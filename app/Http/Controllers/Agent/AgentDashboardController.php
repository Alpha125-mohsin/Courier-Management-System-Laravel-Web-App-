<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Courier;
use App\Models\Agent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AgentDashboardController extends Controller
{
    public function dashboard()
    {
        $agent = Auth::user()->agent;
        
        $stats = [
            'total_couriers' => Courier::where('agent_id', $agent->id)->count(),
            'today_couriers' => Courier::where('agent_id', $agent->id)
                ->whereDate('booking_date', today())
                ->count(),
            'pending_couriers' => Courier::where('agent_id', $agent->id)
                ->where('status', 'booked')
                ->count(),
            'delivered_couriers' => Courier::where('agent_id', $agent->id)
                ->where('status', 'delivered')
                ->count(),
            'total_revenue' => Courier::where('agent_id', $agent->id)
                ->where('payment_status', 'paid')
                ->sum('price'),
        ];

        $recentCouriers = Courier::with(['sender', 'receiver'])
            ->where('agent_id', $agent->id)
            ->latest()
            ->take(10)
            ->get();

        return view('agent.dashboard', compact('stats', 'recentCouriers', 'agent'));
    }

    public function profile()
    {
        $agent = Auth::user()->agent;
        return view('agent.profile', compact('agent'));
    }
    public function updatePassword(Request $request)
{
    $request->validate([
        'current_password' => 'required|current_password',
        'new_password' => 'required|min:8|confirmed',
    ]);

    $user = Auth::user();
    $user->password = Hash::make($request->new_password);
    $user->save();

    return redirect()->route('agent.profile')
        ->with('password_success', 'Password updated successfully.');
}

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
        ]);

        $user->update($request->only(['name', 'email', 'phone', 'address']));

        return redirect()->route('agent.profile')
            ->with('success', 'Profile updated successfully.');
    }

    public function branchCouriers(Request $request)
    {
        $agent = Auth::user()->agent;
        
        $query = Courier::with(['sender', 'receiver'])
            ->where('agent_id', $agent->id);
        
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
        
        return view('agent.couriers.index', compact('couriers'));
    }
}