<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Agent;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_couriers' => \App\Models\Courier::count(),
            'pending_couriers' => \App\Models\Courier::where('status', 'booked')->count(),
            'in_transit' => \App\Models\Courier::where('status', 'in_transit')->count(),
            'delivered' => \App\Models\Courier::where('status', 'delivered')->count(),
            'total_agents' => Agent::count(),
            'total_customers' => \App\Models\Customer::count(),
            'revenue' => \App\Models\Courier::where('payment_status', 'paid')->sum('price'),
            'pending_payments' => \App\Models\Courier::whereIn('payment_status', ['unpaid', 'partial'])->sum('price'),
        ];

        $recentCouriers = \App\Models\Courier::with(['sender', 'receiver', 'agent'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentCouriers'));
    }

    public function profile()
    {
        return view('admin.profile');
    }
    public function trackingIndex()
    {
        // Statistics
        $totalCouriers = Courier::count();
        $inTransit = Courier::where('status', 'in_transit')->count();
        $outForDelivery = Courier::where('status', 'out_for_delivery')->count();
        $deliveredToday = Courier::where('status', 'delivered')
            ->whereDate('delivered_at', today())
            ->count();
        $atBranch = Courier::where('status', 'booked')->count();

        // Recent activities
        $recentActivities = StatusLog::with(['courier', 'agent.user'])
            ->latest()
            ->take(10)
            ->get()
            ->map(function ($log) {
                $statusColors = [
                    'booked' => 'primary',
                    'in_transit' => 'info',
                    'out_for_delivery' => 'warning',
                    'delivered' => 'success',
                    'failed' => 'danger',
                    'returned' => 'secondary'
                ];
                $log->status_color = $statusColors[$log->status] ?? 'secondary';
                return $log;
            });

        // Active couriers for dropdown
        $activeCouriers = Courier::whereIn('status', ['booked', 'in_transit', 'out_for_delivery'])
            ->with(['sender', 'receiver'])
            ->get();

        // Data for advanced search
        $branches = Branch::all();
        $agents = Agent::with('user')->get();

        return view('admin.tracking.index', compact(
            'totalCouriers',
            'inTransit',
            'outForDelivery',
            'deliveredToday',
            'atBranch',
            'recentActivities',
            'activeCouriers',
            'branches',
            'agents'
        ));
    }

    public function trackCourier(Request $request)
    {
        $trackingNo = $request->get('tracking_no');
        $phone = $request->get('phone');

        $courier = Courier::with(['sender', 'receiver', 'agent.user', 'statusLogs'])
            ->when($trackingNo, function ($query) use ($trackingNo) {
                return $query->where('tracking_no', $trackingNo);
            })
            ->when($phone, function ($query) use ($phone) {
                return $query->whereHas('sender', function ($q) use ($phone) {
                    $q->where('phone', 'like', "%{$phone}%");
                })->orWhereHas('receiver', function ($q) use ($phone) {
                    $q->where('phone', 'like', "%{$phone}%");
                });
            })
            ->first();

        if (!$courier) {
            return back()->with('error', 'No courier found with the provided details.');
        }

        return view('admin.tracking.details', compact('courier'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user->update($request->only(['name', 'email', 'phone', 'address', 'city']));

        return redirect()->route('admin.profile')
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

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()
                ->with('error', 'Current password is incorrect.');
        }

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        return redirect()->route('admin.profile')
            ->with('success', 'Password changed successfully.');
    }
}
