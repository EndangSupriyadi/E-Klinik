@extends('layouts.main')

@section('content')
<!-- Main Content -->
<div id="content">
  <!-- Topbar -->
  <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
    <!-- Sidebar Toggle (Topbar) -->
    <form class="form-inline">
      <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
        <i class="fa fa-bars"></i>
      </button>
    </form>
    <!-- Topbar Navbar -->
    <ul class="navbar-nav ml-auto">
      <div class="topbar-divider d-none d-sm-block"></div>
      <!-- Nav Item - User Information -->
      <li class="nav-item dropdown no-arrow">
        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown"
          aria-haspopup="true" aria-expanded="false">
          <span class="mr-2 d-none d-lg-inline text-gray-600 small">{{ Auth::user()->name }}</span>
          <img class="img-profile rounded-circle" src="{{ asset('img/undraw_profile.svg') }}">
        </a>
        <!-- Dropdown - User Information -->
        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
          <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault();
                                                   document.getElementById('logout-form').submit();">
            {{ __('Logout') }}
          </a>
          <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
          </form>
        </div>
      </li>
    </ul>
  </nav>
  <!-- End of Topbar -->
  <!-- Begin Page Content -->
  <div class="container-fluid">
    <!-- Page Heading -->
    @if(Auth::user()->role === 'pasien')
    <h1 class="h3 mb-3 text-gray-800">Buat Perjanjian dengan Dokter sebelum konsultasi</h1>
    @else
    <h1 class="h3 mb-2 text-gray-800">Daftar Perjanjian</h1>
    <p class="mb-4">Daftar perjanjian pasien dengan dokter</p>
    @endif
    <!-- DataTales Example -->
    <div class="card shadow mb-4">
      @if(Auth::user()->role === 'pasien')
      <div class="card-header py-3">
        <a href="{{ route('perjanjian.create') }}" class="btn btn-primary font-weight-bold">
          + Buat Janji
        </a>
      </div>
      @endif
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
            <thead>
              <tr>
                <th>Nama Pasien</th>
                <th>Nama Dokter</th>
                <th>Spesialisasi Dokter</th>
                <th>Tanggal Perjanjian</th>
                <th>Waktu Perjanjian</th>
                @if(Auth::user()->role === 'admin')
                <th>Action</th>
                @endif
              </tr>
            </thead>
            <tbody>
              @foreach ($perjanjians as $perjanjian)
              <tr>
                <td>{{ $perjanjian->pasien->name ?? '-' }}</td>
                <td>{{ $perjanjian->dokter->nama_dokter ?? '-' }}</td>
                <td>{{ $perjanjian->dokter->spesialisasi->nama_spesialisasi ?? '-' }}</td>
                <td>{{ $perjanjian->tanggal_perjanjian ?? '-' }}</td>
                <td>{{ $perjanjian->waktu_perjanjian }}</td>
                @if(Auth::user()->role === 'admin' || Auth::user()->role === 'pasien')
                <td>
                    <span>
                      <a href="{{ route('perjanjian.edit', $perjanjian->id) }}" class="btn btn-warning">
                        Edit
                      </a>
                    </span>
                    <!-- <span>
                      <a href="{{ route('perjanjian.show', $perjanjian->id) }}" class="btn btn-success">
                        Info
                      </a>
                    </span> -->
                    <form action="{{ route('perjanjian.destroy', $perjanjian->id) }}" method="post">
                      @method('delete')
                      @csrf
                      <span><button onclick="return confirm('Are you sure?')" class="btn btn-danger d-block"
                          type="submit">Hapus</button></span>
                    </form>
              @endif
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <!-- /.container-fluid -->
</div>
<!-- End of Main Content -->
@endsection