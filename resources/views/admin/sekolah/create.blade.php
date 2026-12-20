@extends('layouts.app')

@section('title', 'Tambah Data Sekolah')

@section('content')
<h2>Tambah Data Sekolah</h2>

<form action="{{ route('dinas.sekolah.store') }}" method="POST">
    @csrf

   <p>
    <label>NPSN</label><br>
    <input type="text" name="npsn" value="{{ old('npsn') }}" required>

    @error('npsn')
        <div style="color: red;">
            {{ $message }}
        </div>
    @enderror
</p>

    <p>
        <label>Nama Sekolah</label><br>
        <input type="text" name="nama" required>
    </p>

    <p>
        <label>Jenjang</label><br>
        <select name="jenjang" required>
            <option value="">Pilih Jenjang</option>
            <option value="SD">SD</option>
            <option value="SMP">SMP</option>
            <option value="SMA">SMA</option>
            <option value="SMK">SMK</option>
        </select>
    </p>

    <p>
        <label>Status</label><br>
        <select name="status" required>
            <option value="">Pilih Status</option>
            <option value="Negeri">Negeri</option>
            <option value="Swasta">Swasta</option>
        </select>
    </p>

    <p>
        <label>Alamat</label><br>
        <textarea name="alamat" required></textarea>
    </p>

    <p>
        <label>Kecamatan</label><br>
        <input type="text" name="kecamatan" required>
    </p>

    <p>
        <label>Telepon</label><br>
        <input type="text" name="telepon">
    </p>

    <p>
        <label>Latitude</label><br>
        <input type="number" step="any" name="latitude">
    </p>

    <p>
        <label>Longitude</label><br>
        <input type="number" step="any" name="longitude">
        @error('latitude')
    <div style="color: red;">
        {{ $message }}
    </div>
@enderror
    </p>

    <button type="submit">Simpan Data</button>
</form>
@endsection