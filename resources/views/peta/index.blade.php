@extends('layouts.public')

@section('title', 'Peta Sekolah')

@section('content')
    <div class="toolbar">
        <label for="filterJenjang">Filter Jenjang:</label>

        <select id="filterJenjang">
            <option value="">Semua Jenjang</option>
            <option value="SD">SD</option>
            <option value="SMP">SMP</option>
            <option value="SMA">SMA</option>
            <option value="SMK">SMK</option>
        </select>

        <span id="jumlahSekolah">Memuat data sekolah...</span>
    </div>

    <div id="peta" class="peta"></div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', async function () {
        const map = Peta.buat('peta');

        // Menggunakan featureGroup agar getBounds() dapat digunakan
        const sekolahLayer = L.featureGroup().addTo(map);

        const filterJenjang = document.getElementById('filterJenjang');
        const jumlahSekolah = document.getElementById('jumlahSekolah');

        async function tampilkanSekolah() {
            try {
                sekolahLayer.clearLayers();

                const jenjang = filterJenjang.value;
                const data = await Peta.ambilSekolah(jenjang);

                jumlahSekolah.textContent = `${data.length} sekolah`;

                data.forEach(function (fitur) {
                    const marker = L.marker(Peta.latlng(fitur));

                    marker.bindPopup(Peta.popup(fitur));
                    sekolahLayer.addLayer(marker);
                });

                if (data.length > 0) {
                    map.fitBounds(sekolahLayer.getBounds(), {
                        padding: [30, 30]
                    });
                }
            } catch (error) {
                jumlahSekolah.textContent = 'Gagal memuat data';
                console.error('Gagal memuat data sekolah:', error);
            }
        }

        filterJenjang.addEventListener('change', tampilkanSekolah);

        await tampilkanSekolah();
    });
</script>
@endpush