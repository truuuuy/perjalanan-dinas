@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-4">
        <h3 class="mb-3">Daftar</h3>
        <form method="POST" action="{{ url('/register') }}">
            @csrf
            <input name="name" class="form-control mb-2" placeholder="Nama" required>
            <input name="email" type="email" class="form-control mb-2" placeholder="Email" required>
            <input name="password" type="password" class="form-control mb-2" placeholder="Password" required>
            <input name="password_confirmation" type="password" class="form-control mb-2" placeholder="Konfirmasi Password" required>
            <button class="btn btn-success w-100">Daftar</button>
        </form>
        <p class="mt-2">Sudah punya akun? <a href="{{ url('/login') }}">Login</a></p>
    </div>
</div>
@endsection