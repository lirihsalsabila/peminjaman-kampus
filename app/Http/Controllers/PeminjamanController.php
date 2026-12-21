<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Ruangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    public function dashboard()
    {
        $ruangans = Ruangan::all();

        // Jika admin tampilkan semua, jika mahasiswa tampilkan miliknya saja
        if (Auth::user()->role === 'admin') {
            $peminjamans = Peminjaman::with(['user', 'ruangan'])->latest()->get();
        } else {
            $peminjamans = Peminjaman::with('ruangan')
                ->where('user_id', Auth::id())
                ->latest()
                ->get();
        }

        return view('dashboard', compact('ruangans', 'peminjamans'));
    }

    // Tambah Ruangan (Admin)
    public function storeRuangan(Request $request)
    {
        $request->validate([
            'nama_ruangan' => 'required',
            'jenis' => 'required',
        ]);

        Ruangan::create($request->only('nama_ruangan', 'jenis', 'kapasitas'));
        return back()->with('success', 'Ruangan/Fasilitas berhasil ditambahkan.');
    }

    // Ajukan Peminjaman (Mahasiswa)
    public function storePeminjaman(Request $request)
    {
        $request->validate([
            'ruangan_id' => 'required',
            'tanggal_pinjam' => 'required|date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
            'keperluan' => 'required',
        ]);

        Peminjaman::create([
            'user_id' => Auth::id(),
            'ruangan_id' => $request->ruangan_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'keperluan' => $request->keperluan,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Pengajuan peminjaman berhasil dikirim!');
    }

    // Ubah Status Setuju/Tolak (Admin)
    public function updateStatus($id, $status)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update(['status' => $status]);

        return back()->with('success', "Status berhasil diubah menjadi $status.");
    }
}