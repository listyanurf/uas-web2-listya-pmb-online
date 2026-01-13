<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;

class VerifikasiController extends Controller
{
    public function verifikasi($id)
    {
        $mhs = Mahasiswa::with('prodi')->find($id);

        if (!$mhs) {
            return view('verifikasi-kartu', [
                'status' => 'invalid',
                'mhs' => null
            ]);
        }

        return view('verifikasi-kartu', [
            'status' => 'valid',
            'mhs' => $mhs
        ]);
    }
}
