<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title') - SIG Sekolah</title>

    <link rel="stylesheet"
          href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 text-gray-800">

    <nav class="bg-blue-800 text-white">
        <div class="max-w-6xl mx-auto px-4 py-3 flex gap-6 items-center">

            <span class="font-bold">SIG Sekolah</span>

            <a href="{{ url('/') }}">
                Peta Publik
            </a>

            @auth

                {{-- Menu khusus Dinas --}}
                @if (auth()->user()->role === 'dinas')
                    <a href="{{ route('dinas.sekolah.index') }}">
                        Data Sekolah
                    </a>
                @endif

                {{-- Menu Dashboard --}}
                <a href="{{ route('dashboard') }}">
                    Dashboard
                </a>
                @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.users.index') }}">Pengguna</a>
                @endif
                {{-- Tombol Logout --}}
                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit">
                        Logout
                    </button>
                </form>

            @endauth

        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 py-6">

        {{-- Pesan berhasil --}}
        @if (session('success'))
            <div class="mb-4 p-3 rounded bg-green-100 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        {{-- Pesan kesalahan validasi --}}
        @if ($errors->any())
            <div class="mb-4 p-3 rounded bg-red-100 text-red-800">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')

    </main>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    @stack('scripts')

</body>
</html>