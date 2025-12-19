<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Courier extends Model
{
    use HasFactory;

    protected $fillable = [
        'tracking_no',
        'sender_id',
        'receiver_id',
        'agent_id',
        'from_branch',
        'to_branch',
        'weight',
        'courier_type',
        'description',
        'price',
        'booking_date',
        'expected_delivery_date',
        'actual_delivery_date',
        'payment_status',
        'status',
        'current_location',
        'notes'
    ];

    protected $casts = [
        'booking_date' => 'date',
        'expected_delivery_date' => 'date',
        'actual_delivery_date' => 'date',
        'price' => 'decimal:2',
        'weight' => 'decimal:2'
    ];

    // Relationships
    public function sender()
    {
        return $this->belongsTo(Customer::class, 'sender_id');
    }

    public function receiver()
    {
        return $this->belongsTo(Customer::class, 'receiver_id');
    }

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    public function statusLogs()
    {
        return $this->hasMany(StatusLog::class)->orderBy('created_at', 'desc');
    }

    public function smsLogs()
    {
        return $this->hasMany(SmsLog::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->whereIn('status', ['booked', 'in_transit', 'out_for_delivery']);
    }

    public function scopeDelivered($query)
    {
        return $query->where('status', 'delivered');
    }

    public function scopePaid($query)
    {
        return $query->where('payment_status', 'paid');
    }

    public function scopeUnpaid($query)
    {
        return $query->where('payment_status', 'unpaid');
    }

    // Helper Methods
    public function generateTrackingNo()
    {
        $date = now()->format('Ymd');
        $lastCourier = self::whereDate('created_at', today())->latest()->first();
        $number = $lastCourier ? intval(substr($lastCourier->tracking_no, -4)) + 1 : 1;
        return 'TRK' . $date . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    public function getStatusColorAttribute()
    {
        $colors = [
            'booked' => 'primary',
            'in_transit' => 'info',
            'out_for_delivery' => 'warning',
            'delivered' => 'success',
            'cancelled' => 'danger'
        ];
        return $colors[$this->status] ?? 'secondary';
    }

    public function getStatusBadgeAttribute()
    {
        $statuses = [
            'booked' => ['primary', 'Booked'],
            'in_transit' => ['info', 'In Transit'],
            'out_for_delivery' => ['warning', 'Out for Delivery'],
            'delivered' => ['success', 'Delivered'],
            'cancelled' => ['danger', 'Cancelled']
        ];
        
        [$color, $text] = $statuses[$this->status] ?? ['secondary', 'Unknown'];
        
        return '<span class="badge bg-' . $color . '">' . $text . '</span>';
    }

    public function getPaymentStatusBadgeAttribute()
    {
        $statuses = [
            'paid' => ['success', 'Paid'],
            'unpaid' => ['danger', 'Unpaid'],
            'partial' => ['warning', 'Partial']
        ];
        
        [$color, $text] = $statuses[$this->payment_status] ?? ['secondary', 'Unknown'];
        
        return '<span class="badge bg-' . $color . '">' . $text . '</span>';
    }

    public function getExpectedDeliveryDateFormattedAttribute()
    {
        return $this->expected_delivery_date 
            ? $this->expected_delivery_date->format('d M, Y')
            : 'Not Set';
    }

    public function getBookingDateFormattedAttribute()
    {
        return $this->booking_date 
            ? $this->booking_date->format('d M, Y')
            : 'Not Set';
    }

    public function getActualDeliveryDateFormattedAttribute()
    {
        return $this->actual_delivery_date 
            ? $this->actual_delivery_date->format('d M, Y')
            : 'Not Delivered';
    }

    public function getDaysInTransitAttribute()
    {
        if ($this->status === 'delivered' && $this->actual_delivery_date && $this->booking_date) {
            return $this->booking_date->diffInDays($this->actual_delivery_date);
        } elseif ($this->booking_date) {
            return $this->booking_date->diffInDays(now());
        }
        return 0;
    }

    public function updateStatus($newStatus, $location = null, $description = null, $updatedBy = null)
    {
        $this->status = $newStatus;
        
        // Set timestamps based on status
        $now = now();
        switch ($newStatus) {
            case 'in_transit':
                $this->in_transit_at = $now;
                break;
            case 'out_for_delivery':
                $this->out_for_delivery_at = $now;
                break;
            case 'delivered':
                $this->delivered_at = $now;
                break;
        }
        
        $this->save();
        
        // Create status log
        StatusLog::create([
            'courier_id' => $this->id,
            'status' => $newStatus,
            'location' => $location,
            'description' => $description,
            'updated_by' => $updatedBy
        ]);
    }
}