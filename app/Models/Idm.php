<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Idm extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Tentukan nama tabel secara eksplisit
    protected $table = 'idms';

    // Accessor untuk menghitung nilai IDM otomatis
    public function getNilaiIdmAttribute($value)
    {
        return $value ?? ($this->indeks_sosial + $this->indeks_ekonomi + $this->indeks_ekologi) / 3;
    }
}
