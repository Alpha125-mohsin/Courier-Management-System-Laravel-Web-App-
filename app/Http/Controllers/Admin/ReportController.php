<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Courier;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CouriersExport;

class ReportController extends Controller
{
    public function index()
    {
        $branches = Branch::where('status', 'active')->get();
        $cities = Courier::select('from_branch')->distinct()->pluck('from_branch');
        
        return view('admin.reports.index', compact('branches', 'cities'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'report_type' => 'required|in:date_wise,city_wise,branch_wise,agent_wise',
            'start_date' => 'required_if:report_type,date_wise|nullable|date',
            'end_date' => 'required_if:report_type,date_wise|nullable|date|after_or_equal:start_date',
            'city' => 'required_if:report_type,city_wise|nullable|string',
            'branch_id' => 'required_if:report_type,branch_wise|nullable|exists:branches,id',
            'format' => 'required|in:excel,pdf,view',
        ]);

        $query = Courier::with(['sender', 'receiver', 'agent.user']);

        switch ($request->report_type) {
            case 'date_wise':
                $query->whereBetween('booking_date', [$request->start_date, $request->end_date]);
                $title = "Date Wise Report: {$request->start_date} to {$request->end_date}";
                break;
                
            case 'city_wise':
                $query->where(function($q) use ($request) {
                    $q->where('from_branch', $request->city)
                      ->orWhere('to_branch', $request->city);
                });
                $title = "City Wise Report: {$request->city}";
                break;
                
            case 'branch_wise':
                $branch = Branch::find($request->branch_id);
                $query->where(function($q) use ($branch) {
                    $q->where('from_branch', $branch->city)
                      ->orWhere('to_branch', $branch->city);
                });
                $title = "Branch Wise Report: {$branch->name}";
                break;
                
            case 'agent_wise':
                $query->whereHas('agent', function($q) use ($request) {
                    $q->where('branch_id', $request->branch_id);
                });
                $title = "Agent Wise Report";
                break;
        }

        $couriers = $query->get();

        // Calculate summary
        $summary = [
            'total_shipments' => $couriers->count(),
            'total_revenue' => $couriers->sum('price'),
            'booked' => $couriers->where('status', 'booked')->count(),
            'in_transit' => $couriers->where('status', 'in_transit')->count(),
            'out_for_delivery' => $couriers->where('status', 'out_for_delivery')->count(),
            'delivered' => $couriers->where('status', 'delivered')->count(),
            'paid' => $couriers->where('payment_status', 'paid')->count(),
            'unpaid' => $couriers->where('payment_status', 'unpaid')->count(),
        ];

        if ($request->format == 'excel') {
            return Excel::download(new CouriersExport($couriers), 'courier_report_' . date('Y_m_d') . '.xlsx');
        }

        return view('admin.reports.generate', compact('couriers', 'title', 'summary'));
    }
 
    private function calculateComparison($todayValue, $yesterdayValue)
    {
        if ($yesterdayValue == 0) {
            return [
                'today' => $todayValue,
                'yesterday' => $yesterdayValue,
                'change' => 0,
                'trend' => 'equal'
            ];
        }
        
        $change = round((($todayValue - $yesterdayValue) / $yesterdayValue) * 100, 2);
        
        return [
            'today' => $todayValue,
            'yesterday' => $yesterdayValue,
            'change' => abs($change),
            'trend' => $change > 0 ? 'up' : ($change < 0 ? 'down' : 'equal')
        ];
    }
 
