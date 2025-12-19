<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_code',
        'name',
        'email',
        'phone',
        'alternate_phone',
        'address',
        'city',
        'state',
        'country',
        'type',
        'total_shipments'
    ];

    // Relationships
    public function sentCouriers()
    {
        return $this->hasMany(Courier::class, 'sender_id');
    }

    public function receivedCouriers()
    {
        return $this->hasMany(Courier::class, 'receiver_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'email', 'email');
    }

    // Helper Methods
    public function generateCustomerCode()
    {
        $lastCustomer = self::latest()->first();
        $number = $lastCustomer ? intval(substr($lastCustomer->customer_code, 3)) + 1 : 1;
        return 'CUS' . str_pad($number, 6, '0', STR_PAD_LEFT);
    }

    public function getFullAddressAttribute()
    {
        $parts = [];
        
        if ($this->address) {
            $parts[] = $this->address;
        }
        
        if ($this->city) {
            $parts[] = $this->city;
        }
        
        if ($this->state) {
            $parts[] = $this->state;
        }
        
        if ($this->country) {
            $parts[] = $this->country;
        }
        
        return implode(', ', $parts);
    }

    public function getTypeBadgeAttribute()
    {
        $types = [
            'individual' => '<span class="badge bg-info">Individual</span>',
            'corporate' => '<span class="badge bg-primary">Corporate</span>'
        ];
        
        return $types[$this->type] ?? '<span class="badge bg-secondary">Unknown</span>';
    }

    public function getTotalSpentAttribute()
    {
        return $this->sentCouriers()->sum('price');
    }

    public function getPendingShipmentsAttribute()
    {
        return $this->sentCouriers()
            ->whereIn('status', ['booked', 'in_transit', 'out_for_delivery'])
            ->count();
    }

    public function getDeliveredShipmentsAttribute()
    {
        return $this->sentCouriers()
            ->where('status', 'delivered')
            ->count();
    }
}