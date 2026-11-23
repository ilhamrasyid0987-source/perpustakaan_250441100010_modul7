<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Siswa') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Welcome Banner -->
            <div class="bg-gradient-to-r from-emerald-600 to-teal-600 rounded-lg shadow-lg p-6 text-white">
                <h3 class="text-2xl font-bold">Halo, {{ auth()->user()->name }}! 🎓</h3>
                <p class="mt-1 text-emerald-100">
                    Selamat datang di Sistem Perpustakaan Digital. Temukan koleksi buku favorit Anda, ajukan peminjaman dengan mudah, dan pantau status peminjaman buku Anda secara online.
                </p>
            </div>

            <!-- Metric Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-yellow-500">
                    <p class="text-sm font-medium text-gray-500">Pengajuan Menunggu Persetujuan</p>
                    <p class="text-3xl font-bold text-yellow-600 mt-2">{{ $menungguSaya ?? 0 }}</p>
                    <a href="{{ route('peminjaman.index') }}" class="text-xs text-yellow-600 hover:underline mt-2 inline-block">Lihat Status &rarr;</a>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-500">
                    <p class="text-sm font-medium text-gray-500">Buku Sedang Dipinjam</p>
                    <p class="text-3xl font-bold text-blue-600 mt-2">{{ $sedangPinjamSaya ?? 0 }}</p>
                    <a href="{{ route('peminjaman.index') }}" class="text-xs text-blue-600 hover:underline mt-2 inline-block">Cek Daftar &rarr;</a>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-green-500">
                    <p class="text-sm font-medium text-gray-500">Total Riwayat Peminjaman</p>
                    <p class="text-3xl font-bold text-green-600 mt-2">{{ $totalPinjamSaya ?? 0 }}</p>
                    <a href="{{ route('peminjaman.index') }}" class="text-xs text-green-600 hover:underline mt-2 inline-block">Lihat Riwayat &rarr;</a>
                </div>
            </div>

            <!-- Quick Action Links -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h4 class="text-lg font-bold text-gray-800 mb-4">Fitur Siswa</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <a href="{{ route('buku.index') }}" class="p-4 border border-emerald-200 rounded-lg hover:bg-emerald-50 transition">
                        <p class="font-semibold text-emerald-700">📖 Katalog & Daftar Buku</p>
                        <p class="text-xs text-gray-600 mt-1">Cari dan lihat informasi detail buku yang tersedia di perpustakaan.</p>
                    </a>

                    <a href="{{ route('peminjaman.create') }}" class="p-4 border border-indigo-200 rounded-lg hover:bg-indigo-50 transition">
                        <p class="font-semibold text-indigo-700">📝 Ajukan Peminjaman Buku</p>
                        <p class="text-xs text-gray-600 mt-1">Kirim pengajuan peminjaman buku kepada petugas perpustakaan.</p>
                    </a>

                    <a href="{{ route('peminjaman.index') }}" class="p-4 border border-blue-200 rounded-lg hover:bg-blue-50 transition">
                        <p class="font-semibold text-blue-700">🕒 Riwayat & Status Peminjaman</p>
                        <p class="text-xs text-gray-600 mt-1">Pantau status pinjaman aktif Anda dan buku yang telah dikembalikan.</p>
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
