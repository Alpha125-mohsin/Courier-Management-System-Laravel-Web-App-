<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SmsLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'courier_id',
        'phone_number',
        'message',
        'type',
        'status',
        'response'
    ];

    public function courier()
    {
        return $this->belongsTo(Courier::class);
    }
}