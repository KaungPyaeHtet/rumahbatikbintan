<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Faq extends Model
{
    protected $keyType = 'string';
    public $incrementing = false;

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

    protected static function booted()
    {
        static::creating(function ($faq) {
            if (empty($faq->id)) {
                $faq->id = 'faq-' . time() . '-' . Str::random(6);
            }
            if (!empty($faq->question) && empty($faq->pertanyaan)) {
                $faq->pertanyaan = $faq->question;
            } elseif (!empty($faq->pertanyaan) && empty($faq->question)) {
                $faq->question = $faq->pertanyaan;
            }

            if (!empty($faq->answer) && empty($faq->jawaban)) {
                $faq->jawaban = $faq->answer;
            } elseif (!empty($faq->jawaban) && empty($faq->answer)) {
                $faq->answer = $faq->jawaban;
            }

            if (empty($faq->status)) {
                $faq->status = 'published';
            }
        });

        static::updating(function ($faq) {
            if (!empty($faq->question)) {
                $faq->pertanyaan = $faq->question;
            }
            if (!empty($faq->answer)) {
                $faq->jawaban = $faq->answer;
            }
        });
    }
}
