<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Prodi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Data Prodi (Level 2)
        $prodis = ['Teknik Informatika', 'Sistem Informasi', 'Manajemen Akuntansi'];
        foreach ($prodis as $p) {
            Prodi::create(['nama_prodi' => $p]);
        }

        // 2. Buat Akun Admin (Level 4)
        User::create([
            'name' => 'Administrator PMB',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password123'), // Password untuk login
            'role' => 'admin',
        ]);

        // 3. Buat Contoh Akun Mahasiswa (Opsional)
        User::create([
            'name' => 'Ridho',
            'email' => 'ridho@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'mahasiswa',
        ]);
    }
}