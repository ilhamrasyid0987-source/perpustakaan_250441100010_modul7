<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // 16 permissions based on Modul 5 specification
        $permissions = [
            'akses-dashboard-admin',
            'akses-dashboard-petugas',
            'lihat-daftar-buku',
            'kelola-data-buku',
            'kelola-data-pengguna',
            'kelola-role-pengguna',
            'kelola-peminjaman',
            'kelola-pengembalian',
            'mengajukan-peminjaman',
            'mengajukan-peminjaman-buku',
            'memproses-persetujuan-peminjaman',
            'mencatat-pengembalian',
            'mencatat-pengembalian-buku',
            'melihat-status-peminjaman-sendiri',
            'melihat-riwayat-peminjaman-sendiri',
            'lihat-laporan-perpustakaan',
            'lihat-profil-sendiri',
            'ubah-profil-sendiri',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        // Roles
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $petugas = Role::firstOrCreate(['name' => 'petugas', 'guard_name' => 'web']);
        $siswa = Role::firstOrCreate(['name' => 'siswa', 'guard_name' => 'web']);

        // Admin permissions (all except akses-dashboard-petugas as per Modul 5 table)
        $admin->syncPermissions([
            'akses-dashboard-admin',
            'lihat-daftar-buku',
            'kelola-data-buku',
            'kelola-data-pengguna',
            'kelola-role-pengguna',
            'kelola-peminjaman',
            'kelola-pengembalian',
            'mengajukan-peminjaman',
            'mengajukan-peminjaman-buku',
            'memproses-persetujuan-peminjaman',
            'mencatat-pengembalian',
            'mencatat-pengembalian-buku',
            'melihat-status-peminjaman-sendiri',
            'melihat-riwayat-peminjaman-sendiri',
            'lihat-laporan-perpustakaan',
            'lihat-profil-sendiri',
            'ubah-profil-sendiri',
        ]);

        // Petugas permissions
        $petugas->syncPermissions([
            'akses-dashboard-petugas',
            'lihat-daftar-buku',
            'kelola-data-buku',
            'kelola-peminjaman',
            'kelola-pengembalian',
            'mengajukan-peminjaman',
            'mengajukan-peminjaman-buku',
            'memproses-persetujuan-peminjaman',
            'mencatat-pengembalian',
            'mencatat-pengembalian-buku',
            'melihat-status-peminjaman-sendiri',
            'melihat-riwayat-peminjaman-sendiri',
            'lihat-laporan-perpustakaan',
            'lihat-profil-sendiri',
            'ubah-profil-sendiri',
        ]);

        // Siswa permissions
        $siswa->syncPermissions([
            'lihat-daftar-buku',
            'mengajukan-peminjaman',
            'mengajukan-peminjaman-buku',
            'melihat-status-peminjaman-sendiri',
            'melihat-riwayat-peminjaman-sendiri',
            'lihat-profil-sendiri',
            'ubah-profil-sendiri',
        ]);

        // Modul 6 Soal 5 (c): Ganti password akun admin bawaan seeder agar 'password' tidak lagi dapat dipakai login
        $adminUser = User::updateOrCreate(
            ['email' => 'admin@perpustakaan.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('@Perpus250441100010#Admin!'),
            ]
        );
        if (! $adminUser->hasRole('admin')) {
            $adminUser->assignRole('admin');
        }

        $petugasUser = User::firstOrCreate(
            ['email' => 'petugas@perpustakaan.com'],
            [
                'name' => 'Petugas Perpustakaan',
                'password' => Hash::make('password'),
            ]
        );
        if (! $petugasUser->hasRole('petugas')) {
            $petugasUser->assignRole('petugas');
        }

        $siswaUser = User::firstOrCreate(
            ['email' => 'siswa@perpustakaan.com'],
            [
                'name' => 'Siswa Perpustakaan',
                'password' => Hash::make('password'),
            ]
        );
        if (! $siswaUser->hasRole('siswa')) {
            $siswaUser->assignRole('siswa');
        }

        // Link Siswa to Anggota record if not already linked
        Anggota::firstOrCreate(
            ['user_id' => $siswaUser->id],
            [
                'nama' => $siswaUser->name,
                'email' => $siswaUser->email,
                'no_telepon' => '081234567890',
            ]
        );

        // Also ensure existing student user has an Anggota record
        $existingStudent = User::where('email', 'ilhamrasyid098@gmail.com')->first();
        if ($existingStudent) {
            if (! $existingStudent->hasRole('siswa')) {
                $existingStudent->assignRole('siswa');
            }
            Anggota::firstOrCreate(
                ['user_id' => $existingStudent->id],
                [
                    'nama' => $existingStudent->name,
                    'email' => $existingStudent->email,
                    'no_telepon' => '081298765432',
                ]
            );
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
