<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perjanjian extends Model
{
  use HasFactory;

  protected $guarded = ['id'];
  // Relasi ke pasien (User)
  public function pasien()
  {
    return $this->belongsTo(User::class, 'pasien_id');
  }

  // Relasi ke dokter
  public function dokter()
  {
    return $this->belongsTo(Dokter::class, 'dokter_id');
  }
}
