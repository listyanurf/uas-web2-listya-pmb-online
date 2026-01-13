<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Barryvdh\DomPDF\Facade\Pdf;

class KartuUjianController extends Controller
{

public function cetak($id)
{
    $mhs = Mahasiswa::with('prodi')->findOrFail($id);

    // isi QR bisa link detail mahasiswa / kode unik
    $qr = base64_encode(
        QrCode::format('png')
            ->size(150)
            ->generate(route('mahasiswa.detail', $mhs->id))
    );

    $pdf = Pdf::loadView('pdf.kartu-ujian', compact('mhs','qr'))
              ->setPaper('A4', 'portrait');

    return $pdf->stream('kartu-ujian-'.$mhs->nama.'.pdf');
}

public function verifikasi($id)
    {
        $mhs = Mahasiswa::findOrFail($id);
        return view('verifikasi-kartu', compact('mhs'));
    }

}
