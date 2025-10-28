<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dokter\DokterRequest;
use App\Models\Dokter;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\SpesialisasiDokter;


class AdminDokterController extends Controller
{
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function index()
  {
    $dokter = Dokter::all();
    $data = [
      'dokters' => $dokter
    ];
    return view('admin.dokter.index', $data);
  }

  /**
   * Show the form for creating a new resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function create()
  {
    $spesialisasi = SpesialisasiDokter::all();
    return view('admin.dokter.create', compact('spesialisasi'));
  }

  /**
   * Store a newly created resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */
  public function store(DokterRequest $request)
  {
    // Ambil data yang sudah tervalidasi
    $validatedData = $request->all();

    $email = Str::slug($validatedData['nama_dokter']) . rand(100,999) . '@example.com';
    $validatedData['email'] = $email;

    // Buat user dokter otomatis
    $user = User::create([
        'name' => $validatedData['nama_dokter'],
        'email' => $validatedData['email'], // dari input form
        'password' => Hash::make('password'), // password default
        'role' => 'dokter',
    ]);

    // Buat data dokter dan hubungkan ke user_id
    $validatedData['user_id'] = $user->id;
    
    $validatedData['spesialisasi_id'] = $request->spesialisasi_id; 
    $dokter = Dokter::create($validatedData);

    return redirect()->route('admin-dokter.index')
                     ->with('success', 'Dokter dan akun user berhasil dibuat dengan password default.');
  }

  /**
   * Display the specified resource.
   *
   * @param  \App\Models\Dokter  $dokter
   * @return \Illuminate\Http\Response
   */
  public function show(Dokter $admin_dokter)
  {
    //
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  \App\Models\Dokter  $dokter
   * @return \Illuminate\Http\Response
   */
  public function edit(Dokter $admin_dokter)
  {
    $spesialisasi = SpesialisasiDokter::all();
    return view('admin.dokter.edit', compact('admin_dokter', 'spesialisasi'));
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  \App\Models\Dokter  $dokter
   * @return \Illuminate\Http\Response
   */
  public function update(Request $request, Dokter $admin_dokter)
  {
    $validatedData = $request->all();
    $validatedData['spesialisasi_id'] = $request->spesialisasi_id;
    $admin_dokter->update($validatedData);

    return redirect()->route('admin-dokter.index');
  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  \App\Models\Dokter  $dokter
   * @return \Illuminate\Http\Response
   */
  public function destroy(Dokter $admin_dokter)
  {
    $admin_dokter->delete();
    return redirect()->route('admin-dokter.index');
  }
}
