<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = ['code', 'name', 'phone', 'email', 'package', 'date', 'participants', 'status'];
}
