@extends('layouts.app')
@section('content')
<h2>Manajemen User</h2>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<table class="table">
    <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Ubah</th></tr></thead>
    <tbody>
    @foreach($users as $user)
    <tr>
        <td>{{ $user->name }}</td>
        <td>{{ $user->email }}</td>
        <td>{{ $user->role }}</td>
        <td>
            <form method="POST" action="{{ route('admin.users.updateRole', $user) }}">
                @csrf @method('PUT')
                <select name="role" class="form-select form-select-sm d-inline w-auto">
                    <option value="pegawai" {{ $user->role=='pegawai'?'selected':'' }}>PEGAWAI</option>
                    <option value="sdm" {{ $user->role=='sdm'?'selected':'' }}>DIVISI-SDM</option>
                    <option value="admin" {{ $user->role=='admin'?'selected':'' }}>ADMIN</option>
                </select>
                <button class="btn btn-sm btn-primary">Simpan</button>
            </form>
        </td>
    </tr>
    @endforeach
    </tbody>
</table>
{{ $users->links() }}
@endsection