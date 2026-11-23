<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BukuApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_a_book_using_only_validated_attributes(): void
    {
        $kategori = Kategori::create(['nama' => 'Novel']);

        $response = $this->postJson('/api/buku', [
            'kategori_id' => $kategori->id,
            'judul' => 'Laskar Pelangi',
            'penulis' => 'Andrea Hirata',
            'tahun_terbit' => 2005,
            'id' => 999,
            'created_at' => '2000-01-01 00:00:00',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.judul', 'Laskar Pelangi');

        $this->assertDatabaseHas('bukus', [
            'judul' => 'Laskar Pelangi',
            'penulis' => 'Andrea Hirata',
            'tahun_terbit' => 2005,
        ]);
        $this->assertDatabaseMissing('bukus', ['id' => 999]);
        $this->assertNotSame('2000-01-01 00:00:00', $response->json('data.created_at'));
    }

    public function test_it_returns_indonesian_validation_errors_for_invalid_books(): void
    {
        $emptyResponse = $this->postJson('/api/buku', []);

        $emptyResponse->assertUnprocessable()
            ->assertJsonValidationErrors(['kategori_id', 'judul', 'penulis', 'tahun_terbit']);

        $this->post('/api/buku', [])
            ->assertUnprocessable()
            ->assertHeader('content-type', 'application/json')
            ->assertJsonValidationErrors(['kategori_id', 'judul', 'penulis', 'tahun_terbit']);

        $invalidResponse = $this->postJson('/api/buku', [
            'kategori_id' => 9999,
            'judul' => 12345,
            'penulis' => 'Andrea Hirata',
            'tahun_terbit' => 1800,
        ]);

        $invalidResponse->assertUnprocessable()
            ->assertJsonPath('errors.kategori_id.0', 'Kategori yang dipilih tidak valid.')
            ->assertJsonPath('errors.judul.0', 'Judul buku harus berupa teks.')
            ->assertJsonPath('errors.tahun_terbit.0', 'Tahun terbit harus antara 1900 sampai '.date('Y').'.');
    }

    public function test_it_updates_a_book_partially_and_returns_json_for_missing_records(): void
    {
        $kategori = Kategori::create(['nama' => 'Novel']);
        $buku = Buku::create([
            'kategori_id' => $kategori->id,
            'judul' => 'Judul Lama',
            'penulis' => 'Andrea Hirata',
            'tahun_terbit' => 2005,
        ]);

        $this->putJson('/api/buku/'.$buku->id, ['judul' => 'Judul Baru'])
            ->assertOk()
            ->assertJsonPath('data.judul', 'Judul Baru');

        $this->getJson('/api/buku/9999')
            ->assertNotFound()
            ->assertExactJson(['message' => 'not found']);

        $this->deleteJson('/api/buku/'.$buku->id)
            ->assertOk()
            ->assertExactJson(['message' => 'Buku berhasil dihapus']);
    }

    public function test_it_filters_and_paginates_books_with_category_and_loan_counts(): void
    {
        $kategori = Kategori::create(['nama' => 'Novel']);
        $anggota = Anggota::create([
            'nama' => 'Test Member',
            'email' => 'member@example.com',
            'no_telepon' => '08123456789',
        ]);

        $buku = Buku::create([
            'kategori_id' => $kategori->id,
            'judul' => 'Laskar Pelangi',
            'penulis' => 'Andrea Hirata',
            'tahun_terbit' => 2005,
        ]);
        Peminjaman::create([
            'anggota_id' => $anggota->id,
            'buku_id' => $buku->id,
            'tanggal_pinjam' => '2026-01-01',
            'tanggal_kembali' => null,
        ]);

        $response = $this->getJson('/api/buku?cari=Andrea&kategori='.$kategori->id.'&tahun=2005&page=1');

        $response->assertOk()
            ->assertJsonPath('data.0.judul', 'Laskar Pelangi')
            ->assertJsonPath('data.0.peminjamans_count', 1)
            ->assertJsonPath('data.0.kategori.nama', 'Novel')
            ->assertJsonPath('meta.per_page', 10)
            ->assertJsonPath('meta.current_page', 1)
            ->assertJsonPath('links.first', fn ($url) => str_contains($url, 'cari=Andrea'));
    }

    public function test_it_returns_category_and_loan_summaries(): void
    {
        $kategori = Kategori::create(['nama' => 'Novel']);
        $anggota = Anggota::create([
            'nama' => 'Test Member',
            'email' => 'member@example.com',
            'no_telepon' => '08123456789',
        ]);
        $buku = Buku::create([
            'kategori_id' => $kategori->id,
            'judul' => 'Laskar Pelangi',
            'penulis' => 'Andrea Hirata',
            'tahun_terbit' => 2005,
        ]);
        Peminjaman::create([
            'anggota_id' => $anggota->id,
            'buku_id' => $buku->id,
            'tanggal_pinjam' => '2026-01-01',
        ]);

        $this->getJson('/api/rekap/buku-per-kategori')
            ->assertOk()
            ->assertJsonPath('data.0.jumlah_buku', 1);

        $this->getJson('/api/rekap/pemminjaman-per-buku')
            ->assertOk()
            ->assertJsonPath('data.0.total_peminjaman', 1);
    }

    public function test_web_book_pages_use_database_records(): void
    {
        $kategori = Kategori::create(['nama' => 'Novel']);
        $buku = Buku::create([
            'kategori_id' => $kategori->id,
            'judul' => 'Laskar Pelangi',
            'penulis' => 'Andrea Hirata',
            'tahun_terbit' => 2005,
        ]);

        $user = \App\Models\User::factory()->create();
        \Spatie\Permission\Models\Permission::firstOrCreate(['name' => 'lihat-daftar-buku', 'guard_name' => 'web']);
        $user->givePermissionTo('lihat-daftar-buku');

        $this->get('/')
            ->assertOk();

        $this->actingAs($user)->get('/buku')
            ->assertOk()
            ->assertSee('Laskar Pelangi');

        $this->actingAs($user)->get('/buku/'.$buku->id)
            ->assertOk()
            ->assertSee('Laskar Pelangi');
    }

    public function test_web_book_list_explains_when_there_are_no_books(): void
    {
        $user = \App\Models\User::factory()->create();
        \Spatie\Permission\Models\Permission::firstOrCreate(['name' => 'lihat-daftar-buku', 'guard_name' => 'web']);
        $user->givePermissionTo('lihat-daftar-buku');

        $this->actingAs($user)->get('/buku')
            ->assertOk()
            ->assertSee('Belum Ada Buku')
            ->assertSee('Daftar buku akan tampil di sini setelah data buku ditambahkan.');
    }
}
