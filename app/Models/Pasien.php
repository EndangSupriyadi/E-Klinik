<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pasien extends Model
{
  use HasFactory;
  protected $guarded = ['id'];
  public $timestamps = true;

  //Relasi ke User
  public function user()
  {
    return $this->belongsTo(User::class);
  }

  public function dokter()
  {
    return $this->belongsTo(Dokter::class);
  }
  public function obats()
  {
    return $this->hasMany(Obat::class);
  }
}
