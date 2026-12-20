<?php

namespace App\Http\Controllers;

use App\Models\Sekolah;
use Illuminate\Http\Request;

class PetaController extends Controller
{
    // Menampilkan halaman peta utama
    public function index()
    {
        return view('peta.index');
    }

    // Menampilkan data sekolah dalam format GeoJSON
    public function geojson(Request $request)
    {
        $query = Sekolah::with('profil');

        if ($request->filled('jenjang')) {
            $query->where('jenjang', $request->jenjang);
        }

        $sekolah = $query->get();

        $features = [];

        foreach ($sekolah as $item) {

            // Lewati sekolah yang belum memiliki koordinat
            if (
                $item->latitude === null ||
                $item->latitude === '' ||
                $item->longitude === null ||
                $item->longitude === ''
            ) {
                continue;
            }

            $profil = $item->profil;

            $features[] = [
                'type' => 'Feature',

                'geometry' => [
                    'type' => 'Point',
                    'coordinates' => [
                        (float) $item->longitude,
                        (float) $item->latitude
                    ]
                ],

                'properties' => [
                    'nama' => $item->nama,
                    'npsn' => $item->npsn,
                    'jenjang' => $item->jenjang,
                    'status' => $item->status,
                    'alamat' => $item->alamat,
                    'kecamatan' => $item->kecamatan,
                    'telepon' => $item->telepon,
                    'kepala_sekolah' => $profil?->kepala_sekolah,
                    'akreditasi' => $profil?->akreditasi,
                    'jumlah_siswa' => $profil?->jumlah_siswa,
                    'jumlah_guru' => $profil?->jumlah_guru,
                ]
            ];
        }

        return response()->json([
            'type' => 'FeatureCollection',
            'features' => $features
        ]);
    }

    // Halaman pencarian sekolah
    public function cari()
    {
        return view('peta.cari');
    }

    // Halaman klaster sekolah
    public function klaster()
    {
        return view('peta.klaster');
    }

    // Halaman peta panas
    public function panas()
    {
        return view('peta.panas');
    }

    // Halaman wilayah sekolah
    public function wilayah()
    {
        return view('peta.wilayah');
    }

    // Halaman rute sekolah
    public function rute()
    {
        return view('peta.rute');
    }

    // Halaman cek lokasi dan alamat
    public function alamat()
    {
        return view('peta.alamat');
    }
}