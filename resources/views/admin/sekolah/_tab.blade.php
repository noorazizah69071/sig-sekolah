@php
    $aktif = 'border-blue-700 text-blue-700 font-semibold';
    $biasa = 'border-transparent text-gray-600 hover:text-blue-700';
@endphp

<div class="mb-6 border-b border-gray-200 flex gap-6">

    <a href="{{ route('sekolah.edit', $sekolah) }}"
       class="pb-3 border-b-2 {{ request()->routeIs('sekolah.edit') ? $aktif : $biasa }}">
        Data Sekolah
    </a>

    <a href="{{ route('admin.sekolah.profil.edit', $sekolah) }}"
       class="pb-3 border-b-2 {{ request()->routeIs('sekolah.profil.edit') ? $aktif : $biasa }}">
        Profil Sekolah
    </a>

</div>