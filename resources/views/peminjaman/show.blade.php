<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Riwayat Peminjaman #' . $peminjaman->id) }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="border-b border-gray-200 pb-4 mb-4 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">{{ $peminjaman->buku->judul ?? '-' }}</h3>
                        <p class="text-sm text-gray-500">Penulis: {{ $peminjaman->buku->penulis ?? '-' }}</p>
                    </div>
                    <div>
                        @php
                            $status = $peminjaman->status ?? ($peminjaman->tanggal_kembali ? 'dikembalikan' : 'dipinjam');
                        @endphp
                        @if($status === 'menunggu')
                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Menunggu Persetujuan</span>
                        @elseif($status === 'dipinjam')
                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">Sedang Dipinjam</span>
                        @elseif($status === 'dikembalikan')
                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Sudah Dikembalikan</span>
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 text-sm text-gray-700">
                    <div>
                        <p class="text-gray-500">Nama Peminjam</p>
                        <p class="font-medium">{{ $peminjaman->anggota->nama ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Email Peminjam</p>
                        <p class="font-medium">{{ $peminjaman->anggota->email ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Tanggal Pinjam</p>
                        <p class="font-medium">{{ $peminjaman->tanggal_pinjam ? $peminjaman->tanggal_pinjam->format('d F Y') : '-' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Tanggal Kembali</p>
                        <p class="font-medium">{{ $peminjaman->tanggal_kembali ? $peminjaman->tanggal_kembali->format('d F Y') : 'Belum dikembalikan' }}</p>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-gray-200 flex justify-between">
                    <a href="{{ route('peminjaman.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-700 rounded-md text-xs font-semibold hover:bg-gray-300">
                        ← Kembali ke Daftar Peminjaman
                    </a>

                    @can('mencatat-pengembalian')
                        @if(!$peminjaman->tanggal_kembali)
                            <form method="POST" action="{{ route('peminjaman.kembali', $peminjaman->id) }}">
                                @csrf
                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-md text-xs font-semibold hover:bg-purple-700">
                                    Catat Pengembalian Sekarang
                                </button>
                            </form>
                        @endif
                    @endcan
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
