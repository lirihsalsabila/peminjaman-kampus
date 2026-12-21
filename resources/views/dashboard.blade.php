<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Peminjaman Kampus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary mb-4">
        <div class="container">
            <span class="navbar-brand">Sistem Peminjaman Kampus</span>
            <div class="d-flex align-items-center text-white">
                <span class="me-3">{{ Auth::user()->name }} ({{ Auth::user()->role }})</span>
                <form action="/logout" method="POST">
                    @csrf
                    <button class="btn btn-sm btn-light">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="row">
            <!-- Kolom Kiri: Form -->
            <div class="col-md-4 mb-4">
                @if(Auth::user()->role === 'admin')
                    <div class="card shadow-sm">
                        <div class="card-header bg-white fw-bold">Tambah Ruangan / Fasilitas</div>
                        <div class="card-body">
                            <form action="/ruangan" method="POST">
                                @csrf
                                <div class="mb-2">
                                    <label>Nama Ruangan/Alat</label>
                                    <input type="text" name="nama_ruangan" class="form-control" required>
                                </div>
                                <div class="mb-2">
                                    <label>Jenis</label>
                                    <select name="jenis" class="form-select">
                                        <option value="Ruangan">Ruangan</option>
                                        <option value="Laboratorium">Laboratorium</option>
                                        <option value="Fasilitas">Fasilitas / Alat</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label>Kapasitas</label>
                                    <input type="number" name="kapasitas" class="form-control" value="1">
                                </div>
                                <button class="btn btn-primary w-100">Simpan</button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="card shadow-sm">
                        <div class="card-header bg-white fw-bold">Ajukan Peminjaman</div>
                        <div class="card-body">
                            <form action="/peminjaman" method="POST">
                                @csrf
                                <div class="mb-2">
                                    <label>Pilih Ruangan/Fasilitas</label>
                                    <select name="ruangan_id" class="form-select" required>
                                        @foreach($ruangans as $r)
                                            <option value="{{ $r->id }}">{{ $r->nama_ruangan }} ({{ $r->jenis }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-2">
                                    <label>Tanggal Pinjam</label>
                                    <input type="date" name="tanggal_pinjam" class="form-control" required>
                                </div>
                                <div class="row mb-2">
                                    <div class="col">
                                        <label>Jam Mulai</label>
                                        <input type="time" name="jam_mulai" class="form-control" required>
                                    </div>
                                    <div class="col">
                                        <label>Jam Selesai</label>
                                        <input type="time" name="jam_selesai" class="form-control" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label>Keperluan</label>
                                    <textarea name="keperluan" class="form-control" rows="2" required></textarea>
                                </div>
                                <button class="btn btn-primary w-100">Kirim Pengajuan</button>
                            </form>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Kolom Kanan: Tabel Data -->
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-white fw-bold">Daftar Peminjaman</div>
                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    @if(Auth::user()->role === 'admin') <th>Peminjam</th> @endif
                                    <th>Ruangan/Alat</th>
                                    <th>Jadwal</th>
                                    <th>Keperluan</th>
                                    <th>Status</th>
                                    @if(Auth::user()->role === 'admin') <th>Aksi</th> @endif
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($peminjamans as $index => $p)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    @if(Auth::user()->role === 'admin') <td>{{ $p->user->name }}</td> @endif
                                    <td>{{ $p->ruangan->nama_ruangan }}</td>
                                    <td>
                                        {{ $p->tanggal_pinjam }}<br>
                                        <small>{{ $p->jam_mulai }} - {{ $p->jam_selesai }}</small>
                                    </td>
                                    <td>{{ $p->keperluan }}</td>
                                    <td>
                                        @if($p->status == 'pending')
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @elseif($p->status == 'disetujui')
                                            <span class="badge bg-success">Disetujui</span>
                                        @else
                                            <span class="badge bg-danger">Ditolak</span>
                                        @endif
                                    </td>
                                    @if(Auth::user()->role === 'admin')
                                    <td>
                                        @if($p->status == 'pending')
                                            <a href="/peminjaman/{{ $p->id }}/disetujui" class="btn btn-sm btn-success">Setuju</a>
                                            <a href="/peminjaman/{{ $p->id }}/ditolak" class="btn btn-sm btn-danger">Tolak</a>
                                        @else
                                            <small class="text-muted">Selesai</small>
                                        @endif
                                    </td>
                                    @endif
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">Belum ada data peminjaman.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>