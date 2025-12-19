<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address',
        'city',
        'branch_id'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Role Check Methods
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isAgent()
    {
        return $this->role === 'agent';
    }

    public function isUser()
    {
        return $this->role === 'user';
    }

    // Relationships
    public function agent()
    {
        return $this->hasOne(Agent::class);
    }

    public function statusLogs()
    {
        return $this->hasMany(StatusLog::class, 'updated_by');
    }

    public function customer()
    {
        return $this->hasOne(Customer::class, 'email', 'email');
    }

    // Get sent couriers (where user is sender)
    public function sentCouriers()
    {
        // Get user's customer record by matching email or phone
        $customer = Customer::where('email', $this->email)
            ->orWhere('phone', $this->phone)
            ->first();
        
        if ($customer) {
            return $customer->sentCouriers();
        }
        
        // Return empty relationship if no customer found
        return Courier::where('id', 0);
    }

    // Get received couriers (where user is receiver)
    public function receivedCouriers()
    {
        // Get user's customer record by matching email or phone
        $customer = Customer::where('email', $this->email)
            ->orWhere('phone', $this->phone)
            ->first();
        
        if ($customer) {
            return $customer->receivedCouriers();
        }
        
        // Return empty relationship if no customer found
        return Courier::where('id', 0);
    }

    // Get all couriers (sent + received)
    public function allCouriers()
    {
        // Get user's customer record by matching email or phone
        $customer = Customer::where('email', $this->email)
            ->orWhere('phone', $this->phone)
            ->first();
        
        if ($customer) {
            return Courier::where('sender_id', $customer->id)
                ->orWhere('receiver_id', $customer->id);
        }
        
        // Return empty relationship if no customer found
        return Courier::where('id', 0);
    }

    // Get pending couriers count
    public function pendingCouriersCount()
    {
        return $this->sentCouriers()
            ->whereIn('status', ['booked', 'in_transit', 'out_for_delivery'])
            ->count();
    }

    // Get delivered couriers count
    public function deliveredCouriersCount()
    {
        return $this->sentCouriers()
            ->where('status', 'delivered')
            ->count();
    }

    // Get total couriers count
    public function totalCouriersCount()
    {
        return $this->sentCouriers()->count();
    }

    // Get user's avatar URL
    public function getAvatarUrlAttribute()
    {
        // Generate initials avatar
        $name = strtoupper(substr($this->name, 0, 1));
        $colors = ['#667eea', '#764ba2', '#f093fb', '#f5576c', '#4facfe', '#00f2fe'];
        $color = $colors[rand(0, count($colors) - 1)];
        
        return "https://ui-avatars.com/api/?name=" . urlencode($name) . "&color=fff&background=" . substr($color, 1);
    }

    // Get user's full address
    public function getFullAddressAttribute()
    {
        $parts = [];
        
        if ($this->address) {
            $parts[] = $this->address;
        }
        
        if ($this->city) {
            $parts[] = $this->city;
        }
        
        return implode(', ', $parts);
    }

    // Get role badge
    public function getRoleBadgeAttribute()
    {
        $badges = [
            'admin' => '<span class="badge bg-danger">Admin</span>',
            'agent' => '<span class="badge bg-primary">Agent</span>',
            'user' => '<span class="badge bg-success">Customer</span>'
        ];
        
        return $badges[$this->role] ?? '<span class="badge bg-secondary">Unknown</span>';
    }
}