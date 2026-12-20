@extends('layouts.app')

@section('title', 'Data Sekolah')

@section('content')
<div class="bg-white rounded-xl shadow-md p-6">

    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Data Sekolah
            </h1>
            <p class="text-gray-500 mt-1">
                Kelola data sekolah yang terdaftar dalam sistem SIG Sekolah.
            </p>
        </div>

        <a href="{{ route('dinas.sekolah.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
            + Tambah Sekolah
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded-lg mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('dinas.sekolah.index') }}" method="GET"
          class="flex gap-2 mb-5">
        <input
            type="text"
            name="q"
            value="{{ request('q') }}"
            placeholder="Cari nama, NPSN, atau kecamatan..."
            class="border border-gray-300 rounded-lg px-4 py-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-500">

        <button type="submit"
                class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700">
            Cari
        </button>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full border-collapse text-sm">
            <thead class="bg-blue-800 text-white">
                <tr>
                    <th class="border p-3">No</th>
                    <th class="border p-3">NPSN</th>
                    <th class="border p-3">Nama Sekolah</th>
                    <th class="border p-3">Jenjang</th>
                    <th class="border p-3">Status</th>
                    <th class="border p-3">Kecamatan</th>
                    <th class="border p-3">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($sekolahs as $sekolah)
                    <tr class="hover:bg-gray-50">
                        <td class="border p-3 text-center">
                            {{ $sekolahs->firstItem() + $loop->index }}
                        </td>

                        <td class="border p-3">
                            {{ $sekolah->npsn }}
                        </td>

                        <td class="border p-3">
                            {{ $sekolah->nama }}
                        </td>

                        <td class="border p-3 text-center">
                            {{ $sekolah->jenjang }}
                        </td>

                        <td class="border p-3 text-center">
                            {{ $sekolah->status }}
                        </td>

                        <td class="border p-3">
                            {{ $sekolah->kecamatan }}
                        </td>

                        <td class="border p-3">
                            <div class="flex gap-2 justify-center">
                                <a href="{{ route('sekolah.edit', $sekolah->id) }}"
                                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">
                                    Edit
                                </a>

                                <form action="{{ route('dinas.sekolah.destroy', $sekolah->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus data sekolah ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="border p-5 text-center text-gray-500">
                            Belum ada data sekolah.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5">
        {{ $sekolahs->links() }}
    </div>

</div>
@endsection