@extends('layouts.public')

@section('title', 'Klaster Sekolah')

@section('content')
    <div class="toolbar">
        <strong>Klaster Sekolah</strong>
        <span>Pengelompokan lokasi sekolah berdasarkan kedekatan.</span>
    </div>

    <div id="peta" class="peta"></div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', async function () {

    // Membuat peta
    const map = Peta.buat('peta');

    try {
        // Mengambil data sekolah dari GeoJSON
        const sekolah = await Peta.ambilSekolah();

        // Membuat kelompok marker
        const klaster = L.markerClusterGroup({
            showCoverageOnHover: false,
            spiderfyOnMaxZoom: true,
            disableClusteringAtZoom: 17,
            maxClusterRadius: 60
        });

        // Memasukkan setiap sekolah ke kelompok marker
        sekolah.forEach(function (fitur) {

            // Mengambil koordinat sekolah
            const posisi = Peta.latlng(fitur);

            // Membuat marker
            const marker = L.marker(posisi);

            // Menambahkan popup informasi sekolah
            marker.bindPopup(Peta.popup(fitur));

            // Memasukkan marker ke klaster
            klaster.addLayer(marker);
        });

        // Menambahkan klaster ke peta
        map.addLayer(klaster);

        // Menyesuaikan tampilan peta dengan lokasi sekolah
        if (klaster.getLayers().length > 0) {
            map.fitBounds(klaster.getBounds(), {
                padding: [30, 30]
            });
        }

    } catch (error) {
        console.error('Gagal memuat data klaster:', error);
        alert('Data sekolah gagal dimuat. Periksa koneksi dan endpoint GeoJSON.');
    }

});
</script>
@endpush