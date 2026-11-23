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

class Modul5RbacTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $petugas;

    protected User $siswa;

    protected Anggota $anggotaSiswa;

    protected Kategori $kategori;

    protected Buku $buku;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);

        $this->admin = User::where('email', 'admin@perpustakaan.com')->first();
        $this->petugas = User::where('email', 'petugas@perpustakaan.com')->first();
        $this->siswa = User::where('email', 'siswa@perpustakaan.com')->first();
        $this->anggotaSiswa = Anggota::where('user_id', $this->siswa->id)->first();

        $this->kategori = Kategori::create(['nama' => 'Teknologi']);
        $this->buku = Buku::create([
            'kategori_id' => $this->kategori->id,
            'judul' => 'Pemrograman Web Lanjut',
            'penulis' => 'Dr. Imamah',
            'tahun_terbit' => 2024,
        ]);
    }

    /**
     * Skenario 1: Belum login | Membuka halaman dashboard admin | Dialihkan ke halaman login
     */
    public function test_skenario_1_guest_membuka_dashboard_admin_dialihkan_ke_login(): void
    {
        $response = $this->get('/admin/dashboard');

        $response->assertRedirect('/login');
    }

    /**
     * Skenario 2: Admin | Membuka dashboard admin | Dashboard admin dapat diakses
     */
    public function test_skenario_2_admin_membuka_dashboard_admin_dapat_diakses(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/dashboard');

        $response->assertOk()
            ->assertSee('Dashboard Administrator');
    }

    /**
     * Skenario 3: Admin | Menambah, mengubah, dan menghapus data buku | Operasi berhasil
     */
    public function test_skenario_3_admin_mengelola_buku_berhasil(): void
    {
        // Menambah buku
        $storeResponse = $this->actingAs($this->admin)->post('/buku', [
            'kategori_id' => $this->kategori->id,
            'judul' => 'Buku Baru Admin',
            'penulis' => 'Penulis Admin',
            'tahun_terbit' => 2023,
        ]);
        $storeResponse->assertRedirect('/buku');
        $this->assertDatabaseHas('bukus', ['judul' => 'Buku Baru Admin']);

        $bukuBaru = Buku::where('judul', 'Buku Baru Admin')->first();

        // Mengubah buku
        $updateResponse = $this->actingAs($this->admin)->put('/buku/'.$bukuBaru->id, [
            'kategori_id' => $this->kategori->id,
            'judul' => 'Buku Diedit Admin',
            'penulis' => 'Penulis Admin Edit',
            'tahun_terbit' => 2023,
        ]);
        $updateResponse->assertRedirect('/buku');
        $this->assertDatabaseHas('bukus', ['judul' => 'Buku Diedit Admin']);

        // Menghapus buku
        $deleteResponse = $this->actingAs($this->admin)->delete('/buku/'.$bukuBaru->id);
        $deleteResponse->assertRedirect('/buku');
        $this->assertDatabaseMissing('bukus', ['id' => $bukuBaru->id]);
    }

    /**
     * Skenario 4: Admin | Mengelola akun dan role pengguna | Operasi berhasil
     */
    public function test_skenario_4_admin_mengelola_akun_dan_role_pengguna_berhasil(): void
    {
        // Melihat halaman index pengguna
        $this->actingAs($this->admin)->get('/users')->assertOk();

        // Menambah pengguna baru dengan role petugas
        $storeResponse = $this->actingAs($this->admin)->post('/users', [
            'name' => 'Petugas Baru',
            'email' => 'petugasbaru@example.com',
            'password' => 'password123',
            'role' => 'petugas',
        ]);
        $storeResponse->assertRedirect('/users');
        $this->assertDatabaseHas('users', ['email' => 'petugasbaru@example.com']);

        $newUser = User::where('email', 'petugasbaru@example.com')->first();
        $this->assertTrue($newUser->hasRole('petugas'));

        // Mengubah role pengguna menjadi siswa
        $updateResponse = $this->actingAs($this->admin)->put('/users/'.$newUser->id, [
            'name' => 'Petugas Jadi Siswa',
            'email' => 'petugasbaru@example.com',
            'role' => 'siswa',
        ]);
        $updateResponse->assertRedirect('/users');
        $this->assertTrue($newUser->fresh()->hasRole('siswa'));

        // Menghapus pengguna
        $deleteResponse = $this->actingAs($this->admin)->delete('/users/'.$newUser->id);
        $deleteResponse->assertRedirect('/users');
        $this->assertDatabaseMissing('users', ['id' => $newUser->id]);
    }

    /**
     * Skenario 5: Admin | Mengakses data peminjaman, pengembalian, dan laporan | Data dapat diakses sesuai hak akses
     */
    public function test_skenario_5_admin_mengakses_peminjaman_pengembalian_dan_laporan(): void
    {
        $this->actingAs($this->admin)->get('/peminjaman')->assertOk();
        $this->actingAs($this->admin)->get('/pengembalian')->assertOk();
        $this->actingAs($this->admin)->get('/laporan')->assertOk();
    }

    /**
     * Skenario 6: Petugas | Membuka dashboard petugas | Dashboard petugas dapat diakses
     */
    public function test_skenario_6_petugas_membuka_dashboard_petugas_dapat_diakses(): void
    {
        $response = $this->actingAs($this->petugas)->get('/petugas/dashboard');

        $response->assertOk()
            ->assertSee('Dashboard Petugas');
    }

    /**
     * Skenario 7: Petugas | Mengelola data buku | Operasi berhasil
     */
    public function test_skenario_7_petugas_mengelola_data_buku_berhasil(): void
    {
        // Menambah buku oleh petugas
        $storeResponse = $this->actingAs($this->petugas)->post('/buku', [
            'kategori_id' => $this->kategori->id,
            'judul' => 'Buku Petugas',
            'penulis' => 'Penulis Petugas',
            'tahun_terbit' => 2022,
        ]);
        $storeResponse->assertRedirect('/buku');
        $this->assertDatabaseHas('bukus', ['judul' => 'Buku Petugas']);

        $bukuPetugas = Buku::where('judul', 'Buku Petugas')->first();

        // Mengubah buku oleh petugas
        $updateResponse = $this->actingAs($this->petugas)->put('/buku/'.$bukuPetugas->id, [
            'kategori_id' => $this->kategori->id,
            'judul' => 'Buku Petugas Diperbarui',
            'penulis' => 'Penulis Petugas',
            'tahun_terbit' => 2022,
        ]);
        $updateResponse->assertRedirect('/buku');
        $this->assertDatabaseHas('bukus', ['judul' => 'Buku Petugas Diperbarui']);

        // Menghapus buku oleh petugas
        $deleteResponse = $this->actingAs($this->petugas)->delete('/buku/'.$bukuPetugas->id);
        $deleteResponse->assertRedirect('/buku');
        $this->assertDatabaseMissing('bukus', ['id' => $bukuPetugas->id]);
    }

    /**
     * Skenario 8: Petugas | Memproses peminjaman dan pengembalian | Operasi berhasil
     */
    public function test_skenario_8_petugas_memproses_peminjaman_dan_pengembalian_berhasil(): void
    {
        $peminjaman = Peminjaman::create([
            'anggota_id' => $this->anggotaSiswa->id,
            'buku_id' => $this->buku->id,
            'tanggal_pinjam' => '2026-01-01',
            'status' => 'menunggu',
        ]);

        // Petugas menyetujui peminjaman
        $setujuiResponse = $this->actingAs($this->petugas)->post('/peminjaman/'.$peminjaman->id.'/setujui');
        $setujuiResponse->assertRedirect();
        $this->assertEquals('dipinjam', $peminjaman->fresh()->status);

        // Petugas mencatat pengembalian buku
        $kembaliResponse = $this->actingAs($this->petugas)->post('/peminjaman/'.$peminjaman->id.'/kembali');
        $kembaliResponse->assertRedirect();
        $this->assertEquals('dikembalikan', $peminjaman->fresh()->status);
        $this->assertNotNull($peminjaman->fresh()->tanggal_kembali);
    }

    /**
     * Skenario 9: Petugas | Membuka halaman pengelolaan akun atau role pengguna | Akses ditolak
     */
    public function test_skenario_9_petugas_membuka_pengelolaan_akun_role_akses_ditolak(): void
    {
        $this->actingAs($this->petugas)->get('/users')->assertForbidden();
        $this->actingAs($this->petugas)->get('/users/create')->assertForbidden();
        $this->actingAs($this->petugas)->post('/users', [
            'name' => 'Hacker',
            'email' => 'hacker@example.com',
            'password' => 'password',
            'role' => 'admin',
        ])->assertForbidden();
    }

    /**
     * Skenario 10: Siswa | Melihat daftar dan detail buku | Data buku dapat dilihat
     */
    public function test_skenario_10_siswa_melihat_daftar_dan_detail_buku(): void
    {
        $this->actingAs($this->siswa)->get('/buku')
            ->assertOk()
            ->assertSee('Pemrograman Web Lanjut');

        $this->actingAs($this->siswa)->get('/buku/'.$this->buku->id)
            ->assertOk()
            ->assertSee('Pemrograman Web Lanjut')
            ->assertSee('Dr. Imamah');
    }

    /**
     * Skenario 11: Siswa | Melihat dan mengubah profil sendiri | Data profil milik sendiri dapat diakses dan diperbarui
     */
    public function test_skenario_11_siswa_melihat_dan_mengubah_profil_sendiri(): void
    {
        // Melihat profil sendiri
        $this->actingAs($this->siswa)->get('/profile')
            ->assertOk()
            ->assertSee($this->siswa->email);

        // Mengubah profil sendiri
        $response = $this->actingAs($this->siswa)->patch('/profile', [
            'name' => 'Siswa Baru Diperbarui',
            'email' => 'siswa@perpustakaan.com',
        ]);

        $response->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertEquals('Siswa Baru Diperbarui', $this->siswa->fresh()->name);
    }

    /**
     * Skenario 12: Siswa | Melihat riwayat peminjaman sendiri | Riwayat milik sendiri dapat dilihat
     */
    public function test_skenario_12_siswa_melihat_riwayat_peminjaman_sendiri(): void
    {
        Peminjaman::create([
            'anggota_id' => $this->anggotaSiswa->id,
            'buku_id' => $this->buku->id,
            'tanggal_pinjam' => '2026-02-01',
            'status' => 'dipinjam',
        ]);

        $response = $this->actingAs($this->siswa)->get('/peminjaman');

        $response->assertOk()
            ->assertSee('Pemrograman Web Lanjut');
    }

    /**
     * Skenario 13: Siswa | Membuka dashboard admin atau halaman pengelolaan buku | Akses ditolak
     */
    public function test_skenario_13_siswa_membuka_dashboard_admin_atau_kelola_buku_akses_ditolak(): void
    {
        // Dashboard admin
        $this->actingAs($this->siswa)->get('/admin/dashboard')->assertForbidden();

        // Dashboard petugas
        $this->actingAs($this->siswa)->get('/petugas/dashboard')->assertForbidden();

        // Halaman create buku
        $this->actingAs($this->siswa)->get('/buku/create')->assertForbidden();

        // Operasi store buku
        $this->actingAs($this->siswa)->post('/buku', [
            'kategori_id' => $this->kategori->id,
            'judul' => 'Buku Ilegal Siswa',
            'penulis' => 'Siswa',
            'tahun_terbit' => 2024,
        ])->assertForbidden();

        // Halaman edit buku
        $this->actingAs($this->siswa)->get('/buku/'.$this->buku->id.'/edit')->assertForbidden();

        // Operasi update buku
        $this->actingAs($this->siswa)->put('/buku/'.$this->buku->id, [
            'kategori_id' => $this->kategori->id,
            'judul' => 'Update Ilegal',
            'penulis' => 'Siswa',
            'tahun_terbit' => 2024,
        ])->assertForbidden();

        // Operasi delete buku
        $this->actingAs($this->siswa)->delete('/buku/'.$this->buku->id)->assertForbidden();
    }

    /**
     * Skenario 14: Siswa | Mencoba melihat riwayat peminjaman siswa lain | Akses ditolak
     */
    public function test_skenario_14_siswa_melihat_riwayat_peminjaman_siswa_lain_akses_ditolak(): void
    {
        // Buat siswa lain
        $siswaLain = User::create([
            'name' => 'Siswa Lain',
            'email' => 'siswalain@perpustakaan.com',
            'password' => bcrypt('password'),
        ]);
        $siswaLain->assignRole('siswa');
        $anggotaLain = Anggota::create([
            'user_id' => $siswaLain->id,
            'nama' => 'Siswa Lain',
            'email' => 'siswalain@perpustakaan.com',
            'no_telepon' => '0899999999',
        ]);

        // Peminjaman milik siswa lain
        $peminjamanLain = Peminjaman::create([
            'anggota_id' => $anggotaLain->id,
            'buku_id' => $this->buku->id,
            'tanggal_pinjam' => '2026-03-01',
            'status' => 'dipinjam',
        ]);

        // Siswa mencoba membuka detail peminjaman milik siswa lain
        $response = $this->actingAs($this->siswa)->get('/peminjaman/'.$peminjamanLain->id);

        $response->assertForbidden();
    }

    /**
     * Skenario 15: Admin/Petugas/Siswa | Melakukan logout lalu membuka halaman yang dilindungi | Pengguna harus login kembali
     */
    public function test_skenario_15_logout_lalu_membuka_halaman_dilindungi_harus_login_kembali(): void
    {
        // Login sebagai Siswa
        $this->actingAs($this->siswa);

        // Siswa melakukan logout
        $logoutResponse = $this->post('/logout');
        $logoutResponse->assertRedirect('/');

        $this->assertGuest();

        // Mencoba membuka halaman dilindungi (daftar buku, peminjaman, dashboard)
        $this->get('/buku')->assertRedirect('/login');
        $this->get('/peminjaman')->assertRedirect('/login');
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/admin/dashboard')->assertRedirect('/login');
    }
}
