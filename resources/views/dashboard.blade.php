@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col">
            <h2>Dashboard</h2>
            <p>Selamat datang, <strong>{{ Auth::user()->name }}</strong>.</p>
        </div>
    </div>

    {{-- Card informasi role --}}
    <div class="alert alert-info">
        Role Anda: <span class="fw-bold text-uppercase">{{ Auth::user()->role }}</span>
        @if(Auth::user()->role === 'pegawai')
            – Anda dapat mengajukan perjalanan dinas dan melihat riwayat pengajuan.
        @elseif(Auth::user()->role === 'sdm')
            – Anda dapat menyetujui atau menolak pengajuan perdin, serta melihat total uang saku.
        @elseif(Auth::user()->role === 'admin')
            – Anda memiliki akses penuh: manajemen user, pengajuan, dan approval.
        @endif
    </div>

    {{-- Menu Cepat --}}
    <div class="row g-3">
        @if(Auth::user()->role === 'pegawai' || Auth::user()->role === 'admin')
        <div class="col-md-6 col-lg-4">
            <div class="card border-primary">
                <div class="card-body">
                    <h5 class="card-title">📝 Ajukan Perdin Baru</h5>
                    <p class="card-text">Buat pengajuan perjalanan dinas dengan mengisi formulir.</p>
                    <a href="{{ route('travel.create') }}" class="btn btn-primary">Ajukan</a>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card border-success">
                <div class="card-body">
                    <h5 class="card-title">📋 Riwayat Pengajuan</h5>
                    <p class="card-text">Lihat status pengajuan perdin yang pernah Anda buat.</p>
                    <a href="{{ route('travel.index') }}" class="btn btn-success">Lihat</a>
                </div>
            </div>
        </div>
        @endif

        @if(Auth::user()->role === 'sdm' || Auth::user()->role === 'admin')
        <div class="col-md-6 col-lg-4">
            <div class="card border-warning">
                <div class="card-body">
                    <h5 class="card-title">✅ Approval Perdin</h5>
                    <p class="card-text">Daftar pengajuan yang menunggu persetujuan. Total uang saku ditampilkan.</p>
                    <a href="{{ route('approval.index') }}" class="btn btn-warning">Proses Approval</a>
                </div>
            </div>
        </div>
        @endif

        @if(Auth::user()->role === 'admin')
        <div class="col-md-6 col-lg-4">
            <div class="card border-dark">
                <div class="card-body">
                    <h5 class="card-title">👥 Manajemen User</h5>
                    <p class="card-text">Atur role pengguna (Pegawai / SDM / Admin).</p>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-dark">Kelola User</a>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection