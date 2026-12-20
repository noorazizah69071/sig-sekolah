<div class="space-y-4">

    <div>
        <label class="block mb-1 font-medium">Nama</label>
        <input type="text" name="name"
            value="{{ old('name', $user->name) }}"
            class="w-full border rounded px-3 py-2" required>
    </div>

    <div>
        <label class="block mb-1 font-medium">Email</label>
        <input type="email" name="email"
            value="{{ old('email', $user->email) }}"
            class="w-full border rounded px-3 py-2" required>
    </div>

    <div>
        <label class="block mb-1 font-medium">Password</label>
        <input type="password" name="password"
            class="w-full border rounded px-3 py-2"
            {{ $user->exists ? '' : 'required' }}>
        @if ($user->exists)
            <small>Kosongkan jika tidak ingin mengganti password.</small>
        @endif
    </div>

    <div>
        <label class="block mb-1 font-medium">Konfirmasi Password</label>
        <input type="password" name="password_confirmation"
            class="w-full border rounded px-3 py-2"
            {{ $user->exists ? '' : 'required' }}>
    </div>

    <div>
        <label class="block mb-1 font-medium">Role</label>
        <select name="role" class="w-full border rounded px-3 py-2" required>
            <option value="">Pilih Role</option>
            <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
            <option value="dinas" @selected(old('role', $user->role) === 'dinas')>Dinas Pendidikan</option>
            <option value="sekolah" @selected(old('role', $user->role) === 'sekolah')>Sekolah</option>
        </select>
    </div>

    <div>
        <label class="block mb-1 font-medium">Sekolah</label>
        <select name="sekolah_id" class="w-full border rounded px-3 py-2">
            <option value="">Tidak terikat sekolah</option>
            @foreach ($sekolahs as $sekolah)
                <option value="{{ $sekolah->id }}"
                    @selected((string) old('sekolah_id', $user->sekolah_id) === (string) $sekolah->id)>
                    {{ $sekolah->nama }}
                </option>
            @endforeach
        </select>
    </div>

    <button type="submit"
        class="bg-blue-700 text-white px-4 py-2 rounded">
        Simpan
    </button>

    <a href="{{ route('admin.users.index') }}"
        class="ml-2 text-gray-600">Kembali</a>

</div>