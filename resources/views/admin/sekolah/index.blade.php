@extends('layouts.app')

@section('title', 'Data Sekolah')

@section('content')
<div class="bg-white rounded-lg shadow p-6">

    <div class="flex justify-between items-center mb-5">
        <h1 class="text-2xl font-bold">Data Sekolah</h1>

        <a href="{{ route('dinas.sekolah.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded">
            + Tambah Sekolah
        </a>
    </div>

    <form method="GET" action="{{ route('dinas.sekolah.index') }}"
          class="mb-5 flex gap-2">
        <input type="text" name="q"
               value="{{ request('q') }}"
               placeholder="Cari nama, NPSN, atau kecamatan..."
               class="border rounded px-3 py-2 flex-1">

        <button type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded">
            Cari
        </button>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full border-collapse border">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border p-2">No</th>
                    <th class="border p-2">NPSN</th>
                    <th class="border p-2">Nama Sekolah</th>
                    <th class="border p-2">Jenjang</th>
                    <th class="border p-2">Status</th>
                    <th class="border p-2">Kecamatan</th>
                    <th class="border p-2">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($sekolahs as $sekolah)
                <tr>
                    <td class="border p-2">
                        {{ $loop->iteration + ($sekolahs->currentPage() - 1) * $sekolahs->perPage() }}
                    </td>
                    <td class="border p-2">{{ $sekolah->npsn }}</td>
                    <td class="border p-2">{{ $sekolah->nama }}</td>
                    <td class="border p-2">{{ $sekolah->jenjang }}</td>
                    <td class="border p-2">{{ $sekolah->status }}</td>
                    <td class="border p-2">{{ $sekolah->kecamatan }}</td>
                    <td class="border p-2">
                        <a href="{{ route('sekolah.edit', $sekolah->id) }}"
                           class="text-blue-600">
                            Edit
                        </a>

                        <form action="{{ route('dinas.sekolah.destroy', $sekolah->id) }}"
                              method="POST"
                              class="inline"
                              onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="text-red-600 ml-2">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="border p-4 text-center">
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