      public function dailySummary(Request $request)
    {
        // Get selected date or default to today
        $selectedDate = $request->get('date', date('Y-m-d'));
        $selectedDateFormatted = date('d M, Y', strtotime($selectedDate));
        
        // Get branches for filter
        $branches = Branch::all();
        $selectedBranch = null;
        
        // Base query for the selected date
        $query = Courier::whereDate('booking_date', $selectedDate);
        
        // Apply branch filter if selected
        if ($request->has('branch_id') && $request->branch_id) {
            $selectedBranch = Branch::find($request->branch_id);
            $query->where(function($q) use ($request) {
                $q->where('from_branch', $selectedBranch->city)
                  ->orWhere('to_branch', $selectedBranch->city);
            });
        }
        
        // Get daily couriers
        $dailyCouriers = $query->with(['sender', 'receiver', 'agent.user'])
                              ->orderBy('booking_date', 'desc')
                              ->get();
        
        // Calculate statistics
        $stats = [
            'total_couriers' => $dailyCouriers->count(),
            'delivered' => $dailyCouriers->where('status', 'delivered')->count(),
            'in_transit' => $dailyCouriers->where('status', 'in_transit')->count(),
            'pending' => $dailyCouriers->whereIn('status', ['booked', 'out_for_delivery'])->count(),
            'total_revenue' => $dailyCouriers->sum('price'),
            'average_price' => $dailyCouriers->count() > 0 ? $dailyCouriers->avg('price') : 0,
            'success_rate' => $dailyCouriers->count() > 0 ? 
                round(($dailyCouriers->where('status', 'delivered')->count() / $dailyCouriers->count()) * 100, 2) : 0,
            'active_agents' => $dailyCouriers->whereNotNull('agent_id')->pluck('agent_id')->unique()->count(),
        ];
        
        // Get courier type breakdown
        $courierTypes = $dailyCouriers->groupBy('courier_type')->map->count();
        
        // Get branch performance
        $branchPerformance = DB::table('couriers')
            ->select('from_branch as city', 
                     DB::raw('COUNT(*) as courier_count'),
                     DB::raw('SUM(price) as revenue'))
            ->whereDate('booking_date', $selectedDate)
            ->groupBy('from_branch')
            ->orderBy('revenue', 'desc')
            ->get();
        
        // Get top agents
        $topAgents = DB::table('couriers')
            ->join('agents', 'couriers.agent_id', '=', 'agents.id')
            ->join('users', 'agents.user_id', '=', 'users.id')
            ->select('agents.id', 'agents.agent_code', 'users.name',
                     DB::raw('COUNT(couriers.id) as total_couriers'),
                     DB::raw('SUM(CASE WHEN couriers.status = "delivered" THEN 1 ELSE 0 END) as delivered_couriers'))
            ->whereDate('couriers.booking_date', $selectedDate)
            ->groupBy('agents.id', 'agents.agent_code', 'users.name')
            ->orderBy('total_couriers', 'desc')
            ->limit(5)
            ->get();
        
        // Calculate totals for summary
        $totalWeight = $dailyCouriers->sum('weight');
        $totalRevenue = $dailyCouriers->sum('price');
        $averageWeight = $dailyCouriers->count() > 0 ? $totalWeight / $dailyCouriers->count() : 0;
        $averageRevenue = $dailyCouriers->count() > 0 ? $totalRevenue / $dailyCouriers->count() : 0;
        
        // Get yesterday's date for comparison
        $yesterdayDate = date('Y-m-d', strtotime($selectedDate . ' -1 day'));
        
        // Get yesterday's statistics
        $yesterdayCouriers = Courier::whereDate('booking_date', $yesterdayDate)->get();
        $yesterdayStats = [
            'total' => $yesterdayCouriers->count(),
            'delivered' => $yesterdayCouriers->where('status', 'delivered')->count(),
            'revenue' => $yesterdayCouriers->sum('price'),
        ];
        
        // Calculate comparison
        $comparison = [
            'total_couriers' => $this->calculateComparison($stats['total_couriers'], $yesterdayStats['total']),
            'delivered' => $this->calculateComparison($stats['delivered'], $yesterdayStats['delivered']),
            'revenue' => $this->calculateComparison($stats['total_revenue'], $yesterdayStats['revenue']),
        ];
        
        return view('admin.reports.daily-summary', compact(
            'selectedDate',
            'selectedDateFormatted',
            'branches',
            'selectedBranch',
            'dailyCouriers',
            'stats',
            'courierTypes',
            'branchPerformance',
            'topAgents',
            'totalWeight',
            'totalRevenue',
            'averageWeight',
            'averageRevenue',
            'comparison'
        ));
    }

    public function branchPerformance()
    {
        $branches = Branch::withCount(['agents', 'couriersFrom', 'couriersTo'])->get();
        
        $performance = [];
        foreach ($branches as $branch) {
            $totalCouriers = $branch->couriers_from_count + $branch->couriers_to_count;
            $delivered = Courier::where(function($q) use ($branch) {
                $q->where('from_branch', $branch->city)
                  ->orWhere('to_branch', $branch->city);
            })->where('status', 'delivered')->count();
            
            $performance[] = [
                'branch' => $branch,
                'total_couriers' => $totalCouriers,
                'delivered' => $delivered,
                'delivery_rate' => $totalCouriers > 0 ? ($delivered / $totalCouriers) * 100 : 0,
            ];
        }

        return view('admin.reports.branch_performance', compact('performance'));
    }
}