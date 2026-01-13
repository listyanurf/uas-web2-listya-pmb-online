<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Barryvdh\DomPDF\Facade\Pdf;

class PdfController extends Controller
{
    public function kartuUjian($id)
    {
        $mhs = Mahasiswa::with('prodi')->findOrFail($id);

        $pdf = Pdf::loadView('pdf.kartu-ujian', compact('mhs'))
                    ->setPaper('A4', 'portrait');

        return $pdf->stream('Kartu-Ujian-'.$mhs->nama.'.pdf');
    }

public function verifikasi($id)
    {
        $mhs = Mahasiswa::with('prodi')->findOrFail($id);
        return view('verifikasi-kartu', compact('mhs'));
    }
}
