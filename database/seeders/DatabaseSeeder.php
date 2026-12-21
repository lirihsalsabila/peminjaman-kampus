<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Ruangan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin
        User::create([
            'name' => 'Admin Kampus',
            'email' => 'admin@kampus.ac.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Akun Mahasiswa
        User::create([
            'name' => 'Lirih Mahasiswa',
            'email' => 'lirih@kampus.ac.id',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
        ]);

        // Data Ruangan & Fasilitas Awal
        Ruangan::create(['nama_ruangan' => 'Ruang Kelas 101', 'jenis' => 'Ruangan', 'kapasitas' => 40]);
        Ruangan::create(['nama_ruangan' => 'Lab Komputer 1', 'jenis' => 'Laboratorium', 'kapasitas' => 30]);
        Ruangan::create(['nama_ruangan' => 'Proyektor Epson 01', 'jenis' => 'Fasilitas', 'kapasitas' => 1]);
    }
}