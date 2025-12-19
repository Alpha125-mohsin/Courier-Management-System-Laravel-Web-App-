<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Agent extends Model
{
    use HasFactory;

    /**
     * Mass assignable attributes
     */
    protected $fillable = [
        'user_id',
        'agent_code',
        'branch_id',
        'designation',
        'salary',
        'joining_date',
        'status',
    ];

    /**
     * Attribute casting
     * Fixes: Call to a member function format() on string
     */
    protected $casts = [
        'joining_date' => 'date',      // Carbon instance
        'salary'       => 'decimal:2',
    ];

    /**
     * Agent belongs to a User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Agent belongs to a Branch
     */
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    /**
     * Agent has many Couriers
     */
    public function couriers(): HasMany
    {
        return $this->hasMany(Courier::class);
    }

    /**
     * Scope: only active agents
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
