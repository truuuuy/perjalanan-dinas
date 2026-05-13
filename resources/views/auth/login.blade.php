@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-4">
        <h3 class="mb-3">Login</h3>
        @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
        <form method="POST" action="{{ url('/login') }}">
            @csrf
            <input name="email" type="email" class="form-control mb-2" placeholder="Email" required>
            <input name="password" type="password" class="form-control mb-2" placeholder="Password" required>
            <button class="btn btn-primary w-100">Masuk</button>
        </form>
        <p class="mt-2">Belum punya akun? <a href="{{ url('/register') }}">Daftar</a></p>
    </div>
</div>
@endsection