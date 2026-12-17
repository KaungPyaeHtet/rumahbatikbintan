<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\AdaptsToTableSchema;

class Gallery extends Model
{
    use HasFactory;

    use AdaptsToTableSchema;

    protected $fillable = [
        'id',
        'title',
        'judul',
        'category',
        'kategori',
        'image_url',
        'image',
        'description',
        'caption',
        'status',
    ];

    private const LEGACY_COLUMNS = ['title' => 'judul', 'category' => 'kategori', 'image_url' => 'image', 'description' => 'caption'];

    protected static function booted()
    {
        static::creating(function (self $m) {
            $m->assignStringKey('gal', 8);
            if (empty($m->status)) $m->status = 'published';
            $m->syncLegacyColumns(self::LEGACY_COLUMNS, true);
        });

        static::updating(function (self $m) {
            $m->syncLegacyColumns(self::LEGACY_COLUMNS, false);
        });
    }
}
