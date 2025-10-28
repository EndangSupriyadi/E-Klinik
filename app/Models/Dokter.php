<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Pasien;
use App\Models\User;
use App\Models\SpesialisasiDokter;

class Dokter extends Model
{
  use HasFactory;
  protected $guarded = ['id'];
  public function pasiens()
  {
    return $this->hasMany(Pasien::class);
  }
  public function user()
  {
    return $this->belongsTo(User::class, 'user_id');
  }

  public function spesialisasi()
  {
      return $this->belongsTo(SpesialisasiDokter::class, 'spesialisasi_id');
  }

}
