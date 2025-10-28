<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpesialisasiDokter extends Model
{
    use HasFactory;

    // Kolom yang bisa diisi mass assignment
    protected $fillable = ['nama_spesialisasi'];

    // Relasi ke dokter
    public function dokters()
    {
        return $this->hasMany(Dokter::class, 'spesialisasi_id');
    }
}
