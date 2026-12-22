Sistem Peminjaman Ruangan & Fasilitas Kampus

Deskripsi
Sistem Peminjaman Ruangan & Fasilitas Kampus merupakan aplikasi berbasis web sederhana yang dirancang untuk memudahkan mahasiswa dalam mengajukan peminjaman ruangan atau fasilitas kampus secara online, serta memudahkan admin dalam mengelola data ruangan dan menyetujui atau menolak pengajuan peminjaman secara terstruktur.

Fitur Sistem
- Login & Logout dengan 2 hak akses (Admin dan Mahasiswa)
- Dashboard Admin dan Mahasiswa
- Penambahan Data Ruangan & Fasilitas (Admin)
- Pengajuan Peminjaman Ruangan & Fasilitas (Mahasiswa)
- Persetujuan (Setuju / Tolak) Pengajuan Peminjaman (Admin)
- Riwayat & Status Peminjaman (Pending, Disetujui, Ditolak)

Teknologi yang Digunakan
- PHP
- Laravel
- SQLite
- HTML
- CSS (Bootstrap 5)

Akun Demo
**Admin:** `admin@kampus.ac.id` / `password`
**Mahasiswa:** `budi@kampus.ac.id` / `password`

Cara Menjalankan
1. Clone repository ini:
   `git clone https://github.com/lirihsalsabila/peminjaman-kampus.git`
2. Masuk ke folder project:
   `cd peminjaman-kampus`
3. Jalankan `composer install`.
4. Salin `.env.example` menjadi `.env`.
5. Jalankan `php artisan key:generate`.
6. Jalankan `php artisan migrate:fresh --seed`.
7. Jalankan `php artisan serve`.
8. Buka browser dan akses `http://127.0.0.1:8000`.

Repository
https://github.com/lirihsalsabila/peminjaman-kampus
