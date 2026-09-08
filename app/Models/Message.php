<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Message extends Model
{
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'sender_name',
        'email',
        'subject',
        'message',
    ];

    protected static function booted()
    {
        static::creating(function ($msg) {
            if (empty($msg->id)) {
                $msg->id = 'msg-' . time() . '-' . Str::random(6);
            }
        });
    }
}
