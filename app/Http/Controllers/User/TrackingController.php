<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Courier;
use App\Models\StatusLog;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function track()
    {
        return view('user.tracking');
    }

    public function trackCourier(Request $request)
    {
        $request->validate([
            'tracking_no' => 'required|string|exists:couriers,tracking_no',
        ]);

        $courier = Courier::with(['sender', 'receiver', 'agent.user', 'statusLogs'])
            ->where('tracking_no', $request->tracking_no)
            ->firstOrFail();

        // Check if user has permission to view this courier
        $user = auth()->user();
        $canView = false;
        
        if ($user) {
            $canView = $courier->sender->phone == $user->phone || 
                      $courier->sender->email == $user->email ||
                      $courier->receiver->phone == $user->phone ||
                      $courier->receiver->email == $user->email;
        } else {
            // For non-logged in users, allow tracking by phone number
            if ($request->filled('phone')) {
                $canView = $courier->sender->phone == $request->phone || 
                          $courier->receiver->phone == $request->phone;
            }
        }

        if (!$canView) {
            return redirect()->back()
                ->with('error', 'You are not authorized to view this courier details.')
                ->withInput();
        }

        $statusHistory = StatusLog::with('updatedBy')
            ->where('courier_id', $courier->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.tracking_result', compact('courier', 'statusHistory'));
    }

    public function printDetails($tracking_no)
    {
        $courier = Courier::with(['sender', 'receiver', 'agent.user', 'statusLogs'])
            ->where('tracking_no', $tracking_no)
            ->firstOrFail();

        // Check permission
        $user = auth()->user();
        if (!$user) {
            abort(403);
        }

        $canView = $courier->sender->phone == $user->phone || 
                  $courier->sender->email == $user->email ||
                  $courier->receiver->phone == $user->phone ||
                  $courier->receiver->email == $user->email;

        if (!$canView) {
            abort(403);
        }

        return view('user.print', compact('courier'));
    }

    public function quickTrack(Request $request)
    {
        $request->validate([
            'tracking_no' => 'required|string',
        ]);

        $courier = Courier::where('tracking_no', $request->tracking_no)->first();

        if (!$courier) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid tracking number'
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'tracking_no' => $courier->tracking_no,
                'status' => $courier->status,
                'current_location' => $courier->current_location,
                'expected_delivery_date' => $courier->expected_delivery_date,
                'status_color' => $courier->status_color,
            ]
        ]);
    }
}