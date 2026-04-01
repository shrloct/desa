<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfilDesa extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Tentukan nama tabel secara eksplisit
    protected $table = 'profil_desa';
}
