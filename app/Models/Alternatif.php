<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alternatif extends Model
{
    use HasFactory;

    // Mengizinkan semua kolom di database untuk diisi secara otomatis
    protected $guarded = [];

    // Relasi yang menghubungkan Alternatif dengan Penilaian
    public function penilaians()
    {
        return $this->hasMany(Penilaian::class);
    }
}