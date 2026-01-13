<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    use HasFactory;

    // Menentukan kolom yang boleh diisi secara massal (Level 2)
    protected $fillable = [
        'nama_dosen',
        'nidn'
    ];

    /**
     * Relasi One-to-Many ke Mahasiswa (Level 2)
     * Satu Dosen bisa membimbing banyak Mahasiswa
     */
    public function mahasiswas()
    {
        return $this->hasMany(Mahasiswa::class);
    }
}