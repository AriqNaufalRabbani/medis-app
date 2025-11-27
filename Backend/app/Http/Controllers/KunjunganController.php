<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\Kunjungan;
use Illuminate\Http\Request;

class KunjunganController extends Controller
{
    // 1. Pencarian Pasien berdasarkan No RM
    public function findByRM($no_rm)
    {
        $pasien = Pasien::where('no_rm', $no_rm)->first();

        if (!$pasien) {
            return response()->json([
                'message' => 'No Rekam Medik tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'pasien' => $pasien
        ]);
    }

    // 2. Simpan kunjungan baru
    public function create(Request $request)
    {
        $request->validate([
            'no_rm' => 'required'
        ]);

        $pasien = Pasien::where('no_rm', $request->no_rm)->first();

        if (!$pasien) {
            return response()->json([
                'message' => 'Pasien tidak ditemukan'
            ], 404);
        }

        // Simpan kunjungan
        $kunjungan = Kunjungan::create([
            'pasien_id' => $pasien->id,
            'tanggal_kunjungan' => now(),
            'catatan' => $request->catatan
        ]);

        return response()->json([
            'message' => 'Kunjungan berhasil dibuat',
            'kunjungan' => $kunjungan
        ]);
    }

    // 3. List kunjungan + jumlah kunjungan untuk tabel pasien
    public function listKunjungan()
    {
        $data = Pasien::withCount('kunjungan')->get();

        return response()->json($data);
    }
}
