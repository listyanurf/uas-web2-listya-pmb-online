<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    // Tambahkan kolom baru di sini agar bisa disimpan
    protected $fillable = [
        'user_id', 
        'prodi_id', 
        'nik', 
        'nama', 
        'angkatan', 
        'foto', 
        'berkas_ijazah', // Kolom baru
        'status',        // Kolom baru
        'nomor_ujian'    // Kolom baru
    ];

    public function user() {
    return $this->belongsTo(User::class);
}

    public function prodi() {
        return $this->belongsTo(Prodi::class);
    }

    public function dosen(){
    return $this->belongsTo(Dosen::class);
}

}