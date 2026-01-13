<?php

namespace App\Exports;

use App\Models\Mahasiswa;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MahasiswaExport implements FromCollection, WithHeadings
{
    public function collection()
{
    return Mahasiswa::select(
        'nama','nik','angkatan','status','prodi_id'
    )->get();
}

public function headings(): array
{
    return [
        'Nama',
        'NIK',
        'Angkatan',
        'Status',
        'Prodi ID'
    ];
}

}
