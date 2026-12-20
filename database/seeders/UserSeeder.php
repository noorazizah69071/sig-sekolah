<?php

namespace Database\Seeders;

use App\Models\Sekolah;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $sekolahs = Sekolah::orderBy('id')->take(2)->get();

        $akun = [
            [
                'name' => 'Admin Sistem',
                'email' => 'admin@sig.test',
                'role' => User::ROLE_ADMIN,
                'sekolah_id' => null,
            ],
            [
                'name' => 'Dinas Pendidikan',
                'email' => 'dinas@sig.test',
                'role' => User::ROLE_DINAS,
                'sekolah_id' => null,
            ],
            [
                'name' => 'Operator Sekolah 1',
                'email' => 'sekolah1@sig.test',
                'role' => User::ROLE_SEKOLAH,
                'sekolah_id' => $sekolahs->get(0)?->id,
            ],
            [
                'name' => 'Operator Sekolah 2',
                'email' => 'sekolah2@sig.test',
                'role' => User::ROLE_SEKOLAH,
                'sekolah_id' => $sekolahs->get(1)?->id,
            ],
        ];

        foreach ($akun as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => 'password123',
                    'role' => $data['role'],
                    'sekolah_id' => $data['sekolah_id'],
                ]
            );
        }
    }
}