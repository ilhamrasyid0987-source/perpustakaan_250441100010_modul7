<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/**
 * Modul VI: Keamanan Web dan Otorisasi
 * Pengujian 12 Skenario Verifikasi Keamanan Sesuai Tabel Soal 5
 */
class Modul6KeamananTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $petugas;
    protected User $siswa1;
    protected User $siswa2;
    protected Anggota $anggota1;
    protected Anggota $anggota2;
    protected Kategori $kategori;
    protected Buku $buku;
    protected Peminjaman $peminjamanSiswa1;
    protected Peminjaman $peminjamanSiswa2;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);

        $this->admin = User::where('email', 'admin@perpustakaan.com')->first();
        $this->petugas = User::where('email', 'petugas@perpustakaan.com')->first();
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

        $this->peminjamanSiswa1 = Peminjaman::create([
            'anggota_id' => $this->anggota1->id,
            'buku_id' => $this->buku->id,
            'tanggal_pinjam' => now()->toDateString(),
            'status' => 'dipinjam',
        ]);

        $this->peminjamanSiswa2 = Peminjaman::create([
            'anggota_id' => $this->anggota2->id,
            'buku_id' => $this->buku->id,
            'tanggal_pinjam' => now()->toDateString(),
            'status' => 'dipinjam',
        ]);
    }

    /**
     * Skenario 1 (Tabel No 1):
     * Role: Belum login
     * Skenario: Membuka /peminjaman/1
     * Hasil yang Diharapkan: Dialihkan ke halaman login
     */
    public function test_skenario_01_belum_login_buka_peminjaman_dialihkan_ke_login(): void
    {
        $response = $this->get("/peminjaman/{$this->peminjamanSiswa1->id}");

        $response->assertRedirect('/login');
    }

    /**
     * Skenario 2 (Tabel No 2):
     * Role: Admin
     * Skenario: Menambah buku berjudul <script>alert(1)</script>
     * Hasil yang Diharapkan: Judul tampil sebagai teks, tanpa popup
     */
    public function test_skenario_02_admin_tambah_buku_xss_tampil_teks_tanpa_popup(): void
    {
        $payloadXss = "<script>alert(1)</script>";
        Buku::create([
            'kategori_id' => $this->kategori->id,
            'judul' => $payloadXss,
            'penulis' => 'Penulis XSS',
            'tahun_terbit' => 2024,
        ]);

        $response = $this->actingAs($this->admin)->get('/buku');

        $response->assertOk();
        // Script raw TIDAK boleh dieksekusi / tidak ada tag unescaped
        $this->assertStringNotContainsString($payloadXss, $response->getContent());
        // Karakter di-escape menjadi entitas HTML aman
        $this->assertStringContainsString('&lt;script&gt;alert(1)&lt;/script&gt;', $response->getContent());
    }

    /**
     * Skenario 3 (Tabel No 3):
     * Role: Admin
     * Skenario: Membuka /buku-cari?judul=' OR '1'='1
     * Hasil yang Diharapkan: Hasil kosong []
     */
    public function test_skenario_03_admin_buku_cari_sqli_hasil_kosong(): void
    {
        $response = $this->actingAs($this->admin)->get("/buku-cari?judul=' OR '1'='1");

        $response->assertOk();
        $response->assertExactJson([]);
    }

    /**
     * Skenario 4 (Tabel No 4):
     * Role: Admin
     * Skenario: Mengirim DELETE /buku/{id} melalui Postman tanpa token
     * Hasil yang Diharapkan: 419 Page Expired
     */
    public function test_skenario_04_admin_delete_tanpa_csrf_token_menghasilkan_419(): void
    {
        // Enforce CSRF verification by disabling unit test bypass
        $this->app->instance(
            \Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class,
            new class($this->app, $this->app['encrypter']) extends \Illuminate\Foundation\Http\Middleware\PreventRequestForgery {
                protected function runningUnitTests(): bool
                {
                    return false;
                }
            }
        );

        $response = $this->actingAs($this->admin)
            ->withSession(['_token' => 'valid-session-token'])
            ->delete("/buku/{$this->buku->id}");

        $response->assertStatus(419);
        $this->assertDatabaseHas('bukus', ['id' => $this->buku->id]);
    }

    /**
     * Skenario 5 (Tabel No 5):
     * Role: Admin
     * Skenario: Menghapus buku lewat tombol Hapus
     * Hasil yang Diharapkan: Buku terhapus
     */
    public function test_skenario_05_admin_hapus_buku_lewat_tombol_hapus_berhasil(): void
    {
        $response = $this->actingAs($this->admin)->delete("/buku/{$this->buku->id}");

        $response->assertRedirect('/buku');
        $this->assertDatabaseMissing('bukus', ['id' => $this->buku->id]);
    }

    /**
     * Skenario 6 (Tabel No 6):
     * Role: Admin
     * Skenario: Membuka tautan jebakan.html saat login
     * Hasil yang Diharapkan: Buku tidak terhapus (404 atau 405)
     */
    public function test_skenario_06_admin_buka_tautan_jebakan_html_buku_tidak_terhapus_404(): void
    {
        // Tautan pada jebakan.html mengarah ke method GET /buku/{id}/hapus
        $response = $this->actingAs($this->admin)->get("/buku/{$this->buku->id}/hapus");

        $this->assertTrue(in_array($response->status(), [404, 405]));
        $this->assertDatabaseHas('bukus', ['id' => $this->buku->id]);
    }

    /**
     * Skenario 7 (Tabel No 7):
     * Role: Siswa
     * Skenario: Membuka /buku/create langsung pada URL
     * Hasil yang Diharapkan: 403 Forbidden, tombol kelola tidak tampil
     */
    public function test_skenario_07_siswa_buka_buku_create_menerima_403_forbidden(): void
    {
        // Siswa membuka langsung URL /buku/create
        $response = $this->actingAs($this->siswa1)->get('/buku/create');
        $response->assertForbidden();

        // Tombol kelola tidak tampil pada akun siswa di daftar buku
        $responseList = $this->actingAs($this->siswa1)->get('/buku');
        $responseList->assertOk();
        $this->assertStringNotContainsString('Akses Pengelola Buku', $responseList->getContent());
        $this->assertStringNotContainsString('form id="book-form"', $responseList->getContent());
    }

    /**
     * Skenario 8 (Tabel No 8):
     * Role: Siswa
     * Skenario: Membuka peminjaman milik sendiri
     * Hasil yang Diharapkan: 200, data tampil
     */
    public function test_skenario_08_siswa_buka_peminjaman_sendiri_status_200(): void
    {
        $response = $this->actingAs($this->siswa1)->get("/peminjaman/{$this->peminjamanSiswa1->id}");

        $response->assertOk();
        $response->assertSee($this->siswa1->name);
    }

    /**
     * Skenario 9 (Tabel No 9):
     * Role: Siswa
     * Skenario: Membuka peminjaman milik siswa lain
     * Hasil yang Diharapkan: 403 Forbidden
     */
    public function test_skenario_09_siswa_buka_peminjaman_siswa_lain_menerima_403_forbidden(): void
    {
        $response = $this->actingAs($this->siswa1)->get("/peminjaman/{$this->peminjamanSiswa2->id}");

        $response->assertForbidden();
    }

    /**
     * Skenario 10 (Tabel No 10):
     * Role: Petugas
     * Skenario: Membuka peminjaman milik siswa mana pun
     * Hasil yang Diharapkan: 200, data tampil
     */
    public function test_skenario_10_petugas_buka_peminjaman_siswa_manapun_status_200(): void
    {
        $response1 = $this->actingAs($this->petugas)->get("/peminjaman/{$this->peminjamanSiswa1->id}");
        $response1->assertOk();

        $response2 = $this->actingAs($this->petugas)->get("/peminjaman/{$this->peminjamanSiswa2->id}");
        $response2->assertOk();
    }

    /**
     * Skenario 11 (Tabel No 11):
     * Role: Semua
     * Skenario: Membuka halaman error dengan APP_DEBUG=false
     * Hasil yang Diharapkan: Pesan error umum tanpa jejak kode
     */
    public function test_skenario_11_semua_halaman_error_dengan_app_debug_false_pesan_umum_tanpa_jejak_kode(): void
    {
        config(['app.debug' => false]);

        Route::get('/_test-runtime-exception', function () {
            throw new \RuntimeException('Database credentials leaked: root / secret123');
        });

        $response = $this->get('/_test-runtime-exception');

        $response->assertStatus(500);
        // Memastikan detail kode, file trace, dan pesan rahasia tidak bocor
        $this->assertStringNotContainsString('Database credentials leaked', $response->getContent());
        $this->assertStringNotContainsString('RuntimeException', $response->getContent());
    }

    /**
     * Skenario 12 (Tabel No 12):
     * Role: Semua
     * Skenario: Membuka /.env dan login admin dengan password
     * Hasil yang Diharapkan: 404 atau 403; login ditolak
     */
    public function test_skenario_12_semua_buka_env_404_dan_login_admin_dengan_password_lama_ditolak(): void
    {
        // 1. Membuka /.env menghasilkan 404 atau 403
        $responseEnv = $this->get('/.env');
        $this->assertTrue(in_array($responseEnv->status(), [403, 404]));

        // 2. Login admin dengan password lama bawaan ('password') ditolak
        $responseLoginOld = $this->post('/login', [
            'email' => 'admin@perpustakaan.com',
            'password' => 'password',
        ]);
        $responseLoginOld->assertSessionHasErrors('email');
        $this->assertGuest();

        // 3. Login admin dengan password baru berhasil
        $responseLoginNew = $this->post('/login', [
            'email' => 'admin@perpustakaan.com',
            'password' => '@Perpus250441100010#Admin!',
        ]);
        $responseLoginNew->assertRedirect();
        $this->assertAuthenticatedAs($this->admin);
    }
}
