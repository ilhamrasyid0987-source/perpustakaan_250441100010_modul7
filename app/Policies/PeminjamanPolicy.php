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
     * Soal 4: view – petugas boleh lihat semua; siswa hanya miliknya sendiri.
     */
    public function view(User $user, Peminjaman $peminjaman): bool
    {
        if ($user->hasRole('petugas')) {
            return true;
        }

        // Siswa hanya boleh melihat peminjaman miliknya
        return $user->anggota !== null
            && $peminjaman->anggota_id === $user->anggota->id;
    }
}
