<?php

namespace Database\Seeders;

use App\Models\Buku;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        if (Buku::query()->exists()) {
            return;
        }

        Buku::factory(5)->create();
    }
}
