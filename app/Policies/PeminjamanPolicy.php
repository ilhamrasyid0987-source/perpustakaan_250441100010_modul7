<?php

namespace App\Policies;

use App\Models\Peminjaman;
use App\Models\User;

class PeminjamanPolicy
{
    /**
     * Soal 4: Policy::before() – admin selalu diizinkan tanpa cek lebih lanjut.
     */
    public function before(User $user, string $ability): ?bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        return null;
    }

    /**
     * Soal 4: view – admin dan petugas boleh melihat semua peminjaman; siswa hanya miliknya sendiri.
     */
    public function view(User $user, Peminjaman $peminjaman): bool
    {
        if ($user->hasRole('admin') || $user->hasRole('petugas')) {
            return true;
        }

        // Siswa hanya boleh melihat peminjaman miliknya
        if ($user->anggota !== null && (int) $peminjaman->anggota_id === (int) $user->anggota->id) {
            return true;
        }

        if ($peminjaman->anggota && (int) $peminjaman->anggota->user_id === (int) $user->id) {
            return true;
        }

        return false;
    }
}
