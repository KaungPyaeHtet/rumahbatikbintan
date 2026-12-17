<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\AdaptsToTableSchema;

class Message extends Model
{
    use AdaptsToTableSchema;

    protected $fillable = [
        'id',
        'sender_name',
        'email',
        'subject',
        'message',
    ];

    private const LEGACY_COLUMNS = [];

    protected static function booted()
    {
        static::creating(function (self $m) {
            $m->assignStringKey('msg', 6);
            $m->syncLegacyColumns(self::LEGACY_COLUMNS, true);
        });

        static::updating(function (self $m) {
            $m->syncLegacyColumns(self::LEGACY_COLUMNS, false);
        });
    }
}
