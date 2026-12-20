<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Sekolah extends Model
{
    use HasFactory;

    protected $table = 'sekolahs';

    protected $fillable = [
        'npsn',
        'nama',
        'jenjang',
        'status',
        'alamat',
        'kecamatan',
        'telepon',
        'latitude',
        'longitude',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    // Relasi profil sekolah
    public function profil(): HasOne
    {
        return $this->hasOne(ProfilSekolah::class, 'sekolah_id');
    }

    // Alias relasi profil sekolah
    public function profilSekolah(): HasOne
    {
        return $this->profil();
    }

    // Relasi pengguna sekolah
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'sekolah_id');
    }
}