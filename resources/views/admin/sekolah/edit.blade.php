@extends('layouts.app')

@section('title', 'Edit Data Sekolah')

@section('content')

<style>
    .edit-container {
        max-width: 950px;
        margin: 20px auto;
    }

    .edit-heading {
        margin-bottom: 22px;
    }

    .edit-heading h1 {
        font-size: 26px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 6px;
    }

    .edit-heading p {
        color: #64748b;
        font-size: 14px;
    }

    .edit-card {
        background: white;
        border-radius: 14px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        box-shadow: 0 5px 18px rgba(0,0,0,0.07);
    }

    .edit-header {
        background: linear-gradient(120deg, #1d4ed8, #4338ca);
        color: white;
        padding: 22px 28px;
    }

    .edit-header h2 {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .edit-header p {
        font-size: 13px;
        color: #dbeafe;
    }

    .edit-body {
        padding: 28px;
    }

    .edit-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-group label {
        font-size: 14px;
        font-weight: 600;
        color: #334155;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        box-sizing: border-box;
        padding: 12px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        color: #334155;
        background: #fff;
        outline: none;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37,99,235,0.12);
    }

    .form-group textarea {
        resize: vertical;
        min-height: 85px;
    }

    .form-error {
        background: #fef2f2;
        color: #b91c1c;
        border: 1px solid #fecaca;
        padding: 14px 18px;
        border-radius: 8px;
        margin-bottom: 22px;
        font-size: 14px;
    }

    .edit-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 28px;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
    }

    .btn-edit {
        display: inline-block;
        padding: 11px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        border: none;
    }

    .btn-back {
        background: #f1f5f9;
        color: #334155;
    }

    .btn-save {
        background: #2563eb;
        color: white;
    }

    .btn-save:hover {
        background: #1d4ed8;
    }

    .btn-back:hover {
        background: #e2e8f0;
    }

    @media (max-width: 650px) {
        .edit-grid {
            grid-template-columns: 1fr;
        }

        .form-group.full {
            grid-column: auto;
        }

        .edit-body {
            padding: 18px;
        }

        .edit-actions {
            flex-direction: column;
        }

        .btn-edit {
            text-align: center;
        }
    }
</style>

<div class="edit-container">

    {{-- Judul halaman --}}
    <div class="edit-heading">
        <h1>Edit Data Sekolah</h1>
        <p>Perbarui informasi dan identitas sekolah.</p>
    </div>

    {{-- Navigasi Tab --}}
    @include('admin.sekolah._tab', ['sekolah' => $sekolah])

    {{-- Kartu Formulir --}}
    <div class="edit-card">

        <div class="edit-header">
            <h2>Formulir Data Sekolah</h2>
            <p>NPSN: {{ $sekolah->npsn }}</p>
        </div>

        <div class="edit-body">

            {{-- Pesan kesalahan --}}
            @if ($errors->any())
                <div class="form-error">
                    <strong>Data belum berhasil disimpan:</strong>
                    <ul style="padding-left: 20px; margin-top: 8px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Form Edit --}}
            <form action="{{ route('sekolah.update', $sekolah) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="edit-grid">

                    {{-- NPSN --}}
                    <div class="form-group">
                        <label for="npsn">NPSN</label>
                        <input
                            type="text"
                            id="npsn"
                            name="npsn"
                            maxlength="8"
                            value="{{ old('npsn', $sekolah->npsn) }}"
                            required
                            @if(auth()->user()->isSekolah()) readonly @endif
                        >
                    </div>

                    {{-- Nama Sekolah --}}
                    <div class="form-group">
                        <label for="nama">Nama Sekolah</label>
                        <input
                            type="text"
                            id="nama"
                            name="nama"
                            value="{{ old('nama', $sekolah->nama) }}"
                            required
                        >
                    </div>

                    {{-- Jenjang --}}
                    <div class="form-group">
                        <label for="jenjang">Jenjang</label>
                        <select id="jenjang" name="jenjang" required>
                            @foreach (['SD', 'SMP', 'SMA', 'SMK'] as $jenjang)
                                <option value="{{ $jenjang }}"
                                    @selected(old('jenjang', $sekolah->jenjang) == $jenjang)>
                                    {{ $jenjang }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Status --}}
                    <div class="form-group">
                        <label for="status">Status Sekolah</label>
                        <select id="status" name="status" required>
                            @foreach (['Negeri', 'Swasta'] as $status)
                                <option value="{{ $status }}"
                                    @selected(old('status', $sekolah->status) == $status)>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Alamat --}}
                    <div class="form-group full">
                        <label for="alamat">Alamat Sekolah</label>
                        <textarea id="alamat" name="alamat" required>{{ old('alamat', $sekolah->alamat) }}</textarea>
                    </div>

                    {{-- Kecamatan --}}
                    <div class="form-group">
                        <label for="kecamatan">Kecamatan</label>
                        <input
                            type="text"
                            id="kecamatan"
                            name="kecamatan"
                            value="{{ old('kecamatan', $sekolah->kecamatan) }}"
                            required
                        >
                    </div>

                    {{-- Telepon --}}
                    <div class="form-group">
                        <label for="telepon">Nomor Telepon</label>
                        <input
                            type="text"
                            id="telepon"
                            name="telepon"
                            value="{{ old('telepon', $sekolah->telepon) }}"
                        >
                    </div>

                    {{-- Latitude --}}
                    <div class="form-group">
                        <label for="latitude">Latitude</label>
                        <input
                            type="number"
                            step="any"
                            id="latitude"
                            name="latitude"
                            value="{{ old('latitude', $sekolah->latitude) }}"
                            required
                        >
                    </div>

                    {{-- Longitude --}}
                    <div class="form-group">
                        <label for="longitude">Longitude</label>
                        <input
                            type="number"
                            step="any"
                            id="longitude"
                            name="longitude"
                            value="{{ old('longitude', $sekolah->longitude) }}"
                            required
                        >
                    </div>

                </div>

                {{-- Tombol --}}
                <div class="edit-actions">

                    <a href="{{ route('dashboard') }}"
                       class="btn-edit btn-back">
                        Kembali
                    </a>

                    <button type="submit" class="btn-edit btn-save">
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>

@endsection