<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\AdaptsToTableSchema;

class Reservation extends Model
{
    use AdaptsToTableSchema;

    protected $fillable = [
        'id',
        'code',
        'kode_reservasi',
        'name',
        'nama_pemesan',
        'phone',
        'whatsapp',
        'email',
        'package',
        'opsi_kunjungan',
        'date',
        'tanggal_kunjungan',
        'participants',
        'jumlah_dewasa',
        'status',
    ];

    private const LEGACY_COLUMNS = ['code' => 'kode_reservasi', 'name' => 'nama_pemesan', 'phone' => 'whatsapp', 'package' => 'opsi_kunjungan', 'date' => 'tanggal_kunjungan'];

    protected static function booted()
    {
        static::creating(function (self $m) {
            $m->assignStringKey('res', 6);
            if (empty($m->status)) $m->status = 'Menunggu';
            if (! empty($m->participants)) $m->jumlah_dewasa = (int) $m->participants;
            $m->syncLegacyColumns(self::LEGACY_COLUMNS, true);
        });

        static::updating(function (self $m) {
            if (! empty($m->participants)) $m->jumlah_dewasa = (int) $m->participants;
            $m->syncLegacyColumns(self::LEGACY_COLUMNS, false);
        });
    }
}
