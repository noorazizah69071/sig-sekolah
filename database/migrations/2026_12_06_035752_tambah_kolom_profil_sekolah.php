<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profil_sekolahs', function (Blueprint $table) {
            if (!Schema::hasColumn('profil_sekolahs', 'kepala_sekolah')) {
                $table->string('kepala_sekolah')->nullable();
            }

            if (!Schema::hasColumn('profil_sekolahs', 'email')) {
                $table->string('email')->nullable();
            }

            if (!Schema::hasColumn('profil_sekolahs', 'website')) {
                $table->string('website')->nullable();
            }

            if (!Schema::hasColumn('profil_sekolahs', 'tahun_berdiri')) {
                $table->unsignedSmallInteger('tahun_berdiri')->nullable();
            }

            if (!Schema::hasColumn('profil_sekolahs', 'akreditasi')) {
                $table->string('akreditasi')->nullable();
            }

            if (!Schema::hasColumn('profil_sekolahs', 'jumlah_siswa')) {
                $table->unsignedInteger('jumlah_siswa')->nullable();
            }

            if (!Schema::hasColumn('profil_sekolahs', 'jumlah_guru')) {
                $table->unsignedInteger('jumlah_guru')->nullable();
            }

            if (!Schema::hasColumn('profil_sekolahs', 'deskripsi')) {
                $table->text('deskripsi')->nullable();
            }
        });
    }

    public function down(): void
    {
        // Tidak menghapus kolom agar data tetap aman.
    }
};