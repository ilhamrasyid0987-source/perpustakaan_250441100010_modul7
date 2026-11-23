<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PeminjamanController extends Controller
{
    /**
     * Menampilkan daftar peminjaman.
     * Siswa: hanya melihat riwayat dan status miliknya sendiri.
     * Admin/Petugas: melihat semua peminjaman.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->hasRole('siswa')) {
            $anggota = $user->anggota ?? Anggota::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'nama' => $user->name,
                    'email' => $user->email,
                    'no_telepon' => '-',
                ]
            );

            $peminjaman = Peminjaman::with(['anggota', 'buku.kategori'])
                ->where('anggota_id', $anggota->id)
                ->latest('id')
                ->get();
        } else {
            // Admin dan Petugas
            $peminjaman = Peminjaman::with(['anggota', 'buku.kategori'])
                ->latest('id')
                ->get();
        }

        return view('peminjaman.index', compact('peminjaman'));
    }

    /**
     * Menampilkan detail riwayat peminjaman tertentu.
     * Memastikan siswa HANYA dapat melihat data peminjaman miliknya sendiri.
     */
    public function show(Request $request, $id): View
    {
        $peminjaman = Peminjaman::with(['anggota', 'buku.kategori'])->findOrFail($id);
        $user = $request->user();

        // Validasi identitas pengguna untuk siswa
        if ($user->hasRole('siswa')) {
            $userAnggota = $user->anggota;
            if (! $userAnggota || $peminjaman->anggota_id !== $userAnggota->id) {
                abort(403, 'Akses ditolak: Anda tidak memiliki izin untuk melihat riwayat peminjaman siswa lain.');
            }
        }

        return view('peminjaman.show', compact('peminjaman'));
    }

    /**
     * Form tambah atau ajukan peminjaman buku.
     */
    public function create(Request $request): View
    {
        $user = $request->user();
        $buku = Buku::all();

        if ($user->hasRole('siswa')) {
            $anggota = $user->anggota ?? Anggota::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'nama' => $user->name,
                    'email' => $user->email,
                    'no_telepon' => '-',
                ]
            );
            $anggotas = collect([$anggota]);
            $isSiswa = true;
        } else {
            $anggotas = Anggota::all();
            $anggota = null;
            $isSiswa = false;
        }

        $selectedBukuId = $request->query('buku_id');

        return view('peminjaman.create', compact('anggotas', 'anggota', 'buku', 'isSiswa', 'selectedBukuId'));
    }

    /**
     * Menyimpan data peminjaman baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasRole('siswa')) {
            $validated = $request->validate([
                'buku_id' => 'required|exists:bukus,id',
                'tanggal_pinjam' => 'required|date',
            ]);

            $anggota = $user->anggota ?? Anggota::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'nama' => $user->name,
                    'email' => $user->email,
                    'no_telepon' => '-',
                ]
            );

            Peminjaman::create([
                'anggota_id' => $anggota->id,
                'buku_id' => $validated['buku_id'],
                'tanggal_pinjam' => $validated['tanggal_pinjam'],
                'tanggal_kembali' => null,
                'status' => 'menunggu',
            ]);

            return redirect()->route('peminjaman.index')
                ->with('success', 'Pengajuan peminjaman buku berhasil dikirim dan sedang menunggu persetujuan.');
        }

        // Admin / Petugas
        $validated = $request->validate([
            'anggota_id' => 'required|exists:anggotas,id',
            'buku_id' => 'required|exists:bukus,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
            'status' => 'nullable|string',
        ]);

        $validated['status'] = $validated['status'] ?? 'dipinjam';

        Peminjaman::create($validated);

        return redirect()->route('peminjaman.index')
            ->with('success', 'Data peminjaman berhasil dicatat.');
    }

    /**
     * Memproses persetujuan peminjaman buku (Admin & Petugas).
     */
    public function setujui(Request $request, $id): RedirectResponse
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update([
            'status' => 'dipinjam',
        ]);

        return back()->with('success', "Peminjaman buku ID #{$peminjaman->id} berhasil disetujui.");
    }

    /**
     * Mencatat pengembalian buku (Admin & Petugas).
     */
    public function kembali(Request $request, $id): RedirectResponse
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update([
            'tanggal_kembali' => now()->toDateString(),
            'status' => 'dikembalikan',
        ]);

        return back()->with('success', "Pengembalian buku ID #{$peminjaman->id} berhasil dicatat.");
    }

    /**
     * Halaman khusus pengelolaan pengembalian buku (Admin & Petugas).
     */
    public function pengembalianIndex(): View
    {
        $peminjaman = Peminjaman::with(['anggota', 'buku.kategori'])
            ->where(function ($query) {
                $query->whereNull('tanggal_kembali')
                    ->orWhere('status', 'dipinjam');
            })
            ->latest('id')
            ->get();

        return view('peminjaman.pengembalian', compact('peminjaman'));
    }
}
