<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Gallery extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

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

    protected static function booted()
    {
        static::creating(function ($gallery) {
            if (empty($gallery->id)) {
                $gallery->id = 'gal-' . time() . '-' . Str::random(8);
            }
            if (!empty($gallery->title) && empty($gallery->judul)) {
                $gallery->judul = $gallery->title;
            } elseif (!empty($gallery->judul) && empty($gallery->title)) {
                $gallery->title = $gallery->judul;
            }

            if (!empty($gallery->category) && empty($gallery->kategori)) {
                $gallery->kategori = $gallery->category;
            } elseif (!empty($gallery->kategori) && empty($gallery->category)) {
                $gallery->category = $gallery->kategori;
            }

            if (!empty($gallery->image_url) && empty($gallery->image)) {
                $gallery->image = $gallery->image_url;
            } elseif (!empty($gallery->image) && empty($gallery->image_url)) {
                $gallery->image_url = $gallery->image;
            }

            if (!empty($gallery->description) && empty($gallery->caption)) {
                $gallery->caption = $gallery->description;
            } elseif (!empty($gallery->caption) && empty($gallery->description)) {
                $gallery->description = $gallery->caption;
            }

            if (empty($gallery->status)) {
                $gallery->status = 'published';
            }
        });

        static::updating(function ($gallery) {
            if (!empty($gallery->title)) {
                $gallery->judul = $gallery->title;
            }
            if (!empty($gallery->category)) {
                $gallery->kategori = $gallery->category;
            }
            if (!empty($gallery->image_url)) {
                $gallery->image = $gallery->image_url;
            }
            if (!empty($gallery->description)) {
                $gallery->caption = $gallery->description;
            }
        });
    }
}
