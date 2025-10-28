<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\Obat;
use App\Models\Pasien;
use App\Models\Perjanjian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
  /**
   * Create a new controller instance.
   *
   * @return void
   */
  public function __construct()
  {
    $this->middleware('auth');
  }

  /**
   * Show the application dashboard.
   *
   * @return \Illuminate\Contracts\Support\Renderable
   */
  public function index()
  {
    $pasien = Pasien::all()->collect()->count();
    $dokter = Dokter::all()->collect()->count();
    $obat =  Obat::all()->collect()->count();
    // Dapatkan user yang login
    $user = Auth::user();

    // Jika user adalah dokter, ambil perjanjian berdasarkan doctor_id
    if ($user->role === 'dokter') {
        $perjanjian = Perjanjian::where('dokter_id', $user->dokter_id)->get();
    } else {
        // Jika bukan dokter (misalnya admin), ambil semua perjanjian
        $perjanjian = Perjanjian::all();
    }
    $data = [
      'pasien' => $pasien,
      'dokter' => $dokter,
      'obat' => $obat,
      'perjanjians' => $perjanjian
    ];
    return view('home', $data);
  }
}
