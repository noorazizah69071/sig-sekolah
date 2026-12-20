@extends('layouts.public')

@section('title', 'Cek Lokasi dan Alamat')

@section('content')

<div class="toolbar">
    <strong>Cek Lokasi Sekolah dan Alamat</strong>

    <button type="button" id="btnLokasi">
        Gunakan Lokasi Saya
    </button>

    <button type="button" id="btnPusat">
        Kembali ke Banjarmasin
    </button>
</div>

<div style="padding: 12px 16px; background: #fff;">
    <div id="statusLokasi" style="margin-bottom: 8px;">
        Klik tombol Gunakan Lokasi Saya untuk mengetahui lokasi Anda.
    </div>

    <div>
        <strong>Koordinat:</strong>
        <span id="koordinat">Belum tersedia</span>
    </div>

    <div style="margin-top: 6px;">
        <strong>Alamat:</strong>
        <span id="alamat">Belum tersedia</span>
    </div>
</div>

<div id="petaAlamat" class="peta"></div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Membuat peta
    const peta = L.map('petaAlamat').setView(
        [-3.3194, 114.5908],
        13
    );

    // Menampilkan peta OpenStreetMap
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(peta);

    let penanda = null;

    const status = document.getElementById('statusLokasi');
    const koordinat = document.getElementById('koordinat');
    const alamat = document.getElementById('alamat');

    // Fungsi mencari alamat berdasarkan koordinat
    async function cariAlamat(lat, lng) {

        alamat.textContent = 'Sedang mencari alamat...';

        try {
            const url =
                'https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat='
                + encodeURIComponent(lat)
                + '&lon='
                + encodeURIComponent(lng);

            const respon = await fetch(url, {
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!respon.ok) {
                throw new Error('Gagal mengambil alamat');
            }

            const data = await respon.json();

            alamat.textContent =
                data.display_name || 'Alamat tidak ditemukan';

        } catch (error) {
            alamat.textContent =
                'Alamat tidak dapat ditemukan. Periksa koneksi internet.';
        }
    }

    // Fungsi menampilkan lokasi di peta
    function tampilkanLokasi(lat, lng) {

        if (penanda) {
            peta.removeLayer(penanda);
        }

        penanda = L.marker([lat, lng])
            .addTo(peta)
            .bindPopup('<strong>Lokasi Anda</strong>')
            .openPopup();

        peta.setView([lat, lng], 17);

        koordinat.textContent =
            lat.toFixed(7) + ', ' + lng.toFixed(7);

        cariAlamat(lat, lng);
    }

    // Tombol menggunakan lokasi perangkat
    document.getElementById('btnLokasi')
        .addEventListener('click', function () {

            if (!navigator.geolocation) {
                status.textContent =
                    'Browser tidak mendukung fitur lokasi.';
                return;
            }

            status.textContent =
                'Sedang mengambil lokasi perangkat...';

            navigator.geolocation.getCurrentPosition(

                function (posisi) {

                    const lat = posisi.coords.latitude;
                    const lng = posisi.coords.longitude;

                    tampilkanLokasi(lat, lng);

                    status.textContent =
                        'Lokasi berhasil ditemukan.';
                },

                function (error) {

                    if (error.code === 1) {
                        status.textContent =
                            'Izin lokasi ditolak. Izinkan akses lokasi pada browser.';
                    } else if (error.code === 2) {
                        status.textContent =
                            'Lokasi perangkat tidak tersedia.';
                    } else {
                        status.textContent =
                            'Waktu pengambilan lokasi habis. Coba lagi.';
                    }
                },

                {
                    enableHighAccuracy: true,
                    timeout: 15000,
                    maximumAge: 0
                }
            );
        });

    // Tombol kembali ke Banjarmasin
    document.getElementById('btnPusat')
        .addEventListener('click', function () {

            peta.setView([-3.3194, 114.5908], 13);

            status.textContent =
                'Peta kembali ke pusat Kota Banjarmasin.';
        });

});
</script>
@endpush