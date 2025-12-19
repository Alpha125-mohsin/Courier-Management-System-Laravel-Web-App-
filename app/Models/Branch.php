<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_code',
        'name',
        'address',
        'city',
        'state',
        'country',
        'phone',
        'email',
        'manager_name',
        'opening_time',
        'closing_time',
        'status'
    ];

    public function agents()
    {
        return $this->hasMany(Agent::class);
    }

    public function couriersFrom()
    {
        return $this->hasMany(Courier::class, 'from_branch', 'city');
    }

    public function couriersTo()
    {
        return $this->hasMany(Courier::class, 'to_branch', 'city');
    }

    public function generateBranchCode()
    {
        $lastBranch = self::latest()->first();
        $number = $lastBranch ? intval(substr($lastBranch->branch_code, 3)) + 1 : 1;
        return 'BRN' . str_pad($number, 3, '0', STR_PAD_LEFT);
    }
}