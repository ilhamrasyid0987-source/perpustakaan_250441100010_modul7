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
     * Uji Soal 2a: XSS ditambal dengan Blade escaping (tampil sebagai teks aman)
     */
    public function test_soal_2a_xss_patched_with_blade_escaping(): void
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
        // Membuktikan script di-escape (tidak muncul tag script raw)
        $this->assertStringNotContainsString("<script>alert('250441100010')</script>", $response->getContent());
        $this->assertStringContainsString('&lt;script&gt;alert(', $response->getContent());
    }

    /**
     * Uji Soal 2b: SQLi ditambal dengan parameter binding (hasil [])
     */
    public function test_soal_2b_sqli_patched_with_parameter_binding(): void
    {
        $response = $this->actingAs($this->admin)->get('/buku-cari?judul=\' OR \'1\'=\'1');

        $response->assertOk();
        $response->assertExactJson([]);
    }

    /**
     * Uji Soal 2c: Route GET /buku/{id}/hapus sudah dihapus (respons 404)
     */
    public function test_soal_2c_get_hapus_returns_404(): void
    {
        $response = $this->actingAs($this->admin)->get("/buku/{$this->buku->id}/hapus");

        $response->assertNotFound();
    }

    /**
     * Uji Soal 2c: Tombol Hapus via form DELETE dengan token CSRF berhasil menghapus
     */
    public function test_soal_2c_form_delete_with_csrf_succeeds(): void
    {
        $response = $this->actingAs($this->admin)->delete("/buku/{$this->buku->id}");

        $response->assertRedirect('/buku');
        $this->assertDatabaseMissing('bukus', ['id' => $this->buku->id]);
    }
}
