@extends('layouts.public')

@section('title', 'Wilayah Sekolah')

@push('styles')
<style>
    .judul-wilayah {
        padding: 12px 16px;
        background: #f3f4f6;
        border-bottom: 1px solid #d1d5db;
        font-size: 14px;
    }

    #peta-wilayah {
        flex: 1;
        min-height: 400px;
        width: 100%;
    }

    .legenda-wilayah {
        position: absolute;
        z-index: 1000;
        bottom: 25px;
        right: 15px;
        background: white;
        padding: 12px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,.2);
        font-size: 13px;
    }

    .warna-legenda {
        display: inline-block;
        width: 13px;
        height: 13px;
        margin-right: 6px;
        border-radius: 3px;
    }
</style>
@endpush

@section('content')

<div class="judul-wilayah">
    <strong>Wilayah Persebaran Sekolah</strong>
    <span> - Batas wilayah berdasarkan sebaran lokasi sekolah per kecamatan.</span>
    <span id="jumlah-wilayah" style="margin-left: 10px;">
        Memuat data...
    </span>
</div>

<div id="peta-wilayah"></div>

<div class="legenda-wilayah">
    <strong>Legenda Wilayah</strong><br>
    <span class="warna-legenda" style="background:#2563eb;"></span>
    Banjarmasin Utara<br>
    <span class="warna-legenda" style="background:#16a34a;"></span>
    Banjarmasin Timur<br>
    <span class="warna-legenda" style="background:#eab308;"></span>
    Banjarmasin Tengah<br>
    <span class="warna-legenda" style="background:#dc2626;"></span>
    Banjarmasin Selatan<br>
    <span class="warna-legenda" style="background:#9333ea;"></span>
    Banjarmasin Barat
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', async function () {

    const peta = Peta.buat('peta-wilayah', 12);

    const warna = {
        'Banjarmasin Utara': '#2563eb',
        'Banjarmasin Timur': '#16a34a',
        'Banjarmasin Tengah': '#eab308',
        'Banjarmasin Selatan': '#dc2626',
        'Banjarmasin Barat': '#9333ea'
    };

    // Menghitung convex hull
    function convexHull(titik) {
        const unik = [...new Map(
            titik.map(p => [`${p[0]},${p[1]}`, p])
        ).values()];

        if (unik.length < 3) return [];

        unik.sort((a, b) =>
            a[1] === b[1] ? a[0] - b[0] : a[1] - b[1]
        );

        function silang(o, a, b) {
            return (a[1] - o[1]) * (b[0] - o[0]) -
                   (a[0] - o[0]) * (b[1] - o[1]);
        }

        const bawah = [];

        for (const p of unik) {
            while (
                bawah.length >= 2 &&
                silang(
                    bawah[bawah.length - 2],
                    bawah[bawah.length - 1],
                    p
                ) <= 0
            ) {
                bawah.pop();
            }

            bawah.push(p);
        }

        const atas = [];

        for (let i = unik.length - 1; i >= 0; i--) {
            const p = unik[i];

            while (
                atas.length >= 2 &&
                silang(
                    atas[atas.length - 2],
                    atas[atas.length - 1],
                    p
                ) <= 0
            ) {
                atas.pop();
            }

            atas.push(p);
        }

        bawah.pop();
        atas.pop();

        return bawah.concat(atas);
    }

    try {
        const sekolah = await Peta.ambilSekolah();

        // Mengelompokkan sekolah berdasarkan kecamatan
        const kelompok = {};

        sekolah.forEach(fitur => {
            const kecamatan = fitur.properties.kecamatan;
            const koordinat = Peta.latlng(fitur);

            if (!kecamatan) return;

            if (!kelompok[kecamatan]) {
                kelompok[kecamatan] = [];
            }

            kelompok[kecamatan].push(koordinat);
        });

        const semuaLayer = [];

        // Membuat poligon setiap kecamatan
        Object.entries(kelompok).forEach(([nama, titik]) => {

            const hull = convexHull(titik);
            const warnaArea = warna[nama] || '#64748b';

            if (hull.length >= 3) {
                const poligon = L.polygon(hull, {
                    color: warnaArea,
                    weight: 2,
                    fillColor: warnaArea,
                    fillOpacity: 0.25
                }).addTo(peta);

                poligon.bindPopup(`
                    <strong>${Peta.esc(nama)}</strong><br>
                    Jumlah sekolah: ${titik.length}
                `);

                semuaLayer.push(poligon);
            }
        });

        document.getElementById('jumlah-wilayah').textContent =
            Object.keys(kelompok).length + ' kecamatan';

        if (semuaLayer.length > 0) {
            const gabungan = L.featureGroup(semuaLayer);
            peta.fitBounds(gabungan.getBounds(), {
                padding: [20, 20]
            });
        }

    } catch (error) {
        console.error(error);

        document.getElementById('jumlah-wilayah').textContent =
            'Gagal memuat data sekolah.';
    }
});
</script>
@endpush