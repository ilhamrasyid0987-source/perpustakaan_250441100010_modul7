<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Laporan Statistik Perpustakaan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Ringkasan Statistik -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-500">
                    <p class="text-sm font-medium text-gray-500">Total Koleksi Buku</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalBuku }}</p>
                    <p class="text-xs text-gray-400 mt-1">Dalam {{ $totalKategori }} kategori</p>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-green-500">
                    <p class="text-sm font-medium text-gray-500">Total Anggota Terdaftar</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalAnggota }}</p>
                    <p class="text-xs text-gray-400 mt-1">Siswa & peminjam aktif</p>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-yellow-500">
                    <p class="text-sm font-medium text-gray-500">Sedang Dipinjam</p>
                    <p class="text-3xl font-bold text-yellow-600 mt-2">{{ $sedangDipinjam }}</p>
                    <p class="text-xs text-gray-400 mt-1">{{ $menungguPersetujuan }} pengajuan baru</p>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-purple-500">
                    <p class="text-sm font-medium text-gray-500">Sudah Dikembalikan</p>
                    <p class="text-3xl font-bold text-purple-600 mt-2">{{ $sudahDikembalikan }}</p>
                    <p class="text-xs text-gray-400 mt-1">Dari {{ $totalPeminjaman }} total transaksi</p>
                </div>
            </div>

            <!-- Dua Kolom: Buku Populer & Transaksi Terbaru -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Buku Paling Populer -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">🏆 Buku Paling Sering Dipinjam</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Judul Buku</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Penulis</th>
                                    <th class="px-4 py-2 text-center text-xs font-medium text-gray-500">Total Dipinjam</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 text-sm">
                                @forelse($bukuPopuler as $bp)
                                    <tr>
                                        <td class="px-4 py-3 font-medium text-gray-900">{{ $bp->judul }}</td>
                                        <td class="px-4 py-3 text-gray-600">{{ $bp->penulis }}</td>
                                        <td class="px-4 py-3 text-center">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                                                {{ $bp->peminjamans_count }} kali
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-4 py-4 text-center text-gray-500">Belum ada data peminjaman buku.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- 10 Transaksi Terbaru -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">🕒 Transaksi Peminjaman Terbaru</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Peminjam</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Buku</th>
                                    <th class="px-4 py-2 text-center text-xs font-medium text-gray-500">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 text-sm">
                                @forelse($transaksiTerbaru as $tt)
                                    <tr>
                                        <td class="px-4 py-3 font-medium text-gray-900">{{ $tt->anggota->nama ?? '-' }}</td>
                                        <td class="px-4 py-3 text-gray-600">{{ $tt->buku->judul ?? '-' }}</td>
                                        <td class="px-4 py-3 text-center">
                                            @php
                                                $st = $tt->status ?? ($tt->tanggal_kembali ? 'dikembalikan' : 'dipinjam');
                                            @endphp
                                            @if($st === 'dikembalikan')
                                                <span class="px-2 py-0.5 text-xs font-semibold rounded bg-green-100 text-green-800">Kembali</span>
                                            @elseif($st === 'menunggu')
                                                <span class="px-2 py-0.5 text-xs font-semibold rounded bg-yellow-100 text-yellow-800">Menunggu</span>
                                            @else
                                                <span class="px-2 py-0.5 text-xs font-semibold rounded bg-blue-100 text-blue-800">Dipinjam</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-4 py-4 text-center text-gray-500">Belum ada transaksi.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
