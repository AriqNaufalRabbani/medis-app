<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class Pasien extends Model
{
    protected $fillable = [
        'no_rm',
        'nama',
        'nik',
        'tanggal_lahir',
        'alamat',
        'jenis_kelamin',
        'no_hp',
        'email',
    ];

    public function kunjungan()
    {
        return $this->hasMany(Kunjungan::class);
    }

    public function getNikAttribute($value)
    {
        try {
            return Crypt::decryptString($value);
        } catch (\Exception $e) {
            return $value; // kalau gagal decrypt, tampilkan apa adanya
        }
    }
}
