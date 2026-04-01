<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Berita extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Tentukan nama tabel secara eksplisit
    protected $table = 'beritas';

    protected $casts = [
        'tanggal_publikasi' => 'date',
    ];

    // Auto-generate slug dari judul
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->judul);
            }
        });
    }
}
