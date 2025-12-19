<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Courier;
use App\Models\Agent;
use App\Models\Customer;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Get statistics
        $stats = [
            'total_couriers' => Courier::count(),
            'today_couriers' => Courier::whereDate('created_at', today())->count(),
            'pending_couriers' => Courier::where('status', 'booked')->count(),
            'in_transit_couriers' => Courier::where('status', 'in_transit')->count(),
            'out_for_delivery' => Courier::where('status', 'out_for_delivery')->count(),
            'delivered_couriers' => Courier::where('status', 'delivered')->count(),
            'cancelled_couriers' => Courier::where('status', 'cancelled')->count(),
            'total_agents' => Agent::where('status', 'active')->count(),
            'total_customers' => Customer::count(),
            'total_branches' => Branch::where('status', 'active')->count(),
            'total_revenue' => Courier::where('payment_status', 'paid')->sum('price'),
            'pending_revenue' => Courier::whereIn('payment_status', ['unpaid', 'partial'])->sum('price'),
        ];

        // Get recent couriers
        $recentCouriers = Courier::with(['sender', 'receiver', 'agent.user'])
            ->latest()
            ->take(10)
            ->get();

        // Get couriers by status (for chart)
        $couriersByStatus = Courier::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get()
            ->pluck('total', 'status')
            ->toArray();

        // Get monthly revenue (last 6 months)
        $monthlyRevenue = Courier::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('YEAR(created_at) as year'),
                DB::raw('SUM(price) as revenue')
            )
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        // Get branch performance
        $branchPerformance = Branch::withCount(['agents', 'couriersFrom', 'couriersTo'])
            ->where('status', 'active')
            ->get()
            ->map(function ($branch) {
                $totalCouriers = $branch->couriers_from_count + $branch->couriers_to_count;
                $delivered = Courier::where(function($q) use ($branch) {
                    $q->where('from_branch', $branch->city)
                      ->orWhere('to_branch', $branch->city);
                })->where('status', 'delivered')->count();
                
                return [
                    'branch' => $branch,
                    'total_couriers' => $totalCouriers,
                    'delivered' => $delivered,
                    'delivery_rate' => $totalCouriers > 0 ? round(($delivered / $totalCouriers) * 100, 2) : 0,
                ];
            });

        // Get top agents
        $topAgents = Agent::with(['user', 'couriers'])
            ->withCount(['couriers'])
            ->orderBy('couriers_count', 'desc')
            ->take(5)
            ->get();

        // Get recent activities
        $recentActivities = DB::table('status_logs')
            ->join('couriers', 'status_logs.courier_id', '=', 'couriers.id')
            ->join('users', 'status_logs.updated_by', '=', 'users.id')
            ->select('status_logs.*', 'couriers.tracking_no', 'users.name as updated_by_name')
            ->orderBy('status_logs.created_at', 'desc')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recentCouriers',
            'couriersByStatus',
            'monthlyRevenue',
            'branchPerformance',
            'topAgents',
            'recentActivities'
        ));
    }

    public function getDailyStats()
    {
        $today = now()->format('Y-m-d');
        
        $stats = [
            'today_bookings' => Courier::whereDate('booking_date', $today)->count(),
            'today_deliveries' => Courier::whereDate('actual_delivery_date', $today)->count(),
            'today_revenue' => Courier::whereDate('booking_date', $today)->sum('price'),
            'today_payments' => Courier::where('payment_status', 'paid')
                ->whereDate('updated_at', $today)
                ->sum('price'),
            'pending_deliveries' => Courier::where('status', '!=', 'delivered')
                ->where('expected_delivery_date', '<', $today)
                ->count(),
        ];

        return response()->json($stats);
    }

    public function getWeeklyReport()
    {
        $startDate = now()->subDays(7)->format('Y-m-d');
        $endDate = now()->format('Y-m-d');

        $weeklyData = Courier::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as total_couriers'),
                DB::raw('SUM(price) as revenue')
            )
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return response()->json($weeklyData);
    }

    public function getBranchStats()
    {
        $branches = Branch::withCount(['agents', 'couriersFrom', 'couriersTo'])
            ->where('status', 'active')
            ->get()
            ->map(function ($branch) {
                $totalCouriers = $branch->couriers_from_count + $branch->couriers_to_count;
                $delivered = Courier::where(function($q) use ($branch) {
                    $q->where('from_branch', $branch->city)
                      ->orWhere('to_branch', $branch->city);
                })->where('status', 'delivered')->count();
                
                $revenue = Courier::where(function($q) use ($branch) {
                    $q->where('from_branch', $branch->city)
                      ->orWhere('to_branch', $branch->city);
                })->where('payment_status', 'paid')->sum('price');

                return [
                    'name' => $branch->city,
                    'total_couriers' => $totalCouriers,
                    'delivered' => $delivered,
                    'delivery_rate' => $totalCouriers > 0 ? round(($delivered / $totalCouriers) * 100, 2) : 0,
                    'revenue' => $revenue,
                    'agents' => $branch->agents_count,
                ];
            });

        return response()->json($branches);
    }
}