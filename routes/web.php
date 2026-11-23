<?php

use App\Http\Controllers\BukuController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard utama: pengalihan otomatis berdasarkan role
Route::middleware(['auth'])->get('/dashboard', function () {
    $user = auth()->user();

    if ($user->hasRole('admin')) {
        return redirect()->route('admin.dashboard');
    }

    if ($user->hasRole('petugas')) {
        return redirect()->route('petugas.dashboard');
    }

    if ($user->hasRole('siswa')) {
        return redirect()->route('siswa.dashboard');
    }

    abort(403, 'Anda tidak memiliki role yang valid.');
})->name('dashboard');

// Dashboard Admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        $totalBuku = Buku::count();
        $totalPengguna = User::count();
        $totalPeminjaman = Peminjaman::count();
        $peminjamanAktif = Peminjaman::where(function ($q) {
            $q->whereNull('tanggal_kembali')->orWhere('status', 'dipinjam');
        })->count();

        return view('admin.dashboard', compact('totalBuku', 'totalPengguna', 'totalPeminjaman', 'peminjamanAktif'));
    })->name('admin.dashboard');
});

// Dashboard Petugas
Route::middleware(['auth', 'role:petugas'])->group(function () {
    Route::get('/petugas/dashboard', function () {
        $totalBuku = Buku::count();
        $totalPeminjaman = Peminjaman::count();
        $peminjamanAktif = Peminjaman::where(function ($q) {
            $q->whereNull('tanggal_kembali')->orWhere('status', 'dipinjam');
        })->count();
        $menungguPersetujuan = Peminjaman::where('status', 'menunggu')->count();

        return view('petugas.dashboard', compact('totalBuku', 'totalPeminjaman', 'peminjamanAktif', 'menungguPersetujuan'));
    })->name('petugas.dashboard');
});

// Dashboard Siswa
Route::middleware(['auth', 'role:siswa'])->group(function () {
    Route::get('/siswa/dashboard', function () {
        $user = auth()->user();
        $anggota = $user->anggota;
        $totalPinjamSaya = $anggota ? Peminjaman::where('anggota_id', $anggota->id)->count() : 0;
        $sedangPinjamSaya = $anggota ? Peminjaman::where('anggota_id', $anggota->id)
            ->where(function ($q) {
                $q->whereNull('tanggal_kembali')->orWhere('status', 'dipinjam');
            })->count() : 0;
        $menungguSaya = $anggota ? Peminjaman::where('anggota_id', $anggota->id)->where('status', 'menunggu')->count() : 0;

        return view('siswa.dashboard', compact('totalPinjamSaya', 'sedangPinjamSaya', 'menungguSaya'));
    })->name('siswa.dashboard');
});

// Manajemen Data Pengguna & Penetapan Role (Khusus Admin)
Route::middleware(['auth', 'permission:kelola-data-pengguna'])->group(function () {
    Route::resource('users', UserController::class);
    Route::resource('pengguna', UserController::class);
});

// Manajemen Data Buku
Route::middleware(['auth'])->group(function () {
    // Pencarian buku aman dengan parameter binding (Soal 2b)
    Route::get('/buku-cari', [BukuController::class, 'cari'])->name('buku.cari');

    // Form Tambah Buku (Gate kelola-buku menggantikan pemeriksaan role/permission sebelumnya)
    Route::get('/buku/create', [BukuController::class, 'create'])
        ->middleware('can:kelola-buku')
        ->name('buku.create');

    Route::post('/buku', [BukuController::class, 'store'])
        ->middleware('can:kelola-buku')
        ->name('buku.store');

    // Daftar Buku
    Route::get('/buku', [BukuController::class, 'index'])
        ->middleware('permission:lihat-daftar-buku')
        ->name('buku.index');

    // Detail Buku
    Route::get('/buku/{id}', [BukuController::class, 'show'])
        ->middleware('permission:lihat-daftar-buku')
        ->name('buku.show');

    // Edit Buku (Gate kelola-buku)
    Route::get('/buku/{id}/edit', [BukuController::class, 'edit'])
        ->middleware('can:kelola-buku')
        ->name('buku.edit');

    Route::put('/buku/{id}', [BukuController::class, 'update'])
        ->middleware('can:kelola-buku')
        ->name('buku.update');

    // Hapus Buku (Gate kelola-buku)
    Route::delete('/buku/{id}', [BukuController::class, 'destroy'])
        ->middleware('can:kelola-buku')
        ->name('buku.destroy');
});

// Peminjaman & Pengembalian Buku
Route::middleware(['auth'])->group(function () {
    // Pengembalian buku khusus Admin & Petugas
    Route::get('/pengembalian', [PeminjamanController::class, 'pengembalianIndex'])
        ->middleware('permission:kelola-pengembalian')
        ->name('pengembalian.index');

    // Daftar Peminjaman (Admin & Petugas: semua; Siswa: riwayat & status sendiri)
    Route::get('/peminjaman', [PeminjamanController::class, 'index'])
        ->name('peminjaman.index');

    // Ajukan / Buat Peminjaman
    Route::get('/peminjaman/create', [PeminjamanController::class, 'create'])
        ->middleware('permission:mengajukan-peminjaman')
        ->name('peminjaman.create');

    Route::post('/peminjaman', [PeminjamanController::class, 'store'])
        ->middleware('permission:mengajukan-peminjaman')
        ->name('peminjaman.store');

    // Detail peminjaman (identitas data pribadi divalidasi)
    Route::get('/peminjaman/{id}', [PeminjamanController::class, 'show'])
        ->name('peminjaman.show');

    // Persetujuan peminjaman
    Route::post('/peminjaman/{id}/setujui', [PeminjamanController::class, 'setujui'])
        ->middleware('permission:memproses-persetujuan-peminjaman')
        ->name('peminjaman.setujui');

    // Catat pengembalian buku
    Route::post('/peminjaman/{id}/kembali', [PeminjamanController::class, 'kembali'])
        ->middleware('permission:mencatat-pengembalian')
        ->name('peminjaman.kembali');
});

// Laporan Perpustakaan (Admin & Petugas)
Route::middleware(['auth', 'permission:lihat-laporan-perpustakaan'])->group(function () {
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
});

// Profil Pengguna (Admin, Petugas, Siswa)
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Modul 6 Soal 5: Proteksi berkas konfigurasi .env terhadap akses web langsung
Route::get('/.env', function () {
    abort(404, 'File Not Found');
});

require __DIR__.'/auth.php';
