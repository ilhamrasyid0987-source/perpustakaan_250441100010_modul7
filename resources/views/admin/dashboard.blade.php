<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Administrator') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Welcome Banner -->
            <div class="bg-gradient-to-r from-purple-700 to-indigo-700 rounded-lg shadow-lg p-6 text-white">
                <h3 class="text-2xl font-bold">Selamat Datang, {{ auth()->user()->name }}! 👋</h3>
                <p class="mt-1 text-purple-200">
                    Anda masuk sebagai <strong>Administrator Perpustakaan</strong>. Anda memiliki hak akses penuh untuk mengelola buku, akun & role pengguna, peminjaman, serta laporan perpustakaan.
                </p>
            </div>

            <!-- Metric Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-indigo-500">
                    <p class="text-sm font-medium text-gray-500">Total Koleksi Buku</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalBuku ?? 0 }}</p>
                    <a href="{{ route('buku.index') }}" class="text-xs text-indigo-600 hover:underline mt-2 inline-block">Kelola Buku &rarr;</a>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-purple-500">
                    <p class="text-sm font-medium text-gray-500">Total Akun & Pengguna</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalPengguna ?? 0 }}</p>
                    <a href="{{ route('users.index') }}" class="text-xs text-purple-600 hover:underline mt-2 inline-block">Kelola Pengguna & Role &rarr;</a>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-500">
                    <p class="text-sm font-medium text-gray-500">Sedang Dipinjam</p>
                    <p class="text-3xl font-bold text-blue-600 mt-2">{{ $peminjamanAktif ?? 0 }}</p>
                    <a href="{{ route('pengembalian.index') }}" class="text-xs text-blue-600 hover:underline mt-2 inline-block">Proses Pengembalian &rarr;</a>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-green-500">
                    <p class="text-sm font-medium text-gray-500">Total Transaksi</p>
                    <p class="text-3xl font-bold text-green-600 mt-2">{{ $totalPeminjaman ?? 0 }}</p>
                    <a href="{{ route('laporan.index') }}" class="text-xs text-green-600 hover:underline mt-2 inline-block">Lihat Laporan &rarr;</a>
                </div>
            </div>

            <!-- Quick Action Links -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h4 class="text-lg font-bold text-gray-800 mb-4">Akses Cepat Fitur Administrator</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <a href="{{ route('users.index') }}" class="p-4 border border-purple-200 rounded-lg hover:bg-purple-50 transition">
                        <p class="font-semibold text-purple-700">👥 Kelola Akun & Role Pengguna</p>
                        <p class="text-xs text-gray-600 mt-1">Tambah, ubah, hapus akun serta tentukan role (Admin, Petugas, Siswa).</p>
                    </a>

                    <a href="{{ route('buku.index') }}" class="p-4 border border-indigo-200 rounded-lg hover:bg-indigo-50 transition">
                        <p class="font-semibold text-indigo-700">📚 Kelola Data Buku</p>
                        <p class="text-xs text-gray-600 mt-1">Tambah koleksi baru, edit informasi buku, dan hapus katalog.</p>
                    </a>

                    <a href="{{ route('peminjaman.index') }}" class="p-4 border border-blue-200 rounded-lg hover:bg-blue-50 transition">
                        <p class="font-semibold text-blue-700">📋 Data Peminjaman & Persetujuan</p>
                        <p class="text-xs text-gray-600 mt-1">Lihat semua riwayat transaksi peminjaman dan proses persetujuan.</p>
                    </a>

                    <a href="{{ route('pengembalian.index') }}" class="p-4 border border-teal-200 rounded-lg hover:bg-teal-50 transition">
                        <p class="font-semibold text-teal-700">🔄 Kelola Pengembalian Buku</p>
                        <p class="text-xs text-gray-600 mt-1">Catat buku yang telah dikembalikan oleh peminjam.</p>
                    </a>

                    <a href="{{ route('laporan.index') }}" class="p-4 border border-green-200 rounded-lg hover:bg-green-50 transition">
                        <p class="font-semibold text-green-700">📊 Laporan Perpustakaan</p>
                        <p class="text-xs text-gray-600 mt-1">Lihat grafik statistik, buku terpopuler, dan rekapitulasi data.</p>
                    </a>

                    <a href="{{ route('profile.edit') }}" class="p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                        <p class="font-semibold text-gray-700">⚙️ Pengaturan Profil</p>
                        <p class="text-xs text-gray-600 mt-1">Perbarui nama, email, dan kata sandi akun Anda.</p>
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
