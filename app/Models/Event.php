<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = ['title', 'date', 'year', 'month', 'day', 'location', 'desc', 'image_url'];
}
