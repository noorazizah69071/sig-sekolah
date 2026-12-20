@extends('layouts.public')

@section('title', 'Rute Sekolah')

@push('styles')
<link rel="stylesheet"
      href="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.css">

<style>
    .rute-toolbar {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: center;
        padding: 12px 16px;
        background: #f3f4f6;
    }

    .rute-toolbar select,
    .rute-toolbar button {
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 14px;
    }

    .rute-toolbar button {
        background: #1e3a8a;
        color: white;
        cursor: pointer;
    }

    #peta-rute {
        flex: 1;
        min-height: 400px;
        width: 100%;
    }

    #pesan-rute {
        padding: 8px 16px;
        font-size: 14px;
        background: #fff;
    }
</style>
@endpush

@section('content')

<div class="toolbar">
    <strong>Rute Sekolah</strong>
    <span>Pilih sekolah asal dan tujuan untuk melihat jalur perjalanan.</span>
</div>

<div class="rute-toolbar">
    <label for="asal">Sekolah Asal:</label>
    <select id="asal">
        <option value="">Memuat sekolah...</option>
    </select>

    <label for="tujuan">Sekolah Tujuan:</label>
    <select id="tujuan">
        <option value="">Memuat sekolah...</option>
    </select>

    <button type="button" id="cari-rute">
        Cari Rute
    </button>
</div>

<div id="pesan-rute">
    Silakan pilih sekolah asal dan tujuan.
</div>

<div id="peta-rute"></div>

@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.js"></script>

<script>
document.addEventListener('DOMContentLoaded', async function () {

    const peta = Peta.buat('peta-rute', 12);

    const pilihanAsal = document.getElementById('asal');
    const pilihanTujuan = document.getElementById('tujuan');
    const tombol = document.getElementById('cari-rute');
    const pesan = document.getElementById('pesan-rute');

    let sekolahList = [];
    let kontrolRute = null;

    // Memuat data sekolah
    try {
        sekolahList = await Peta.ambilSekolah();

        pilihanAsal.innerHTML =
            '<option value="">Pilih sekolah asal</option>';

        pilihanTujuan.innerHTML =
            '<option value="">Pilih sekolah tujuan</option>';

        sekolahList.forEach((fitur, index) => {

            const nama = fitur.properties.nama;
            const kecamatan = fitur.properties.kecamatan || '';

            const teks = nama + ' - ' + kecamatan;

            pilihanAsal.add(
                new Option(teks, index)
            );

            pilihanTujuan.add(
                new Option(teks, index)
            );
        });

        pesan.textContent =
            sekolahList.length + ' sekolah berhasil dimuat.';

    } catch (error) {
        console.error(error);
        pesan.textContent = 'Gagal memuat data sekolah.';
        return;
    }

    // Mencari rute
    tombol.addEventListener('click', function () {

        const asalIndex = pilihanAsal.value;
        const tujuanIndex = pilihanTujuan.value;

        if (asalIndex === '' || tujuanIndex === '') {
            pesan.textContent =
                'Silakan pilih sekolah asal dan tujuan.';
            return;
        }

        if (asalIndex === tujuanIndex) {
            pesan.textContent =
                'Sekolah asal dan tujuan tidak boleh sama.';
            return;
        }

        const asal = sekolahList[asalIndex];
        const tujuan = sekolahList[tujuanIndex];

        const titikAsal = Peta.latlng(asal);
        const titikTujuan = Peta.latlng(tujuan);

        // Hapus rute sebelumnya
        if (kontrolRute) {
            peta.removeControl(kontrolRute);
        }

        pesan.textContent = 'Sedang mencari rute...';

        // Membuat rute perjalanan
        kontrolRute = L.Routing.control({

            waypoints: [
                L.latLng(titikAsal[0], titikAsal[1]),
                L.latLng(titikTujuan[0], titikTujuan[1])
            ],

            routeWhileDragging: false,
            addWaypoints: false,
            draggableWaypoints: false,
            show: true,

            lineOptions: {
                styles: [
                    {
                        color: '#2563eb',
                        opacity: 0.8,
                        weight: 6
                    }
                ]
            },

            router: L.Routing.osrmv1({
                serviceUrl: 'https://router.project-osrm.org/route/v1'
            }),

            createMarker: function () {
                return null;
            }

        }).addTo(peta);

        kontrolRute.on('routesfound', function (e) {

            const hasil = e.routes[0];

            const jarak = (hasil.summary.totalDistance / 1000)
                .toFixed(2);

            const waktu = Math.round(
                hasil.summary.totalTime / 60
            );

            pesan.textContent =
                'Jarak rute: ' + jarak +
                ' km | Perkiraan waktu: ' + waktu +
                ' menit.';
        });

        kontrolRute.on('routingerror', function () {
            pesan.textContent =
                'Rute gagal ditemukan. Periksa koneksi internet dan coba lagi.';
        });
    });

});
</script>
@endpush