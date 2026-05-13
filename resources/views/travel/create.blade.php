@extends('layouts.app')
@section('content')
<h2>Pengajuan Perjalanan Dinas</h2>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<form method="POST" action="{{ route('travel.store') }}">
    @csrf
    <div class="mb-3">
        <label>Maksud / Tujuan Perdin</label>
        <textarea name="purpose" class="form-control" required>{{ old('purpose') }}</textarea>
    </div>
    <div class="row mb-3">
        <div class="col"><label>Tanggal Berangkat</label><input type="date" name="departure_date" class="form-control" required value="{{ old('departure_date') }}"></div>
        <div class="col"><label>Tanggal Pulang</label><input type="date" name="return_date" class="form-control" required value="{{ old('return_date') }}"></div>
    </div>
    <div class="mb-3">
        <label>Kota Asal</label>
        <select name="origin_city_id" class="form-control" required>
            <option value="">-- Pilih --</option>
            @foreach($cities as $city)
                <option value="{{ $city->id }}" {{ old('origin_city_id')==$city->id?'selected':'' }}>{{ $city->name }} ({{ $city->province }})</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Kota Tujuan</label>
        <select name="destination_city_id" class="form-control" required>
            <option value="">-- Pilih --</option>
            <optgroup label="Dalam Negeri">
                @foreach($cities as $city)
                    <option value="{{ $city->id }}">{{ $city->name }} ({{ $city->province }})</option>
                @endforeach
            </optgroup>
            <optgroup label="Luar Negeri">
                @foreach($foreignCities as $fc)
                    <option value="{{ $fc->id }}">{{ $fc->name }}</option>
                @endforeach
            </optgroup>
        </select>
    </div>
    <button class="btn btn-primary">Ajukan</button>
</form>
@endsection