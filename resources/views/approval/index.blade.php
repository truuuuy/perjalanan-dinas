@extends('layouts.app')
@section('content')
<h2>Approval Perjalanan Dinas</h2>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

<table class="table table-bordered">
    <thead><tr>
        <th>Pegawai</th><th>Maksud</th><th>Asal</th><th>Tujuan</th><th>Berangkat</th><th>Pulang</th><th>Durasi</th>
        <th>Jarak (km)</th><th>Uang Saku/hari</th><th>Total</th><th>Aksi</th>
    </tr></thead>
    <tbody>
    @foreach($requests as $req)
    <tr>
        <td>{{ $req->user->name }}</td>
        <td>{{ $req->purpose }}</td>
        <td>{{ $req->originCity->name }}</td>
        <td>{{ $req->destinationCity->name }}</td>
        <td>{{ $req->departure_date->format('d/m/Y') }}</td>
        <td>{{ $req->return_date->format('d/m/Y') }}</td>
        <td>{{ $req->duration }} hari</td>
        <td>{{ $req->computed_distance ? $req->computed_distance.' km' : '-' }}</td>
        <td>Rp {{ number_format($req->computed_daily,0,',','.') }}</td>
        <td>Rp {{ number_format($req->computed_total,0,',','.') }}</td>
        <td>
            <form method="POST" action="{{ route('approval.approve', $req->id) }}" style="display:inline">
                @csrf
                <button class="btn btn-sm btn-success" onclick="return confirm('Setujui?')">Setujui</button>
            </form>
            <form method="POST" action="{{ route('approval.reject', $req->id) }}" style="display:inline">
                @csrf
                <button class="btn btn-sm btn-danger" onclick="return confirm('Tolak?')">Tolak</button>
            </form>
        </td>
    </tr>
    @endforeach
    </tbody>
</table>
{{ $requests->links() }}
@endsection