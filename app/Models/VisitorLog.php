<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisitorLog extends Model
{
    protected $fillable = [
        'device_id',
        'ip_address',
        'visit_date',
        'user_agent',
    ];

    protected $casts = [
        'visit_date' => 'date',
    ];
}

