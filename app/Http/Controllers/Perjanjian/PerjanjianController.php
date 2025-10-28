<?php

namespace App\Http\Controllers\Perjanjian;

use App\Models\Perjanjian;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Perjanjian\PerjanjianRequest;
use App\Models\Dokter;
use Illuminate\Support\Facades\Auth;
use App\Models\User;


class PerjanjianController extends Controller
{
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function index()
  {
      $user = Auth::user();

      if ($user->role == 'pasien') {
          $perjanjians = Perjanjian::where('pasien_id', $user->id)->get();
      } elseif ($user->role == 'dokter') {
          $dokter = Dokter::where('user_id', $user->id)->first();
          $perjanjians = Perjanjian::where('dokter_id', $dokter->id)->get();
      } elseif ($user->role == 'admin') {
          $perjanjians = Perjanjian::with(['dokter', 'pasien'])->get();
      } else {
          $perjanjians = collect();
      }

      return view('perjanjian.index', compact('perjanjians'));
  }


  /**
   * Show the form for creating a new resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function create()
  {
    $dokters = Dokter::all();
    return view('perjanjian.create', compact('dokters'));
  }

  /**
   * Store a newly created resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */
  public function store(PerjanjianRequest $request)
  {
    // $validdatedData = $request->all();
    // $perjanjian = Perjanjian::create($validdatedData);
    // return redirect()->route('perjanjian.index')->with('success', 'Perjanjian berhasil ditambahkan.');

        $request->validate([
            'dokter_id' => 'required|exists:dokters,id',
            'tanggal_perjanjian' => 'required|date',
            'waktu_perjanjian' => 'required|string',
        ]);


        $jumlah = Perjanjian::where('dokter_id', $request->dokter_id)
            ->where('tanggal_perjanjian', $request->tanggal_perjanjian)
            ->where('waktu_perjanjian', $request->waktu_perjanjian)
            ->count();

        if ($jumlah >= 5) {
            return back()->withErrors([
                'waktu_perjanjian' => 'Sesi ini sudah penuh (maksimal 5 perjanjian).'
            ])->withInput();
}


        Perjanjian::create([
            'pasien_id' => Auth::user()->id,
            'dokter_id' => $request->dokter_id,
            'tanggal_perjanjian' => $request->tanggal_perjanjian,
            'waktu_perjanjian' => $request->waktu_perjanjian,
        ]);

        return redirect()->route('perjanjian.index')->with('success', 'Perjanjian berhasil dibuat!');

  }

  /**
   * Display the specified resource.
   *
   * @param  \App\Models\Perjanjian  $perjanjian
   * @return \Illuminate\Http\Response
   */
  public function show(Perjanjian $perjanjian)
  {
    //
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  \App\Models\Perjanjian  $perjanjian
   * @return \Illuminate\Http\Response
   */
  public function edit(Perjanjian $perjanjian)
  {
    $dokters = Dokter::all(); // supaya bisa pilih dokter baru jika perlu
    // Hanya admin yang membutuhkan daftar pasien
    $pasien = [];
    if(auth()->user()->role === 'admin'){
        $pasien = User::where('role', 'pasien')->get(); // ambil semua pasien
    }

    return view('perjanjian.edit', compact('perjanjian', 'dokters', 'pasien'));
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  \App\Models\Perjanjian  $perjanjian
   * @return \Illuminate\Http\Response
   */
  public function update(Request $request, Perjanjian $perjanjian)
  {
      $validated = $request->validate([
        'pasien_id' => 'required|exists:users,id',
        'dokter_id' => 'required|exists:dokters,id',
        'tanggal_perjanjian' => 'required|date',
        'waktu_perjanjian' => 'required|string',
      ]);

      $perjanjian->update($validated);

      return redirect()->route('perjanjian.index')->with('success', 'Perjanjian berhasil diperbarui!');

  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  \App\Models\Perjanjian  $perjanjian
   * @return \Illuminate\Http\Response
   */
  public function destroy(Perjanjian $perjanjian)
  {
    //
  }
}
