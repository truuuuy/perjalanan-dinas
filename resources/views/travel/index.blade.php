@extends('layouts.app')
@section('content')
<h2>Riwayat Pengajuan</h2>
<a href="{{ route('travel.create') }}" class="btn btn-success mb-3">Ajukan Baru</a>
<table class="table table-bordered">
    <thead><tr><th>#</th><th>Tujuan</th><th>Asal</th><th>Kota Tujuan</th><th>Tgl Berangkat</th><th>Tgl Pulang</th><th>Durasi</th><th>Status</th></tr></thead>
    <tbody>
    @foreach($requests as $req)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $req->purpose }}</td>
        <td>{{ $req->originCity->name }}</td>
        <td>{{ $req->destinationCity->name }}</td>
        <td>{{ $req->departure_date->format('d/m/Y') }}</td>
        <td>{{ $req->return_date->format('d/m/Y') }}</td>
        <td>{{ $req->duration }} hari</td>
        <td>
            @if($req->status=='pending') <span class="badge bg-warning">Pending</span>
            @elseif($req->status=='approved') <span class="badge bg-success">Disetujui</span>
            @else <span class="badge bg-danger">Ditolak</span>
            @endif
        </td>
    </tr>
    @endforeach
    </tbody>
</table>
{{ $requests->links() }}
@endsection