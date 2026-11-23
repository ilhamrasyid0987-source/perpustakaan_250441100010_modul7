<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use Illuminate\View\View;

class LaporanController extends Controller
{
    /**
     * Menampilkan laporan statistik perpustakaan.
     * Hanya dapat diakses oleh role Admin dan Petugas (permission: lihat-laporan-perpustakaan).
     */
    public function index(): View
    {
        $totalBuku = Buku::count();
        $totalKategori = Kategori::count();
        $totalAnggota = Anggota::count();
        $totalPeminjaman = Peminjaman::count();

        $sedangDipinjam = Peminjaman::where(function ($q) {
            $q->whereNull('tanggal_kembali')->orWhere('status', 'dipinjam');
        })->count();

        $sudahDikembalikan = Peminjaman::whereNotNull('tanggal_kembali')
            ->orWhere('status', 'dikembalikan')
            ->count();

        $menungguPersetujuan = Peminjaman::where('status', 'menunggu')->count();

        // Rekap buku paling sering dipinjam
        $bukuPopuler = Buku::withCount('peminjamans')
            ->orderByDesc('peminjamans_count')
            ->take(5)
            ->get();

        // 10 transaksi peminjaman terbaru
        $transaksiTerbaru = Peminjaman::with(['anggota', 'buku.kategori'])
            ->latest('id')
            ->take(10)
            ->get();

        return view('laporan.index', compact(
            'totalBuku',
            'totalKategori',
            'totalAnggota',
            'totalPeminjaman',
            'sedangDipinjam',
            'sudahDikembalikan',
            'menungguPersetujuan',
            'bukuPopuler',
            'transaksiTerbaru'
        ));
    }
}
