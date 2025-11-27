<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class PasienController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nik' => 'required',
            // 'tanggal_lahir' => 'required|date',
            // 'alamat' => 'required',
            // 'jenis_kelamin' => 'required',
            // 'email' => 'nullable|email',
        ]);

        // Generate RM otomatis
        $last = Pasien::latest('id')->first();
        $nextNumber = $last ? $last->id + 1 : 1;
        $no_rm = 'RM' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        $pasien = Pasien::create([
            'no_rm' => $no_rm,
            'nama' => $request->nama,
            'nik' => $request->nik,
            // 'tanggal_lahir' => $request->tanggal_lahir,
            'alamat' => $request->alamat,
            // 'jenis_kelamin' => $request->jenis_kelamin,
            // 'no_hp' => $request->no_hp,
            // 'email' => $request->email ? Crypt::encryptString($request->email) : null,
        ]);

        return response()->json([
            'message' => 'Pasien berhasil didaftarkan',
            'pasien' => $pasien
        ]);
    }
}
