<?php

namespace Database\Factories;

use App\Models\Anggota;
use App\Models\Buku;
use Illuminate\Database\Eloquent\Factories\Factory;

class PeminjamanFactory extends Factory
{
    public function definition(): array
    {
        $tanggalPinjam = fake()->dateTimeBetween('-1 year', 'now');

        $tanggalKembali = fake()->boolean(70)
            ? fake()->dateTimeBetween($tanggalPinjam, 'now')
            : null;

        return [
            'anggota_id' => Anggota::query()
                ->inRandomOrder()
                ->value('id'),

            'buku_id' => Buku::query()
                ->inRandomOrder()
                ->value('id'),

            'tanggal_pinjam' => $tanggalPinjam->format('Y-m-d'),

            'tanggal_kembali' => $tanggalKembali
                ? $tanggalKembali->format('Y-m-d')
                : null,
        ];
    }
}
