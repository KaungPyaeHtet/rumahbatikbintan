<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\AdaptsToTableSchema;

class Faq extends Model
{
    use AdaptsToTableSchema;

    protected $fillable = [
        'id',
        'question',
        'pertanyaan',
        'answer',
        'jawaban',
        'category',
        'kategori',
        'status',
    ];

    private const LEGACY_COLUMNS = ['question' => 'pertanyaan', 'answer' => 'jawaban', 'category' => 'kategori'];

    protected static function booted()
    {
        static::creating(function (self $m) {
            $m->assignStringKey('faq', 6);
            if (empty($m->status)) $m->status = 'published';
            $m->syncLegacyColumns(self::LEGACY_COLUMNS, true);
        });

        static::updating(function (self $m) {
            $m->syncLegacyColumns(self::LEGACY_COLUMNS, false);
        });
    }
}
