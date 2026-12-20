@extends('layouts.app')

@section('title', 'Profil Sekolah')

@section('content')

<div class="max-w-4xl mx-auto">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            {{ $sekolah->nama }}
        </h1>

        <p class="text-gray-600">
            NPSN {{ $sekolah->npsn }}
        </p>
    </div>

    @include('admin.sekolah._tab', ['sekolah' => $sekolah])

    @php
        $teks = [
            'kepala_sekolah' => ['Kepala Sekolah', 'text'],
            'email' => ['Email Sekolah', 'email'],
            'website' => ['Website (diawali https://)', 'url'],
            'tahun_berdiri' => ['Tahun Berdiri', 'number'],
            'jumlah_siswa' => ['Jumlah Siswa', 'number'],
            'jumlah_guru' => ['Jumlah Guru', 'number'],
        ];

        $cls = 'w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none';
    @endphp

    <form method="POST"
          action="{{ route('admin.sekolah.profil.update', $sekolah) }}"
          class="bg-white rounded-xl shadow p-6 grid md:grid-cols-2 gap-6">

        @csrf
        @method('PUT')

        @foreach ($teks as $name => [$label, $type])
            <div>
                <label for="{{ $name }}"
                       class="block font-medium mb-2 text-gray-700">
                    {{ $label }}
                </label>

                <input
                    type="{{ $type }}"
                    id="{{ $name }}"
                    name="{{ $name }}"
                    value="{{ old($name, $profil->$name) }}"
                    class="{{ $cls }}"
                >

                @error($name)
                    <p class="text-red-600 text-sm mt-1">
                        {{ $message }}
                    </p>
                @enderror
            </div>
        @endforeach

        <div>
            <label for="akreditasi"
                   class="block font-medium mb-2 text-gray-700">
                Akreditasi
            </label>

            <select id="akreditasi"
                    name="akreditasi"
                    class="{{ $cls }}">

                <option value="">-- Pilih Akreditasi --</option>

                @foreach (['A', 'B', 'C', 'Belum Terakreditasi'] as $o)
                    <option value="{{ $o }}"
                        @selected(old('akreditasi', $profil->akreditasi) === $o)>
                        {{ $o }}
                    </option>
                @endforeach

            </select>

            @error('akreditasi')
                <p class="text-red-600 text-sm mt-1">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div class="md:col-span-2">
            <label for="deskripsi"
                   class="block font-medium mb-2 text-gray-700">
                Deskripsi Sekolah
            </label>

            <textarea
                id="deskripsi"
                name="deskripsi"
                rows="5"
                class="{{ $cls }}"
            >{{ old('deskripsi', $profil->deskripsi) }}</textarea>

            @error('deskripsi')
                <p class="text-red-600 text-sm mt-1">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div class="md:col-span-2 flex gap-3">
            <button type="submit"
                    class="px-5 py-2 bg-blue-700 hover:bg-blue-800 text-white rounded-lg">
                Simpan Profil
            </button>
        </div>

    </form>

</div>

@endsection