@extends('layouts.app')

@section('title', 'Detail Buku')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        @if ($buku)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex items-start space-x-6">
                    <div class="text-6xl">📖</div>
                    <div class="flex-1">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800 mb-2">
                            {{ is_object($buku) ? ($buku->kategori->nama ?? 'Tanpa Kategori') : ($buku['kategori'] ?? 'Tanpa Kategori') }}
                        </span>

                        <h2 class="text-2xl font-bold text-gray-900 mb-4">
                            {{ is_object($buku) ? $buku->judul : ($buku['judul'] ?? '-') }}
                        </h2>

                        <div class="space-y-2 text-sm text-gray-700">
                            <p><strong>ID Buku:</strong> {{ is_object($buku) ? $buku->id : ($buku['id'] ?? '-') }}</p>
                            <p><strong>Penulis:</strong> {{ is_object($buku) ? $buku->penulis : ($buku['penulis'] ?? '-') }}</p>
                            <p><strong>Tahun Terbit:</strong> {{ is_object($buku) ? $buku->tahun_terbit : ($buku['tahun'] ?? $buku['tahun_terbit'] ?? '-') }}</p>
                            <p><strong>Kategori:</strong> {{ is_object($buku) ? ($buku->kategori->nama ?? '-') : ($buku['kategori'] ?? '-') }}</p>
                        </div>

                        <div class="mt-6 flex space-x-3">
                            <a href="{{ route('buku.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300">
                                ← Kembali ke Daftar Buku
                            </a>

                            @can('mengajukan-peminjaman')
                                <a href="{{ route('peminjaman.create') }}?buku_id={{ is_object($buku) ? $buku->id : $buku['id'] }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                                    Pinjam Buku Ini
                                </a>
                            @endcan
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center">
                <h2 class="text-xl font-bold text-red-600 mb-2">❌ Buku Tidak Ditemukan</h2>
                <p class="text-gray-600 mb-4">Maaf, data buku yang kamu cari tidak tersedia.</p>
                <a href="{{ route('buku.index') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md">
                    Kembali ke Daftar Buku
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
