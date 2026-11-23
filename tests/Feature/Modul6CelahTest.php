<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Modul6CelahTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $siswa1;
    protected User $siswa2;
    protected Anggota $anggota1;
    protected Anggota $anggota2;
    protected Kategori $kategori;
    protected Buku $buku;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);

        $this->admin = User::where('email', 'admin@perpustakaan.com')->first();
        $this->siswa1 = User::where('email', 'siswa@perpustakaan.com')->first();
        $this->anggota1 = Anggota::where('user_id', $this->siswa1->id)->first();

        $this->siswa2 = User::create([
            'name' => 'Siswa Dua',
            'email' => 'siswa2@perpustakaan.com',
            'password' => bcrypt('password'),
        ]);
        $this->siswa2->assignRole('siswa');
        $this->anggota2 = Anggota::create([
            'user_id' => $this->siswa2->id,
            'nama' => 'Siswa Dua',
            'email' => 'siswa2@perpustakaan.com',
            'no_telepon' => '0822222222',
        ]);

        $this->kategori = Kategori::create(['nama' => 'Teknologi']);
        $this->buku = Buku::create([
            'kategori_id' => $this->kategori->id,
            'judul' => 'Dasar PHP',
            'penulis' => 'Penulis',
            'tahun_terbit' => 2024,
        ]);
    }

    /**
     * Bukti A1: Judul buku dengan script XSS dirender unescaped {!! !!}
     */
    public function test_bukti_a1_xss_unescaped(): void
    {
        $payloadXss = "<script>alert('250441100010')</script>";
        Buku::create([
            'kategori_id' => $this->kategori->id,
            'judul' => $payloadXss,
            'penulis' => 'Hacker',
            'tahun_terbit' => 2024,
        ]);

        $response = $this->actingAs($this->siswa1)->get('/buku');

        $response->assertOk();
        // Membuktikan script tidak di-escape
        $this->assertStringContainsString($payloadXss, $response->getContent());
    }

    /**
     * Bukti A2: SQL Injection pada /buku-cari menghasilkan seluruh data
     */
    public function test_bukti_a2_sqli_buku_cari(): void
    {
        $response = $this->actingAs($this->admin)->get('/buku-cari?judul=\' OR \'1\'=\'1');

        $response->assertOk();
        $data = $response->json();
        $this->assertNotEmpty($data);
        $this->assertEquals('Dasar PHP', $data[0]['judul']);
    }

    /**
     * Bukti A3: CSRF via GET /buku/{id}/hapus menghapus buku tanpa proteksi CSRF
     */
    public function test_bukti_a3_csrf_via_get_hapus(): void
    {
        $response = $this->actingAs($this->admin)->get("/buku/{$this->buku->id}/hapus");

        $response->assertRedirect('/buku');
        $this->assertDatabaseMissing('bukus', ['id' => $this->buku->id]);
    }

    /**
     * Bukti A4: IDOR pada /peminjaman/{id} - siswa melihat peminjaman siswa lain (status 200)
     */
    public function test_bukti_a4_idor_siswa_melihat_peminjaman_siswa_lain(): void
    {
        $peminjamanSiswa2 = Peminjaman::create([
            'anggota_id' => $this->anggota2->id,
            'buku_id' => $this->buku->id,
            'tanggal_pinjam' => '2026-03-01',
            'status' => 'dipinjam',
        ]);

        // Siswa 1 membuka peminjaman milik Siswa 2
        $response = $this->actingAs($this->siswa1)->get("/peminjaman/{$peminjamanSiswa2->id}");

        // Tanpa Policy / pemeriksaan kepemilikan, response menghasilkan 200 (Celah IDOR)
        $response->assertOk()
            ->assertSee($this->anggota2->nama);
    }
}
