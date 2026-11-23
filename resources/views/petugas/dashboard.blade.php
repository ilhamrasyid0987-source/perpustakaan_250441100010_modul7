<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Petugas') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Welcome Banner -->
            <div class="bg-gradient-to-r from-blue-700 to-cyan-700 rounded-lg shadow-lg p-6 text-white">
                <h3 class="text-2xl font-bold">Selamat Datang, {{ auth()->user()->name }}! 👋</h3>
                <p class="mt-1 text-blue-100">
                    Anda masuk sebagai <strong>Petugas Perpustakaan</strong>. Anda berwenang mengelola data buku, memproses peminjaman dan pengembalian, serta melihat laporan perpustakaan. (Petugas tidak memiliki hak akses mengelola akun pengguna).
                </p>
            </div>

            <!-- Metric Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-500">
                    <p class="text-sm font-medium text-gray-500">Total Koleksi Buku</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalBuku ?? 0 }}</p>
                    <a href="{{ route('buku.index') }}" class="text-xs text-blue-600 hover:underline mt-2 inline-block">Kelola Buku &rarr;</a>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-yellow-500">
                    <p class="text-sm font-medium text-gray-500">Menunggu Persetujuan</p>
                    <p class="text-3xl font-bold text-yellow-600 mt-2">{{ $menungguPersetujuan ?? 0 }}</p>
                    <a href="{{ route('peminjaman.index') }}" class="text-xs text-yellow-600 hover:underline mt-2 inline-block">Proses Persetujuan &rarr;</a>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-teal-500">
                    <p class="text-sm font-medium text-gray-500">Sedang Dipinjam</p>
                    <p class="text-3xl font-bold text-teal-600 mt-2">{{ $peminjamanAktif ?? 0 }}</p>
                    <a href="{{ route('pengembalian.index') }}" class="text-xs text-teal-600 hover:underline mt-2 inline-block">Catat Pengembalian &rarr;</a>
                </div>
            </div>

            <!-- Quick Action Links -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h4 class="text-lg font-bold text-gray-800 mb-4">Akses Operasional Petugas</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <a href="{{ route('buku.index') }}" class="p-4 border border-blue-200 rounded-lg hover:bg-blue-50 transition">
                        <p class="font-semibold text-blue-700">📚 Kelola Data Buku</p>
                        <p class="text-xs text-gray-600 mt-1">Tambah buku baru, perbarui data, atau hapus buku.</p>
                    </a>

                    <a href="{{ route('peminjaman.index') }}" class="p-4 border border-yellow-200 rounded-lg hover:bg-yellow-50 transition">
                        <p class="font-semibold text-yellow-700">📋 Peminjaman & Persetujuan</p>
                        <p class="text-xs text-gray-600 mt-1">Setujui pengajuan peminjaman dari siswa.</p>
                    </a>

                    <a href="{{ route('pengembalian.index') }}" class="p-4 border border-teal-200 rounded-lg hover:bg-teal-50 transition">
                        <p class="font-semibold text-teal-700">🔄 Catat Pengembalian</p>
                        <p class="text-xs text-gray-600 mt-1">Proses pengembalian buku yang telah selesai dibaca.</p>
                    </a>

                    <a href="{{ route('laporan.index') }}" class="p-4 border border-green-200 rounded-lg hover:bg-green-50 transition">
                        <p class="font-semibold text-green-700">📊 Laporan Perpustakaan</p>
                        <p class="text-xs text-gray-600 mt-1">Pantau ringkasan statistik dan aktivitas perpustakaan.</p>
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
