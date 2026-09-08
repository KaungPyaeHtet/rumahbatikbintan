<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Reservation extends Model
{
    protected $keyType = 'string';
    public $incrementing = false;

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

    protected static function booted()
    {
        static::creating(function ($res) {
            if (empty($res->id)) {
                $res->id = 'res-' . time() . '-' . Str::random(6);
            }
            if (!empty($res->code) && empty($res->kode_reservasi)) {
                $res->kode_reservasi = $res->code;
            } elseif (!empty($res->kode_reservasi) && empty($res->code)) {
                $res->code = $res->kode_reservasi;
            }

            if (!empty($res->name) && empty($res->nama_pemesan)) {
                $res->nama_pemesan = $res->name;
            } elseif (!empty($res->nama_pemesan) && empty($res->name)) {
                $res->name = $res->nama_pemesan;
            }

            if (!empty($res->phone) && empty($res->whatsapp)) {
                $res->whatsapp = $res->phone;
            } elseif (!empty($res->whatsapp) && empty($res->phone)) {
                $res->phone = $res->whatsapp;
            }

            if (!empty($res->package) && empty($res->opsi_kunjungan)) {
                $res->opsi_kunjungan = $res->package;
            } elseif (!empty($res->opsi_kunjungan) && empty($res->package)) {
                $res->package = $res->opsi_kunjungan;
            }

            if (!empty($res->date) && empty($res->tanggal_kunjungan)) {
                $res->tanggal_kunjungan = $res->date;
            } elseif (!empty($res->tanggal_kunjungan) && empty($res->date)) {
                $res->date = $res->tanggal_kunjungan;
            }

            if (!empty($res->participants) && empty($res->jumlah_dewasa)) {
                $res->jumlah_dewasa = (int) $res->participants;
            }

            if (empty($res->status)) {
                $res->status = 'Pending';
            }
        });

        static::updating(function ($res) {
            if (!empty($res->code)) $res->kode_reservasi = $res->code;
            if (!empty($res->name)) $res->nama_pemesan = $res->name;
            if (!empty($res->phone)) $res->whatsapp = $res->phone;
            if (!empty($res->package)) $res->opsi_kunjungan = $res->package;
            if (!empty($res->date)) $res->tanggal_kunjungan = $res->date;
            if (!empty($res->participants)) $res->jumlah_dewasa = (int) $res->participants;
        });
    }
}
