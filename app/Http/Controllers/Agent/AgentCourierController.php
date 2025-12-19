<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Courier;
use App\Models\Customer;
use App\Models\Agent;
use App\Models\StatusLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB; // Add this import

class AgentCourierController extends Controller
{
    public function index()
    {
        $agent = Auth::user()->agent;

        $couriers = Courier::with(['sender', 'receiver'])
            ->where('agent_id', $agent->id)
            ->where(function ($query) use ($agent) {
                $query->where('from_branch', $agent->branch->city)
                    ->orWhere('to_branch', $agent->branch->city);
            })
            ->latest()
            ->paginate(20);

        return view('agent.couriers.index', compact('couriers'));
    }

    public function create()
    {
        $customers = Customer::all();
        return view('agent.couriers.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $agent = Auth::user()->agent;

        $validator = Validator::make($request->all(), [
            'sender_id' => 'required|exists:customers,id',
            'receiver_id' => 'required|exists:customers,id|different:sender_id',
            'weight' => 'required|numeric|min:0.1',
            'courier_type' => 'required|string',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'payment_status' => 'required|in:paid,unpaid,partial',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $sender = Customer::find($request->sender_id);
        $receiver = Customer::find($request->receiver_id);

        $courier = Courier::create([
            'tracking_no' => $this->generateTrackingNo(),
            'sender_id' => $request->sender_id,
            'receiver_id' => $request->receiver_id,
            'agent_id' => $agent->id,
            'from_branch' => $sender->city,
            'to_branch' => $receiver->city,
            'weight' => $request->weight,
            'courier_type' => $request->courier_type,
            'description' => $request->description,
            'price' => $request->price,
            'booking_date' => now(),
            'expected_delivery_date' => now()->addDays(3),
            'payment_status' => $request->payment_status,
            'status' => 'booked',
            'current_location' => $sender->city,
        ]);

        // Create status log
        StatusLog::create([
            'courier_id' => $courier->id,
            'status' => 'booked',
            'location' => $sender->city,
            'description' => 'Courier booked by agent',
            'updated_by' => Auth::id(),
        ]);

        // Update customer shipment count
        $sender->increment('total_shipments');

        // Send SMS notification
        $this->sendSmsNotification($courier, 'booking');

        return redirect()->route('agent.couriers.index')
            ->with('success', 'Courier created successfully. Tracking Number: ' . $courier->tracking_no);
    }

    public function show($id)
    {
        $agent = Auth::user()->agent;

        $courier = Courier::with(['sender', 'receiver', 'statusLogs'])
            ->where('agent_id', $agent->id)
            ->where(function ($query) use ($agent) {
                $query->where('from_branch', $agent->branch->city)
                    ->orWhere('to_branch', $agent->branch->city);
            })
            ->findOrFail($id);

        return view('agent.couriers.show', compact('courier'));
    }

    public function updateStatus(Request $request, $id)
    {
        $agent = Auth::user()->agent;

        $request->validate([
            'status' => 'required|in:booked,in_transit,out_for_delivery,delivered,cancelled',
            'location' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $courier = Courier::where('agent_id', $agent->id)
            ->where(function ($query) use ($agent) {
                $query->where('from_branch', $agent->branch->city)
                    ->orWhere('to_branch', $agent->branch->city);
            })
            ->findOrFail($id);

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
            'updated_by' => Auth::id(),
        ]);

        // Send SMS notification
        $this->sendSmsNotification($courier, 'status_update');

        return redirect()->back()
            ->with('success', 'Status updated successfully.');
    }

    public function branchReport()
    {
        $agent = Auth::user()->agent;

        if (!$agent) {
            return redirect()->route('agent.dashboard')
                ->with('error', 'Agent profile not found.');
        }

        // Basic statistics
        $stats = [
            'total_couriers' => Courier::where('agent_id', $agent->id)
                ->count(),
            'today_couriers' => Courier::where('agent_id', $agent->id)
                ->whereDate('booking_date', today())
                ->count(),
            'delivered_today' => Courier::where('agent_id', $agent->id)
                ->where('status', 'delivered')
                ->whereDate('actual_delivery_date', today())
                ->count(),
            'pending_payments' => Courier::where('agent_id', $agent->id)
                ->whereIn('payment_status', ['unpaid', 'partial'])
                ->sum('price'),
            'total_revenue' => Courier::where('agent_id', $agent->id)
                ->where('payment_status', 'paid')
                ->sum('price'),
        ];

        // Monthly data for chart
        $monthlyData = Courier::where('agent_id', $agent->id)
            ->select(
                DB::raw('MONTH(booking_date) as month'),
                DB::raw('YEAR(booking_date) as year'),
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN status = "delivered" THEN 1 ELSE 0 END) as delivered'),
                DB::raw('SUM(price) as revenue')
            )
            ->whereYear('booking_date', date('Y'))
            ->groupBy('year', 'month')
            ->orderBy('year', 'asc')
            ->orderBy('month', 'asc')
            ->get();

        // Today's couriers
        $todayCouriers = Courier::where('agent_id', $agent->id)
            ->whereDate('booking_date', today())
            ->with(['sender', 'receiver'])
            ->latest()
            ->take(10)
            ->get();

        // Recent deliveries
        $recentDeliveries = Courier::where('agent_id', $agent->id)
            ->where('status', 'delivered')
            ->with(['sender', 'receiver'])
            ->latest('actual_delivery_date')
            ->take(10)
            ->get();

        // Status breakdown
        $statusBreakdown = Courier::where('agent_id', $agent->id)
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status');

        // Prepare monthly chart data
        $chartLabels = [];
        $chartData = [];
        $chartRevenue = [];

        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

        foreach ($months as $index => $monthName) {
            $monthNum = $index + 1;
            $monthData = $monthlyData->firstWhere('month', $monthNum);

            $chartLabels[] = $monthName;
            $chartData[] = $monthData ? $monthData->total : 0;
            $chartRevenue[] = $monthData ? $monthData->revenue : 0;
        }

        // Weekly performance
        $weeklyPerformance = Courier::where('agent_id', $agent->id)
            ->select(
                DB::raw('WEEK(booking_date, 1) as week'),
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN status = "delivered" THEN 1 ELSE 0 END) as delivered'),
                DB::raw('ROUND((SUM(CASE WHEN status = "delivered" THEN 1 ELSE 0 END) / COUNT(*)) * 100, 2) as success_rate')
            )
            ->whereYear('booking_date', date('Y'))
            ->groupBy('week')
            ->orderBy('week', 'desc')
            ->take(8)
            ->get();

        // Branch comparison (if agent has access to branch data)
        $branchComparison = null;
        if ($agent->branch) {
            $branchComparison = Courier::where('from_branch', $agent->branch->city)
                ->orWhere('to_branch', $agent->branch->city)
                ->select(
                    DB::raw('COUNT(*) as total'),
                    DB::raw('SUM(CASE WHEN agent_id = ' . $agent->id . ' THEN 1 ELSE 0 END) as my_couriers'),
                    DB::raw('ROUND((SUM(CASE WHEN agent_id = ' . $agent->id . ' THEN 1 ELSE 0 END) / COUNT(*)) * 100, 2) as my_percentage')
                )
                ->first();
        }

        return view('agent.reports.branch', compact(
            'stats',
            'monthlyData',
            'todayCouriers',
            'recentDeliveries',
            'statusBreakdown',
            'chartLabels',
            'chartData',
            'chartRevenue',
            'weeklyPerformance',
            'branchComparison',
            'agent'
        ));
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
        // Dummy SMS function
        $message = "Your courier has been booked. Tracking No: {$courier->tracking_no}";

        // If you have an SmsLog model, you can use it
        // \App\Models\SmsLog::create([
        //     'courier_id' => $courier->id,
        //     'phone_number' => $courier->sender->phone,
        //     'message' => $message,
        //     'type' => $type,
        //     'status' => 'sent',
        //     'response' => json_encode(['success' => true]),
        // ]);

        return true;
    }
}
